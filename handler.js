// ============================================
// AL STUDIO BOT — HANDLER
// ============================================

import { CONFIG, isOwner } from './config.js'
import { getContentType } from '@whiskeysockets/baileys'
import chalk from 'chalk'
import { groupDB, sewaDB, saveDB } from './index.js'

// ── HELPER: Extract pesan ────────────────────
export function extractMessage(msg) {
  const type = getContentType(msg.message)
  const body =
    msg.message?.conversation ||
    msg.message?.extendedTextMessage?.text ||
    msg.message?.imageMessage?.caption ||
    msg.message?.videoMessage?.caption ||
    msg.message?.buttonsResponseMessage?.selectedButtonId ||
    msg.message?.listResponseMessage?.singleSelectReply?.selectedRowId ||
    ''
  const from    = msg.key.remoteJid
  const isGroup = from.endsWith('@g.us')
  const sender  = isGroup ? msg.key.participant || msg.key.remoteJid : from
  const senderNum = sender.replace('@s.whatsapp.net', '')
  const isOwnerSender = isOwner(sender)
  const prefix  = CONFIG.BOT_PREFIX.find(p => body.startsWith(p)) || ''
  const command = body.slice(prefix.length).trim().split(/\s+/)[0].toLowerCase()
  const args    = body.slice(prefix.length + command.length).trim().split(/\s+/)
  const text    = body.slice(prefix.length + command.length).trim()
  const isCmd   = CONFIG.BOT_PREFIX.some(p => body.startsWith(p))

  return { type, body, from, isGroup, sender, senderNum, isOwnerSender, prefix, command, args, text, isCmd, msg }
}

// ── HELPER: Reply ────────────────────────────
export async function reply(sock, from, text, quoted = null) {
  return sock.sendMessage(from, { text }, quoted ? { quoted } : {})
}

// ── HELPER: Cek admin group ───────────────────
export async function isAdmin(sock, groupId, jid) {
  try {
    const meta = await sock.groupMetadata(groupId)
    const admins = meta.participants.filter(p => p.admin).map(p => p.id)
    return admins.includes(jid)
  } catch { return false }
}

// ── HELPER: Cek sewa aktif ───────────────────
export function isSewa(groupId) {
  const sewa = sewaDB[groupId]
  if (!sewa) return false
  return new Date(sewa.expired) > new Date()
}

// ── MAIN HANDLER ─────────────────────────────
export async function handleMessage(sock, msg, ctx) {
  const { plugins } = ctx
  const m = extractMessage(msg)
  const { from, isGroup, body, isCmd, command, text, sender, isOwnerSender } = m

  // Log
  if (isCmd) console.log(chalk.cyan(`[CMD] ${m.senderNum} → .${command} ${text}`))

  // ── ANTI-BUG ─────────────────────────────
  if (isGroup && CONFIG.FITUR.ANTI_BUG) {
    const bugPatterns = [
      /[\u202A-\u202E]/, // RTL/LTR override
      /\u0000/,          // null byte
      /@[0-9]{15,}/,     // tag nomor panjang
    ]
    if (bugPatterns.some(r => r.test(body))) {
      const isAdm = await isAdmin(sock, from, sender)
      if (!isAdm && !isOwnerSender) {
        await sock.sendMessage(from, { delete: msg.key })
        await sock.sendMessage(from, {
          text: `⚠️ @${m.senderNum} Pesan bug terdeteksi dan dihapus!`,
          mentions: [sender]
        })
        return
      }
    }
  }

  // ── ANTI-LINK ────────────────────────────
  const gcfg = groupDB[from] || {}
  if (isGroup && gcfg.antiLink && body.match(/https?:\/\/|chat\.whatsapp\.com/i)) {
    const isAdm = await isAdmin(sock, from, sender)
    if (!isAdm && !isOwnerSender) {
      await sock.sendMessage(from, { delete: msg.key })
      await sock.sendMessage(from, {
        text: `🚫 @${m.senderNum} Dilarang kirim link!`,
        mentions: [sender]
      })
      return
    }
  }

  if (!isCmd) return

  // Cek sewa untuk grup (kecuali command .sewa, .menu, .ceksewa dan owner)
  const EXEMPT_CMDS = ['menu', 'allmenu', 'sewa', 'ceksewa', 'payment', 'help', 'owner']
  if (isGroup && !isOwnerSender && !EXEMPT_CMDS.includes(command) && !isSewa(from)) {
    return reply(sock, from, `⚠️ *Bot belum aktif di grup ini!*\nSewa bot dengan ketik *.sewa* untuk info harga.\nHarga: Rp${CONFIG.SEWA_HARGA.toLocaleString('id-ID')}/bulan`, msg)
  }

  // ── ROUTE KE PLUGIN ──────────────────────
  const plugin = plugins.get(command)
  if (plugin) {
    try {
      const isAdm = isGroup ? await isAdmin(sock, from, sender) : false
      await plugin.execute(sock, msg, m, { isAdmin: isAdm, isSewa: isSewa(from), gcfg, groupDB, sewaDB, saveDB })
    } catch (e) {
      console.log(chalk.red(`[PLUGIN ERROR] ${command}:`, e.message))
      await reply(sock, from, `❌ Error: ${e.message}`, msg)
    }
    return
  }

  // Command tidak ditemukan
  await reply(sock, from, `❓ Command *.${command}* tidak ditemukan.\nKetik *.menu* untuk daftar command.`, msg)
}
