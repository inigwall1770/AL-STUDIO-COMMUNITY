// ============================================
// AL STUDIO BOT — CONFIG
// ============================================

export const CONFIG = {
  // BOT IDENTITY
  BOT_NAME: 'AL STUDIO BOT',
  BOT_VERSION: '1.0.0',
  BOT_PREFIX: ['.', '!', '/'],
  OWNER_NUMBER: ['6285960336603'], // Ganti dengan nomor owner (format: 628xxx)
  OWNER_NAME: 'AL STUDIO',

  // ROBLOX OPEN CLOUD
  ROBLOX_API_KEY: '',       // Isi API key Roblox owner
  ROBLOX_OWNER_ID: '',      // User ID atau Group ID owner
  ROBLOX_OWNER_TYPE: 'User', // 'User' atau 'Group'

  // SEWA BOT — harga per bulan (Rp)
  SEWA_HARGA: 15000,
  SEWA_QRIS: 'ID1026474760125A01', // NMID dari QRIS AL STUDIO
  SEWA_DANA: '081213340817',       // Nomor DANA owner

  // TIMEZONE
  TIMEZONE: 'Asia/Jakarta',

  // FITUR TOGGLE (true = aktif, false = nonaktif)
  FITUR: {
    ANTI_BUG: true,
    ANTI_CALL: true,
    ANTI_LINK: false,
    WELCOME: true,
    GOODBYE: true,
    JADWAL_SHOLAT: false,
    ROBLOX_DETECTION: false,
  },

  // TEKS DEFAULT
  WELCOME_TEXT: '👋 Selamat datang *{nama}* di *{grup}*!\nSemoga nyaman di sini 🎉',
  GOODBYE_TEXT: '👋 Sampai jumpa *{nama}*!\nSemoga sukses selalu 🙏',
  RULES_TEXT: '📋 *Rules Grup*\n1. Dilarang spam\n2. Sopan & saling menghormati\n3. Dilarang SARA\n4. Ikuti arahan admin',
}

// Cek apakah nomor adalah owner
export const isOwner = (jid) => {
  const nomor = jid.replace('@s.whatsapp.net', '').replace('@g.us', '')
  return CONFIG.OWNER_NUMBER.includes(nomor)
}

// Format nomor ke JID
export const toJID = (nomor) => nomor.includes('@') ? nomor : `${nomor}@s.whatsapp.net`
