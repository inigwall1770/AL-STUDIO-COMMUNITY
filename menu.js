// ============================================
// AL STUDIO BOT — PLUGIN: MENU & INFO
// ============================================

import { CONFIG, isOwner } from '../config.js'
import { reply } from '../handler.js'
import moment from 'moment-timezone'

const now = () => moment().tz(CONFIG.TIMEZONE)

export default [

  // ── .menu ────────────────────────────────
  {
    command: ['menu', 'allmenu', 'help'],
    description: 'Tampilkan menu utama bot',
    category: 'Utama',
    async execute(sock, msg, m) {
      const { from, sender, senderNum } = m
      const waktu = now().format('HH:mm:ss')
      const tgl   = now().format('dddd, DD MMMM YYYY')

      const teks = `
╔══════════════════════════╗
║  🏆 *AL STUDIO BOT*       ║
║  Build · Code · Create    ║
╚══════════════════════════╝

👤 Halo, @${senderNum}!
⏰ ${waktu} WIB | ${tgl}

━━━━ 📋 *MENU UTAMA* ━━━━

👤 *Pengguna*
• .profile — Info profil kamu
• .infogrup — Info grup ini
• .owner — Kontak owner

🎮 *Roblox Open Cloud*
• .apikey — Hubungkan API Key
• .rbxstatus — Status akun Roblox
• .setmap — Set Place ID game
• .listmap — Daftar map terhubung
• .upload decal/audio/rbxm/anim — Upload asset
• .publishasset — Publish asset ke map
• .cekmod [id] — Cek status moderasi

🎭 *Roblox Spoofer*
• .spoof — Auto spoof animasi & musik

🎵 *Roblox Audio Editor*
• .audioeditor — Menu audio editor
• .anticopy — Anti-copyright audio
• .jernih — Audio jernih/clarity
• .speed [x] — Ubah kecepatan
• .slowmo — Slow motion audio
• .nightcore — Efek nightcore
• .slowreverb — Slowed + reverb
• .vaporwave — Efek vaporwave
• .bassboost — Bass boost
• .chipmunk — Chipmunk voice
• .monster — Deep monster voice
• .uploadaudio — Upload MP3 ke Roblox

🔍 *Bypass Link*
• .bypass [link] — Bypass shortlink
• .delta [link] — Bypass Delta/key

🛠️ *Tools*
• .reactwa [link] — React saluran WA
• .spin [peserta] — Spin & open list
• .luaobf — Obfuscate Lua
• .luadeobf — Deobfuscate Lua
• .storyhd — Story WA HD
• .getnomor — Nomor virtual gratis
• .ceksms [nomor] — Cek SMS/OTP

🎮 *Games & Kuis*
• .asahotak — Asah otak
• .caklontong — Kuis Cak Lontong
• .family100 — Family 100
• .kuis — Kuis umum
• .tekateki — Teka-teki
• .tebaklirik — Tebak lirik lagu
• .tebakhero — Tebak Hero ML

📥 *Downloader*
• .tiktok [link] — Download TikTok
• .yt [link] — Download YouTube
• .ig [link] — Download Instagram
• .spotify [link] — Download Spotify

🖼️ *Maker / Stiker*
• .stiker — Buat stiker dari foto
• .stikera — Stiker audio
• .brat — Brat sticker
• .iqc — iPhone Quote Chat
• .rmbg — Remove background
• .hd — Perjelas foto HD
• .fakesaldo [dana/ovo] — Fake saldo

💎 *Premium Tools*
• .netflix — Netflix Premium
• .amfree — Alight Motion Premium
• .capcut — CapCut Pro trial

👑 *Moderasi Grup* _(Admin)_
• .addadmin [@user] — Jadikan admin
• .unadmin [@user] — Turunkan admin
• .kick [@user] — Keluarkan member
• .mute [@user] — Mute member
• .muteall — Mute semua non-admin
• .tagall — Tag semua member
• .tutup — Tutup grup
• .buka — Buka grup

⚙️ *Pengaturan Grup* _(Admin)_
• .setwelcome [teks] — Set welcome
• .setgoodbye [teks] — Set goodbye
• .setrules [teks] — Set rules
• .rules — Lihat rules
• .jadwalsholat — Jadwal sholat

💰 *Sewa Bot*
• .sewa — Info sewa bot
• .ceksewa — Cek masa aktif sewa

🔐 *Keamanan Grup* _(Admin)_
• .antibug on/off — Anti pesan bug
• .antilink on/off — Anti link
• .anticall on/off — Anti panggilan
• .antispam on/off — Anti spam

━━━━━━━━━━━━━━━━━━━━━━━━━━
_© 2026 AL STUDIO — All Rights Reserved_
`.trim()

      await sock.sendMessage(from, {
        text: teks,
        mentions: [sender]
      }, { quoted: msg })
    }
  },

  // ── .profile ─────────────────────────────
  {
    command: 'profile',
    description: 'Lihat info profil sendiri',
    category: 'Pengguna',
    async execute(sock, msg, m) {
      const { from, sender, senderNum } = m
      await reply(sock, from, `
👤 *Profile Kamu*
━━━━━━━━━━━━━━
📱 Nomor : +${senderNum}
🆔 JID   : ${sender}
👑 Status : ${isOwner(sender) ? 'Owner AL STUDIO 👑' : 'Member'}
⏰ Waktu  : ${now().format('HH:mm:ss')} WIB
📅 Tanggal: ${now().format('DD/MM/YYYY')}
      `.trim(), msg)
    }
  },

  // ── .owner ───────────────────────────────
  {
    command: 'owner',
    description: 'Kontak owner bot',
    category: 'Pengguna',
    async execute(sock, msg, m) {
      const { from } = m
      const ownerJID = `${CONFIG.OWNER_NUMBER[0]}@s.whatsapp.net`
      await sock.sendMessage(from, {
        text: `👑 *Owner AL STUDIO BOT*\n\n📱 WA: wa.me/${CONFIG.OWNER_NUMBER[0]}\n🎮 Platform: Roblox Studio\n💼 Layanan: Bot WA, Roblox Tools, Sosmed Booster\n\n_Build · Code · Create_`,
        contextInfo: {
          mentionedJid: [ownerJID],
          forwardingScore: 1,
          isForwarded: false
        }
      }, { quoted: msg })
    }
  },

  // ── .infogrup ────────────────────────────
  {
    command: ['infogrup', 'infogroup'],
    description: 'Info detail grup',
    category: 'Pengguna',
    async execute(sock, msg, m) {
      const { from, isGroup } = m
      if (!isGroup) return reply(sock, from, '❌ Command ini hanya untuk grup!', msg)
      const meta = await sock.groupMetadata(from)
      const admins = meta.participants.filter(p => p.admin).map(p => `+${p.id.replace('@s.whatsapp.net', '')}`)
      await reply(sock, from, `
ℹ️ *Info Grup*
━━━━━━━━━━━━━━
📛 Nama    : ${meta.subject}
🆔 ID      : ${from}
👥 Member  : ${meta.participants.length}
👑 Admin   : ${admins.join(', ')}
📝 Deskripsi: ${meta.desc || '-'}
📅 Dibuat  : ${new Date(meta.creation * 1000).toLocaleDateString('id-ID')}
      `.trim(), msg)
    }
  },

]
