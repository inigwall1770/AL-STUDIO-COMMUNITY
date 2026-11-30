// ============================================
// AL STUDIO BOT — PLUGIN: ROBLOX OPEN CLOUD
// ============================================

import { reply } from '../handler.js'
import { CONFIG, isOwner } from '../config.js'
import { memberDB, saveDB } from '../index.js'
import axios from 'axios'
import FormData from 'form-data'
import { downloadContentFromMessage } from '@whiskeysockets/baileys'
import fs from 'fs'
import path from 'path'

const RBX_BASE = 'https://apis.roblox.com'

// ── Helper: download media dari WA ───────────
async function downloadMedia(msg, type) {
  const stream = await downloadContentFromMessage(msg.message[`${type}Message`], type)
  const chunks = []
  for await (const chunk of stream) chunks.push(chunk)
  return Buffer.concat(chunks)
}

// ── Helper: get API key member ───────────────
function getMemberKey(senderNum) {
  return memberDB[senderNum]?.robloxApiKey || CONFIG.ROBLOX_API_KEY || null
}

export default [

  // ── .apikey ──────────────────────────────
  {
    command: 'apikey',
    description: 'Hubungkan API Key Roblox via chat pribadi',
    category: 'Roblox Open Cloud',
    async execute(sock, msg, m) {
      const { from, sender, senderNum, isGroup, text } = m

      // Kalau di group, suruh ke DM
      if (isGroup && !text) {
        return reply(sock, from, `🔑 Untuk keamanan, kirim API Key via chat *pribadi* ke bot.\n\nFormat: *.apikey YOUR_API_KEY YOUR_USER_ID*\n\nDapatkan API Key di:\ncreator.roblox.com → Credentials`, msg)
      }

      const [key, uid] = text.split(/\s+/)
      if (!key || !uid) return reply(sock, from, '❌ Format: .apikey [API_KEY] [USER_ID_ROBLOX]', msg)

      // Validasi API key ke Roblox
      try {
        const res = await axios.get(`${RBX_BASE}/cloud/v2/users/${uid}`, {
          headers: { 'x-api-key': key },
          timeout: 8000
        })
        const username = res.data?.displayName || res.data?.name || uid
        memberDB[senderNum] = { ...(memberDB[senderNum] || {}), robloxApiKey: key, robloxUserId: uid, robloxName: username }
        saveDB('member', memberDB)
        await reply(sock, from, `✅ *API Key Roblox tersimpan!*\n\n👤 Username : ${username}\n🆔 User ID  : ${uid}\n🔑 API Key  : ****${key.slice(-6)}\n\nSekarang kamu bisa pakai fitur Roblox Open Cloud!`, msg)
      } catch (e) {
        await reply(sock, from, `❌ API Key tidak valid atau User ID salah!\nPastikan API Key punya permission yang cukup.\n\nError: ${e.response?.status || e.message}`, msg)
      }
    }
  },

  // ── .rbxstatus ───────────────────────────
  {
    command: 'rbxstatus',
    description: 'Lihat status akun Roblox terhubung',
    category: 'Roblox Open Cloud',
    async execute(sock, msg, m) {
      const { from, senderNum } = m
      const data = memberDB[senderNum]
      if (!data?.robloxApiKey) return reply(sock, from, '❌ Belum ada API Key!\nKirim *.apikey* dulu via chat pribadi.', msg)
      await reply(sock, from, `🎮 *Status Akun Roblox*\n━━━━━━━━━━━━━━\n👤 Username: ${data.robloxName || '-'}\n🆔 User ID : ${data.robloxUserId}\n🔑 API Key : ****${data.robloxApiKey.slice(-6)}\n✅ Status  : Terhubung`, msg)
    }
  },

  // ── .upload (decal/audio/rbxm/anim) ──────
  {
    command: ['upload', 'uploadasset'],
    description: 'Upload asset ke Roblox (kirim file + caption .upload)',
    category: 'Roblox Open Cloud',
    async execute(sock, msg, m) {
      const { from, senderNum, type, args } = m
      const apiKey = getMemberKey(senderNum)
      if (!apiKey) return reply(sock, from, '❌ API Key belum diset! Gunakan *.apikey* dulu.', msg)

      const uid = memberDB[senderNum]?.robloxUserId || CONFIG.ROBLOX_OWNER_ID
      if (!uid) return reply(sock, from, '❌ User ID belum diset!', msg)

      const subtype = args[0]?.toLowerCase() || 'decal'
      const nama    = args.slice(1).join(' ') || 'AL STUDIO Asset'

      // Map subtype ke Roblox assetType
      const assetTypeMap = {
        decal: 'Decal', audio: 'Audio', rbxm: 'Model',
        model: 'Model', anim: 'Animation', animasi: 'Animation'
      }
      const assetType = assetTypeMap[subtype]
      if (!assetType) return reply(sock, from, `❌ Tipe tidak valid!\nPilihan: decal, audio, rbxm, anim\nContoh: *.upload decal Nama Decal*`, msg)

      // Cek apakah ada media dikirim
      const mediaType = msg.message?.imageMessage ? 'image'
        : msg.message?.audioMessage ? 'audio'
        : msg.message?.documentMessage ? 'document'
        : null
      if (!mediaType) return reply(sock, from, `📎 Kirim file *${assetType}* dengan caption *.upload ${subtype} [nama]*`, msg)

      await reply(sock, from, `⏳ Mengupload *${nama}* (${assetType}) ke Roblox...`, msg)

      try {
        const buf  = await downloadMedia(msg, mediaType)
        const ext  = mediaType === 'image' ? '.png' : mediaType === 'audio' ? '.mp3' : '.rbxm'
        const tmpFile = `./tmp_${Date.now()}${ext}`
        fs.writeFileSync(tmpFile, buf)

        const form = new FormData()
        form.append('request', JSON.stringify({
          assetType,
          displayName: nama,
          description: `Uploaded by AL STUDIO BOT`,
          creationContext: { creator: { userId: uid } }
        }))
        form.append('fileContent', fs.createReadStream(tmpFile), { filename: `asset${ext}` })

        const res = await axios.post(`${RBX_BASE}/assets/v1/assets`, form, {
          headers: { 'x-api-key': apiKey, ...form.getHeaders() },
          timeout: 30000
        })

        fs.unlinkSync(tmpFile)
        const operationId = res.data?.operationId || res.data?.path || '-'
        await reply(sock, from, `✅ *Upload Berhasil!*\n\n📦 Asset  : ${nama}\n🎭 Tipe   : ${assetType}\n🆔 Op ID  : ${operationId}\n\nCek status moderasi: *.cekmod ${operationId}*`, msg)
      } catch (e) {
        await reply(sock, from, `❌ Upload gagal!\n${e.response?.data?.message || e.message}`, msg)
      }
    }
  },

  // ── .cekmod ──────────────────────────────
  {
    command: 'cekmod',
    description: 'Cek status moderasi asset ID',
    category: 'Roblox Open Cloud',
    async execute(sock, msg, m) {
      const { from, senderNum, args } = m
      const apiKey = getMemberKey(senderNum)
      if (!apiKey) return reply(sock, from, '❌ API Key belum diset!', msg)

      const opId = args[0]
      if (!opId) return reply(sock, from, '❌ Format: .cekmod [operation_id atau asset_id]', msg)

      try {
        const res = await axios.get(`${RBX_BASE}/assets/v1/${opId}`, {
          headers: { 'x-api-key': apiKey },
          timeout: 10000
        })
        const d = res.data
        await reply(sock, from, `🔍 *Status Moderasi*\n━━━━━━━━━━━\n🆔 ID     : ${opId}\n📛 Nama   : ${d.displayName || '-'}\n📦 Tipe   : ${d.assetType || '-'}\n✅ Status : ${d.moderationResult?.moderationState || d.state || 'Pending'}\n🔗 Asset ID: ${d.assetId || '-'}`, msg)
      } catch (e) {
        await reply(sock, from, `❌ Gagal cek status!\n${e.response?.data?.message || e.message}`, msg)
      }
    }
  },

  // ── .spoof ───────────────────────────────
  {
    command: 'spoof',
    description: 'Auto spoof animasi & musik Roblox',
    category: 'Roblox Spoofer',
    async execute(sock, msg, m) {
      const { from, senderNum, text } = m
      const apiKey = getMemberKey(senderNum)
      if (!apiKey) return reply(sock, from, '❌ API Key belum diset!', msg)

      const ids = text.split(/[\s,]+/).filter(Boolean)
      if (!ids.length) return reply(sock, from, '❌ Format: .spoof [ID1] [ID2] ...\nContoh: .spoof 123456 789012', msg)

      await reply(sock, from, `⏳ Memulai spoof ${ids.length} asset ID...`, msg)

      const results = []
      for (const id of ids) {
        try {
          const res = await axios.patch(`${RBX_BASE}/assets/v1/assets/${id}`, {
            displayName: `AL STUDIO ${Date.now()}`
          }, {
            headers: { 'x-api-key': apiKey, 'Content-Type': 'application/json' },
            timeout: 10000
          })
          results.push(`✅ ${id} — OK`)
        } catch (e) {
          results.push(`❌ ${id} — ${e.response?.status || 'Error'}`)
        }
      }

      await reply(sock, from, `🎭 *Hasil Spoof*\n━━━━━━━━━━\n${results.join('\n')}`, msg)
    }
  },

  // ── .setmap ──────────────────────────────
  {
    command: 'setmap',
    description: 'Set Place ID game Roblox',
    category: 'Roblox Open Cloud',
    async execute(sock, msg, m) {
      const { from, senderNum, args } = m
      const placeId = args[0]
      if (!placeId || isNaN(placeId)) return reply(sock, from, '❌ Format: .setmap [Place_ID]\nContoh: .setmap 123456789', msg)

      memberDB[senderNum] = { ...(memberDB[senderNum] || {}), robloxPlaceId: placeId }
      saveDB('member', memberDB)
      await reply(sock, from, `✅ Place ID berhasil disimpan: *${placeId}*`, msg)
    }
  },

]
