# 🤖 AL STUDIO BOT
> **Build · Code · Create** — WhatsApp Bot by AL STUDIO

Bot WhatsApp berbasis [Baileys](https://github.com/WhiskeySockets/Baileys) dengan sistem **pairing code** (tanpa QR scan).

---

## 📋 Fitur Lengkap

| Kategori | Fitur |
|---|---|
| 👤 Pengguna | .menu, .profile, .infogrup, .owner |
| 🎮 Roblox | .apikey, .rbxstatus, .upload, .spoof, .setmap, .cekmod |
| 🎵 Audio Editor | .speed, .nightcore, .slowreverb, .bassboost, .chipmunk, .monster |
| 📥 Downloader | .tiktok, .yt, .ig, .spotify |
| 🖼️ Maker | .stiker, .brat, .rmbg, .hd, .fakesaldo |
| 👑 Moderasi | .kick, .mute, .tagall, .addadmin, .unadmin, .tutup, .buka |
| ⚙️ Pengaturan | .setwelcome, .setgoodbye, .setrules, .rules |
| 🔐 Keamanan | Anti-bug, Anti-link, Anti-call |
| 💰 Sewa Bot | .sewa, .ceksewa, .aktivasisewa |

---

## 🛠️ Cara Install

### Requirements
- Node.js v20+
- ffmpeg (untuk audio processing)
- Git

### Install

```bash
# Clone atau extract folder ini
cd al-studio-bot

# Install dependencies
npm install

# Edit config
nano config.js
# → Ganti OWNER_NUMBER dengan nomor lo (format: 628xxx)
# → Isi ROBLOX_API_KEY kalau punya
```

### Jalankan Bot

```bash
npm start
```

Pertama kali jalankan, bot akan minta nomor WA:
```
[PAIRING] Masukkan nomor WA bot: 6281234567890
```

Setelah masuk nomor, akan muncul **kode pairing 8 digit**:
```
╔══════════════════════════════╗
║   KODE PAIRING: ABCD-1234   ║
╚══════════════════════════════╝
```

**Cara tautkan:**
1. Buka WhatsApp di HP
2. ⋮ → Perangkat Tertaut → Tautkan Perangkat
3. Pilih "Tautkan dengan nomor telepon"
4. Masukkan kode 8 digit
5. ✅ Bot online!

---

## ⚙️ Konfigurasi

Edit `config.js`:

```js
OWNER_NUMBER: ['628xxxxxxxxx'],  // Nomor owner
BOT_NAME: 'AL STUDIO BOT',      // Nama bot
BOT_PREFIX: ['.', '!', '/'],    // Prefix command
SEWA_HARGA: 15000,              // Harga sewa/bulan
```

---

## 💰 Sistem Sewa Bot

Owner aktivasi sewa dengan command:
```
.aktivasisewa [groupId] [bulan]
```
Contoh:
```
.aktivasisewa 628xxx@g.us 1
```

---

## 📁 Struktur File

```
al-studio-bot/
├── index.js          ← Entry point + koneksi Baileys
├── handler.js        ← Handler pesan masuk
├── config.js         ← Konfigurasi bot
├── package.json
├── README.md
├── db/               ← Database JSON (auto-created)
│   ├── sewa.json
│   ├── group.json
│   └── member.json
├── sessions/         ← Session WA (auto-created)
└── plugins/
    ├── index.js      ← Plugin loader
    ├── menu.js       ← Menu, profile, info
    ├── moderasi.js   ← Kick, mute, tagall, dll
    ├── sewa.js       ← Sewa bot, pengaturan grup
    ├── roblox.js     ← Roblox Open Cloud tools
    └── downloader.js ← TikTok, YouTube, IG, Spotify
```

---

## 🔌 Tambah Plugin Baru

Buat file di `plugins/nama.js`:

```js
export default [
  {
    command: 'namacommand',
    description: 'Deskripsi command',
    category: 'Kategori',
    async execute(sock, msg, m, ctx) {
      const { from, text } = m
      await sock.sendMessage(from, { text: 'Halo!' }, { quoted: msg })
    }
  }
]
```

Plugin otomatis ter-load saat bot restart.

---

## 📜 Lisensi

© 2026 **AL STUDIO** — Build · Code · Create  
_Your Idea, Our Creation!_ 👑
