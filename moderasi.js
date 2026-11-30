// ============================================
// AL STUDIO BOT — PLUGIN: MODERASI GRUP
// ============================================

import { reply, isAdmin } from '../handler.js'
import { CONFIG, isOwner } from '../config.js'
import { groupDB, saveDB } from '../index.js'

// Helper: cek apakah bot adalah admin
async function botIsAdmin(sock, groupId) {
  const botJid = sock.user.id.replace(/:.*@/, '@')
  return isAdmin(sock, groupId, botJid)
}

export default [

  // ── .kick ────────────────────────────────
  {
    command: ['kick', 'keluarkan'],
    description: 'Keluarkan member dari grup',
    category: 'Moderasi',
    async execute(sock, msg, m, ctx) {
      const { from, sender, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)
      if (!await botIsAdmin(sock, from)) return reply(sock, from, '❌ Bot harus jadi admin!', msg)

      const target = msg.message?.extendedTextMessage?.contextInfo?.participant
        || m.args[0]?.replace(/[^0-9]/g, '') + '@s.whatsapp.net'
      if (!target) return reply(sock, from, '❌ Tag member yang ingin di-kick!', msg)

      await sock.groupParticipantsUpdate(from, [target], 'remove')
      await reply(sock, from, `✅ @${target.replace('@s.whatsapp.net', '')} berhasil dikeluarkan.`, msg)
    }
  },

  // ── .mute ────────────────────────────────
  {
    command: 'mute',
    description: 'Mute member (pesan dihapus otomatis)',
    category: 'Moderasi',
    async execute(sock, msg, m, ctx) {
      const { from, sender, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)

      const target = msg.message?.extendedTextMessage?.contextInfo?.participant
      if (!target) return reply(sock, from, '❌ Tag member yang ingin di-mute!', msg)
      const targetNum = target.replace('@s.whatsapp.net', '')

      const gcfg = ctx.gcfg || {}
      if (!gcfg.mutedList) gcfg.mutedList = []
      if (!gcfg.mutedList.includes(target)) gcfg.mutedList.push(target)
      ctx.groupDB[from] = gcfg
      saveDB('group', ctx.groupDB)

      await reply(sock, from, `🔇 @${targetNum} telah di-mute. Pesan dari member ini akan dihapus otomatis.`, msg)
    }
  },

  // ── .unmute ──────────────────────────────
  {
    command: 'unmute',
    description: 'Buka mute member',
    category: 'Moderasi',
    async execute(sock, msg, m, ctx) {
      const { from, sender, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)

      const target = msg.message?.extendedTextMessage?.contextInfo?.participant
      if (!target) return reply(sock, from, '❌ Tag member yang ingin di-unmute!', msg)

      const gcfg = ctx.gcfg || {}
      gcfg.mutedList = (gcfg.mutedList || []).filter(j => j !== target)
      ctx.groupDB[from] = gcfg
      saveDB('group', ctx.groupDB)

      await reply(sock, from, `🔊 @${target.replace('@s.whatsapp.net', '')} berhasil di-unmute.`, msg)
    }
  },

  // ── .muteall ─────────────────────────────
  {
    command: 'muteall',
    description: 'Mute semua member non-admin',
    category: 'Moderasi',
    async execute(sock, msg, m, ctx) {
      const { from, sender, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)
      if (!await botIsAdmin(sock, from)) return reply(sock, from, '❌ Bot harus jadi admin!', msg)

      await sock.groupSettingUpdate(from, 'announcement')
      await reply(sock, from, '🔇 Grup ditutup — hanya admin yang bisa kirim pesan.', msg)
    }
  },

  // ── .tutup ───────────────────────────────
  {
    command: 'tutup',
    description: 'Tutup grup (hanya admin kirim pesan)',
    category: 'Moderasi',
    async execute(sock, msg, m, ctx) {
      const { from, sender, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)
      if (!await botIsAdmin(sock, from)) return reply(sock, from, '❌ Bot harus jadi admin!', msg)
      await sock.groupSettingUpdate(from, 'announcement')
      await reply(sock, from, '🔒 Grup ditutup. Hanya admin yang bisa kirim pesan.', msg)
    }
  },

  // ── .buka ────────────────────────────────
  {
    command: 'buka',
    description: 'Buka grup (semua bisa kirim pesan)',
    category: 'Moderasi',
    async execute(sock, msg, m, ctx) {
      const { from, sender, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)
      if (!await botIsAdmin(sock, from)) return reply(sock, from, '❌ Bot harus jadi admin!', msg)
      await sock.groupSettingUpdate(from, 'not_announcement')
      await reply(sock, from, '🔓 Grup dibuka. Semua member bisa kirim pesan.', msg)
    }
  },

  // ── .tagall ──────────────────────────────
  {
    command: 'tagall',
    description: 'Tag semua member grup',
    category: 'Moderasi',
    async execute(sock, msg, m, ctx) {
      const { from, sender, isGroup, text } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)

      const meta = await sock.groupMetadata(from)
      const members = meta.participants.map(p => p.id)
      const mentions = members.map(j => `@${j.replace('@s.whatsapp.net', '')}`).join(' ')
      const pesan = text || '📢 Perhatian semua member!'

      await sock.sendMessage(from, {
        text: `${pesan}\n\n${mentions}`,
        mentions: members
      }, { quoted: msg })
    }
  },

  // ── .addadmin ────────────────────────────
  {
    command: 'addadmin',
    description: 'Jadikan member sebagai admin',
    category: 'Moderasi',
    async execute(sock, msg, m, ctx) {
      const { from, sender, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)
      if (!await botIsAdmin(sock, from)) return reply(sock, from, '❌ Bot harus jadi admin!', msg)

      const target = msg.message?.extendedTextMessage?.contextInfo?.participant
      if (!target) return reply(sock, from, '❌ Tag member yang ingin dijadikan admin!', msg)

      await sock.groupParticipantsUpdate(from, [target], 'promote')
      await reply(sock, from, `👑 @${target.replace('@s.whatsapp.net', '')} berhasil dijadikan admin!`, msg)
    }
  },

  // ── .unadmin ─────────────────────────────
  {
    command: 'unadmin',
    description: 'Turunkan admin menjadi member',
    category: 'Moderasi',
    async execute(sock, msg, m, ctx) {
      const { from, sender, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Hanya untuk grup!', msg)
      if (!ctx.isAdmin && !isOwner(sender)) return reply(sock, from, '❌ Hanya admin!', msg)
      if (!await botIsAdmin(sock, from)) return reply(sock, from, '❌ Bot harus jadi admin!', msg)

      const target = msg.message?.extendedTextMessage?.contextInfo?.participant
      if (!target) return reply(sock, from, '❌ Tag admin yang ingin diturunkan!', msg)

      await sock.groupParticipantsUpdate(from, [target], 'demote')
      await reply(sock, from, `🔽 @${target.replace('@s.whatsapp.net', '')} diturunkan dari admin.`, msg)
    }
  },

]
