# 👑 AL STUDIO COMMUNITY
> **Build · Code · Create** — Your Idea, Our Creation!

Platform web komunitas AL STUDIO: tools Roblox, social media booster, AI assistant berbasis Claude, dan command center interaktif.

---

## 🚀 Fitur

| Fitur | Deskripsi |
|---|---|
| ⚡ **CMD Terminal** | Terminal interaktif, ketik `.cmd` untuk lihat semua command |
| 🎮 **Roblox Tools** | Spoof audio/asset ID, upload RBXM / RBXL / Decal / Animasi |
| 📱 **Social Boost** | Order suntik followers/like/viewers TikTok, IG, Saluran WA |
| 🤖 **AI Chat** | AI asisten berbasis Claude — bantu scripting, konsultasi teknis |
| 💎 **Price List** | Semua daftar harga lengkap, update otomatis dari `data.json` |
| 🔐 **Auth System** | Login via Email atau Google |

---

## 📁 Struktur File

```
al-studio-community/
├── index.html          ← Website utama (single-page app)
├── data.json           ← Data harga & command list
├── config.json         ← Konfigurasi site & AI
├── CNAME               ← Custom domain GitHub Pages
├── README.md           ← Dokumentasi ini
└── .github/
    └── workflows/
        └── deploy.yml  ← Auto-deploy ke GitHub Pages
```

---

## ⚡ Command List

Ketik langsung di terminal web atau gunakan `.cmd` untuk lihat semua:

| Command | Deskripsi | Kategori |
|---|---|---|
| `.cmd` | Tampilkan semua command | System |
| `.spoof audio` | Spoof audio ID ke akun/group Roblox | Roblox |
| `.spoof id` | Spoof asset ID massal | Roblox |
| `.upload rbxm` | Upload .rbxm → Asset ID | Roblox |
| `.upload rbxl` | Upload .rbxl Place ke Roblox | Roblox |
| `.upload decal` | Upload gambar/decal → Asset ID | Roblox |
| `.upload animasi` | Upload animasi .rbxm | Roblox |
| `.suntik tiktok` | Order followers/like/viewers TikTok | Sosmed |
| `.suntik ig` | Order followers/like/viewers Instagram | Sosmed |
| `.suntik saluran wa` | Order pengikut saluran WhatsApp | Sosmed |
| `.sewa bot wa` | Info sewa bot WA group anti-ban | WA |
| `.harga` | Lihat daftar harga lengkap | Info |
| `.payment` | Info metode pembayaran | Info |
| `.help` | Bantuan & dokumentasi | Info |

---

## 💎 Daftar Harga

### Followers TikTok
| Jumlah | Harga |
|---|---|
| 100 | Rp5.000 |
| 200 | Rp10.000 |
| 300 | Rp12.000 |
| 500 | Rp20.000 |
| 1000 | Rp40.000 |

### Like TikTok
| Jumlah | Harga |
|---|---|
| 100 | Rp1.000 |
| 500 | Rp5.000 |
| 1000 | Rp10.000 |

### Followers Instagram
| Jumlah | Harga |
|---|---|
| 100 | Rp3.000 |
| 200 | Rp5.000 |
| 500 | Rp20.000 |
| 1000 | Rp25.000 |

### Pengikut Saluran WhatsApp
| Jumlah | Harga |
|---|---|
| 20 | Rp100 |
| 100 | Rp400 |
| 500 | Rp3.000 |
| 1000 | Rp5.000 |

### Bot WA Group
| Paket | Harga |
|---|---|
| 1 Bulan | Rp15.000 |

> ⚠️ **NOTE:** Semua suntik butuh PROSES bukan PROTES. Pastikan akun tidak PRIVAT dan yang di-suntik VIDEO bukan FOTO.

---

## 💳 Payment

- **QRIS ALL PAY** — Scan QR di halaman web
- **DANA** — Transfer ke nomor admin

---

## 🛠️ Deploy ke GitHub Pages

### Manual
1. Fork / clone repo ini
2. Push ke branch `main`
3. Masuk **Settings → Pages → Deploy from branch `main` / `root`**
4. Tambah file `CNAME` isi domain lo
5. Set DNS: tambah record `CNAME` → `yourusername.github.io`

### Auto (GitHub Actions)
Sudah ada `.github/workflows/deploy.yml` — push ke `main` langsung deploy otomatis.

---

## 🔧 Roblox Tools — Catatan

Fitur upload & spoof menggunakan **Roblox Open Cloud API**:
- Dapatkan API Key di [creator.roblox.com](https://creator.roblox.com) → **Credentials**
- Upload via browser terkena **CORS restriction** — untuk production gunakan backend proxy (Node.js / Python)
- Owner Type: `User` atau `Group`

---

## 🤖 AI Chat

Powered by **Anthropic Claude API** (`claude-sonnet-4-6`).  
Spesialisasi: Roblox scripting, Lua, layanan AL STUDIO, konsultasi teknis.

---

## 📜 Lisensi

© 2024 **AL STUDIO** — Build · Code · Create  
_Your Idea, Our Creation!_ 👑
