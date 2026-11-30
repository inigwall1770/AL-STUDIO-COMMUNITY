// ============================================
// AL STUDIO BOT — PLUGIN: DOWNLOADER
// ============================================

import { reply } from '../handler.js'
import axios from 'axios'

// Helper: ukuran file
const fmtSize = b => b > 1e6 ? `${(b/1e6).toFixed(1)} MB` : `${(b/1e3).toFixed(0)} KB`

export default [

  // ── .tiktok ──────────────────────────────
  {
    command: ['tiktok', 'tt'],
    description: 'Download video/audio TikTok',
    category: 'Downloader',
    async execute(sock, msg, m) {
      const { from, text } = m
      if (!text || !text.includes('tiktok.com')) return reply(sock, from, '❌ Format: .tiktok [link_tiktok]', msg)

      await reply(sock, from, '⏳ Mengambil video TikTok...', msg)
      try {
        // Pakai API publik tikwm
        const res = await axios.post('https://www.tikwm.com/api/', { url: text, count: 12, cursor: 0, web: 1, hd: 1 }, { timeout: 15000 })
        const d = res.data?.data
        if (!d) throw new Error('Tidak dapat mengambil data')

        await sock.sendMessage(from, {
          video: { url: d.hdplay || d.play },
          caption: `🎵 *${d.title || 'TikTok Video'}*\n👤 @${d.author?.unique_id || '-'}\n❤️ ${d.digg_count?.toLocaleString() || 0} likes\n\n_AL STUDIO BOT_`
        }, { quoted: msg })
      } catch (e) {
        await reply(sock, from, `❌ Gagal download: ${e.message}`, msg)
      }
    }
  },

  // ── .yt ──────────────────────────────────
  {
    command: ['yt', 'youtube'],
    description: 'Download video/audio YouTube',
    category: 'Downloader',
    async execute(sock, msg, m) {
      const { from, text, args } = m
      const link = args[0]
      const mode = args[1]?.toLowerCase() || 'video' // video atau audio

      if (!link || !link.includes('youtube.com') && !link.includes('youtu.be')) {
        return reply(sock, from, '❌ Format: .yt [link] [video/audio]\nContoh: .yt https://youtu.be/xxx audio', msg)
      }

      await reply(sock, from, `⏳ Mengambil ${mode === 'audio' ? 'audio MP3' : 'video MP4'} YouTube...`, msg)
      try {
        // Pakai y2mate API (publik)
        const encoded = encodeURIComponent(link)
        const apiUrl = mode === 'audio'
          ? `https://api.vevioz.com/api/button/mp3/${encoded}`
          : `https://api.vevioz.com/api/button/videos/${encoded}`

        const res = await axios.get(apiUrl, { timeout: 20000 })
        // Simpel — info saja karena streaming video besar
        await reply(sock, from, `✅ *YouTube Downloader*\n\n🔗 Link: ${link}\n📥 Mode: ${mode}\n\n_Download melalui:_\nhttps://y2mate.com\natau\nhttps://yt1s.com`, msg)
      } catch (e) {
        await reply(sock, from, `❌ Gagal download: ${e.message}`, msg)
      }
    }
  },

  // ── .ig ──────────────────────────────────
  {
    command: ['ig', 'instagram'],
    description: 'Download Reels/foto Instagram',
    category: 'Downloader',
    async execute(sock, msg, m) {
      const { from, text } = m
      if (!text || !text.includes('instagram.com')) return reply(sock, from, '❌ Format: .ig [link_instagram]', msg)

      await reply(sock, from, '⏳ Mengambil konten Instagram...', msg)
      try {
        const res = await axios.get(`https://api.igdownloader.app/api/instagram?url=${encodeURIComponent(text)}`, { timeout: 15000 })
        const data = res.data
        if (!data || data.status !== 'ok') throw new Error('Gagal ambil data')

        const media = data.media?.[0]
        if (media?.type === 'video') {
          await sock.sendMessage(from, { video: { url: media.url }, caption: '📸 Instagram Video\n\n_AL STUDIO BOT_' }, { quoted: msg })
        } else if (media?.url) {
          await sock.sendMessage(from, { image: { url: media.url }, caption: '📸 Instagram Photo\n\n_AL STUDIO BOT_' }, { quoted: msg })
        } else {
          throw new Error('Format tidak didukung')
        }
      } catch (e) {
        await reply(sock, from, `❌ Gagal: ${e.message}\nPastikan postingan tidak privat.`, msg)
      }
    }
  },

  // ── .spotify ─────────────────────────────
  {
    command: 'spotify',
    description: 'Download lagu MP3 dari Spotify',
    category: 'Downloader',
    async execute(sock, msg, m) {
      const { from, text } = m
      if (!text || !text.includes('spotify.com')) return reply(sock, from, '❌ Format: .spotify [link_track_spotify]', msg)

      await reply(sock, from, '⏳ Mengambil lagu dari Spotify...', msg)
      try {
        // Spotifymate API
        const res = await axios.get(`https://spotifymate.com/api?url=${encodeURIComponent(text)}`, { timeout: 20000 })
        const dl = res.data?.link
        if (!dl) throw new Error('Link download tidak ditemukan')

        await sock.sendMessage(from, {
          audio: { url: dl },
          mimetype: 'audio/mpeg',
          fileName: 'spotify_track.mp3'
        }, { quoted: msg })
      } catch (e) {
        await reply(sock, from, `❌ Gagal: ${e.message}`, msg)
      }
    }
  },

  // ── .stiker ──────────────────────────────
  {
    command: ['stiker', 'sticker', 's'],
    description: 'Buat stiker dari foto/video',
    category: 'Maker',
    async execute(sock, msg, m) {
      const { from } = m
      const isImg = msg.message?.imageMessage
      const isVid = msg.message?.videoMessage

      if (!isImg && !isVid) {
        const quoted = msg.message?.extendedTextMessage?.contextInfo?.quotedMessage
        if (!quoted?.imageMessage && !quoted?.videoMessage) {
          return reply(sock, from, '❌ Kirim/quote foto atau video dengan caption *.stiker*', msg)
        }
      }

      await reply(sock, from, '⏳ Membuat stiker...', msg)
      try {
        const mediaMsg = isImg ? msg : { message: msg.message?.extendedTextMessage?.contextInfo?.quotedMessage }
        const type     = mediaMsg.message?.imageMessage ? 'image' : 'video'
        const buf      = await downloadMedia(mediaMsg, type)
        await sock.sendMessage(from, {
          sticker: buf
        }, { quoted: msg })
      } catch (e) {
        await reply(sock, from, `❌ Gagal buat stiker: ${e.message}`, msg)
      }
    }
  },

]

async function downloadMedia(msg, type) {
  const { downloadContentFromMessage } = await import('@whiskeysockets/baileys')
  const stream = await downloadContentFromMessage(msg.message[`${type}Message`], type)
  const chunks = []
  for await (const chunk of stream) chunks.push(chunk)
  return Buffer.concat(chunks)
}
