// ============================================
// AL STUDIO BOT — PLUGIN: SEWA, SETTING, SECURITY
// ============================================

import { reply, isAdmin } from '../handler.js'
import { CONFIG, isOwner } from '../config.js'
import { sewaDB, groupDB, saveDB } from '../index.js'
import moment from 'moment-timezone'

const now = () => moment().tz(CONFIG.TIMEZONE)

export default [

  // ── .sewa ────────────────────────────────
  {
    command: 'sewa',
    description: 'Info & order sewa bot',
    category: 'Sewa Bot',
    async execute(sock, msg, m) {
      const { from } = m
      const info = sewaDB[from]
      const aktif = info && new Date(info.expired) > new Date()

      await reply(sock, from, `
💰 *SEWA BOT AL STUDIO*
━━━━━━━━━━━━━━━━━━━━
🤖 Bot : AL STUDIO BOT
💵 Harga: Rp${CONFIG.SEWA_HARGA.toLocaleString('id-ID')}/bulan
🔧 Fitur: ALL FEATURE UNLOCKED

📊 Status Sewa Grup Ini:
${aktif
  ? `✅ AKTIF hingga ${moment(info.expired).tz(CONFIG.TIMEZONE).format('DD/MM/YYYY HH:mm')} WIB`
  : '❌ TIDAK AKTIF'
}

━━━━━━━━━━━━━━━━━━━━
💳 *Cara Bayar:*
1. Scan QRIS atau transfer DANA
2. QRIS  : ${CONFIG.SEWA_QRIS}
3. DANA  : ${CONFIG.SEWA_DANA}
4. Kirim bukti bayar ke owner
5. Owner aktifkan bot di grup ini

👑 Owner: wa.me/${CONFIG.OWNER_NUMBER[0]}
      `.trim(), msg)
    }
  },

  // ── .ceksewa ─────────────────────────────
  {
    command: 'ceksewa',
    description: 'Cek masa aktif sewa',
    category: 'Sewa Bot',
    async execute(sock, msg, m) {
      const { from } = m
      const info = sewaDB[from]
      if (!info || new Date(info.expired) <= new Date()) {
        return reply(sock, from, '❌ Grup ini belum menyewa bot.\nKetik *.sewa* untuk info harga.', msg)
      }
      const exp = moment(info.expired).tz(CONFIG.TIMEZONE)
      const sisa = exp.diff(now(), 'days')
      await reply(sock, from, `
✅ *Status Sewa Bot*
━━━━━━━━━━━━━━
📅 Aktif   : ${moment(info.start).tz(CONFIG.TIMEZONE).format('DD/MM/YYYY')}
⏳ Expired : ${exp.format('DD/MM/YYYY HH:mm')} WIB
📆 Sisa    : ${sisa} hari
      `.trim(), msg)
    }
  },

  // ── .aktivasisewa (owner only) ───────────
  {
    command: 'aktivasisewa',
    description: 'Aktivasi sewa untuk grup (Owner only)',
    category: 'Sewa Bot',
    async execute(sock, msg, m) {
      const { from, sender, args } = m
      if (!isOwner(sender)) return reply(sock, from, '❌ Hanya owner!', msg)

      // Format: .aktivasisewa [groupId] [bulan]
      const groupId = args[0]?.includes('@g.us') ? args[0] : from
      const bulan   = parseInt(args[1] || args[0]) || 1

      const start   = now().toDate()
      const expired = now().add(bulan, 'months').toDate()

      sewaDB[groupId] = { start, expired, activatedBy: m.senderNum, bulan }
      saveDB('sewa', sewaDB)

      await reply(sock, from, `✅ Sewa ${bulan} bulan diaktivasi untuk grup:\n${groupId}\nExpired: ${moment(expired).tz(CONFIG.TIMEZONE).format('DD/MM/YYYY HH:mm')} WIB`, msg)
    }
  },

  // ── .setwelcome ──────────────────────────
  {
    command: 'setwelcome',
    description: 'Set teks welcome member baru',
    category: 'Pengaturan Grup',
    async execute(sock, msg, m, ctx) {
      const { from, sender, text, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)
      if (!text) return reply(sock, from, '❌ Contoh: .setwelcome Halo {nama} selamat datang di {grup}!', msg)

      const gcfg = ctx.gcfg || {}
      gcfg.welcomeText = text
      ctx.groupDB[from] = gcfg
      saveDB('group', ctx.groupDB)
      await reply(sock, from, `✅ Teks welcome diset:\n${text}\n\n_Gunakan {nama} dan {grup} sebagai placeholder_`, msg)
    }
  },

  // ── .setgoodbye ──────────────────────────
  {
    command: 'setgoodbye',
    description: 'Set teks goodbye member keluar',
    category: 'Pengaturan Grup',
    async execute(sock, msg, m, ctx) {
      const { from, sender, text, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)
      if (!text) return reply(sock, from, '❌ Contoh: .setgoodbye Selamat tinggal {nama}!', msg)

      const gcfg = ctx.gcfg || {}
      gcfg.goodbyeText = text
      ctx.groupDB[from] = gcfg
      saveDB('group', ctx.groupDB)
      await reply(sock, from, `✅ Teks goodbye diset:\n${text}`, msg)
    }
  },

  // ── .setrules ────────────────────────────
  {
    command: 'setrules',
    description: 'Set rules grup',
    category: 'Pengaturan Grup',
    async execute(sock, msg, m, ctx) {
      const { from, sender, text, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)
      if (!text) return reply(sock, from, '❌ Contoh: .setrules 1. Dilarang spam\n2. Sopan', msg)

      const gcfg = ctx.gcfg || {}
      gcfg.rules = text
      ctx.groupDB[from] = gcfg
      saveDB('group', ctx.groupDB)
      await reply(sock, from, '✅ Rules grup berhasil diset!', msg)
    }
  },

  // ── .rules ───────────────────────────────
  {
    command: 'rules',
    description: 'Lihat rules grup',
    category: 'Pengaturan Grup',
    async execute(sock, msg, m, ctx) {
      const { from, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      const gcfg = ctx.gcfg || {}
      await reply(sock, from, `📋 *Rules Grup*\n━━━━━━━━━━━\n${gcfg.rules || CONFIG.RULES_TEXT}`, msg)
    }
  },

  // ── .antibug ─────────────────────────────
  {
    command: 'antibug',
    description: 'On/off anti bug crash',
    category: 'Keamanan',
    async execute(sock, msg, m, ctx) {
      const { from, sender, args, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)

      const status = args[0]?.toLowerCase()
      if (!['on','off'].includes(status)) return reply(sock, from, '❌ Gunakan: .antibug on / .antibug off', msg)

      const gcfg = ctx.gcfg || {}
      gcfg.antiBug = status === 'on'
      ctx.groupDB[from] = gcfg
      saveDB('group', ctx.groupDB)
      await reply(sock, from, `🛡️ Anti Bug: ${status === 'on' ? '✅ ON' : '❌ OFF'}`, msg)
    }
  },

  // ── .antilink ────────────────────────────
  {
    command: 'antilink',
    description: 'On/off anti kirim link',
    category: 'Keamanan',
    async execute(sock, msg, m, ctx) {
      const { from, sender, args, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)

      const status = args[0]?.toLowerCase()
      if (!['on','off'].includes(status)) return reply(sock, from, '❌ Gunakan: .antilink on / .antilink off', msg)

      const gcfg = ctx.gcfg || {}
      gcfg.antiLink = status === 'on'
      ctx.groupDB[from] = gcfg
      saveDB('group', ctx.groupDB)
      await reply(sock, from, `🔗 Anti Link: ${status === 'on' ? '✅ ON' : '❌ OFF'}`, msg)
    }
  },

]
