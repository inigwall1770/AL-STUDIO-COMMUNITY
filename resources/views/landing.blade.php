<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AL STUDIO — Smart WhatsApp Automation</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { background:#0a0a0c; font-family:'Inter',sans-serif; }
    .gradient-text {
      background: linear-gradient(135deg, #a855f7, #3b82f6);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .card-glow { box-shadow: 0 0 30px rgba(168,85,247,0.1); }
    .feature-card:hover { transform: translateY(-2px); transition: .2s; }
  </style>
</head>
<body class="text-white min-h-screen">

  {{-- NAV --}}
  <nav class="border-b border-gray-900 bg-black/50 backdrop-blur sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-6 h-14 flex items-center justify-between">
      <span class="font-black text-purple-400 text-xl tracking-widest">✦ AL STUDIO</span>
      <div class="flex gap-3 text-sm">
        <a href="{{ route('login') }}"
           class="border border-gray-700 hover:border-purple-500 px-4 py-1.5 rounded-lg transition text-gray-300">
          Login
        </a>
        <a href="{{ route('register') }}"
           class="bg-purple-600 hover:bg-purple-500 px-4 py-1.5 rounded-lg transition font-semibold">
          Daftar Gratis
        </a>
      </div>
    </div>
  </nav>

  {{-- HERO --}}
  <section class="max-w-4xl mx-auto px-6 pt-20 pb-16 text-center">
    <div class="inline-block bg-purple-900/30 border border-purple-700/50 text-purple-300 text-xs px-3 py-1 rounded-full mb-6">
      🚀 Smart WhatsApp Automation — 2026
    </div>
    <h1 class="text-5xl font-black leading-tight mb-4">
      <span class="gradient-text">AL STUDIO</span><br>
      <span class="text-white text-3xl font-bold">Bot & Tools All-in-One</span>
    </h1>
    <p class="text-gray-400 text-lg max-w-2xl mx-auto mb-8">
      Platform manajemen bot WhatsApp, suntik sosmed, Roblox Open Cloud, dan tools premium.
      Sewa bot, kelola perangkat, semua dari satu dashboard.
    </p>
    <div class="flex justify-center gap-4 flex-wrap">
      <a href="{{ route('register') }}"
         class="bg-purple-600 hover:bg-purple-500 text-white font-bold px-8 py-3 rounded-xl transition text-lg">
        Mulai Sekarang →
      </a>
      <a href="#fitur"
         class="border border-gray-700 hover:border-gray-500 text-gray-300 font-semibold px-8 py-3 rounded-xl transition">
        Lihat Fitur
      </a>
    </div>
  </section>

  {{-- STATS --}}
  <section class="max-w-4xl mx-auto px-6 pb-12">
    <div class="grid grid-cols-3 gap-4">
      <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5 text-center card-glow">
        <div class="text-3xl font-black text-purple-400">50+</div>
        <div class="text-gray-500 text-sm mt-1">Fitur Bot</div>
      </div>
      <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5 text-center card-glow">
        <div class="text-3xl font-black text-blue-400">4</div>
        <div class="text-gray-500 text-sm mt-1">Platform Suntik</div>
      </div>
      <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5 text-center card-glow">
        <div class="text-3xl font-black text-green-400">24/7</div>
        <div class="text-gray-500 text-sm mt-1">Uptime Bot</div>
      </div>
    </div>
  </section>

  {{-- FITUR --}}
  <section id="fitur" class="max-w-6xl mx-auto px-6 pb-16">
    <h2 class="text-2xl font-bold text-center text-white mb-8">Apa Yang Bisa Kamu Lakukan?</h2>
    <div class="grid md:grid-cols-3 gap-4">

      <div class="feature-card bg-gray-900 border border-gray-800 rounded-2xl p-6">
        <div class="text-3xl mb-3">🤖</div>
        <h3 class="font-bold text-white mb-2">Sewa Bot WA</h3>
        <p class="text-gray-400 text-sm">Bot WhatsApp modular dengan 50+ fitur. Kelola grup, moderasi, game, downloader, dan Roblox tools.</p>
      </div>

      <div class="feature-card bg-gray-900 border border-gray-800 rounded-2xl p-6">
        <div class="text-3xl mb-3">💉</div>
        <h3 class="font-bold text-white mb-2">Suntik Sosmed</h3>
        <p class="text-gray-400 text-sm">Tambah followers, like, dan views untuk TikTok, Instagram, WhatsApp Channel, dan Roblox. Proses otomatis.</p>
      </div>

      <div class="feature-card bg-gray-900 border border-gray-800 rounded-2xl p-6">
        <div class="text-3xl mb-3">📱</div>
        <h3 class="font-bold text-white mb-2">Link Perangkat WA</h3>
        <p class="text-gray-400 text-sm">Hubungkan akun WhatsApp kamu via QR scan atau kode. Bot langsung aktif di perangkat tertaut.</p>
      </div>

      <div class="feature-card bg-gray-900 border border-gray-800 rounded-2xl p-6">
        <div class="text-3xl mb-3">🎮</div>
        <h3 class="font-bold text-white mb-2">Roblox Open Cloud</h3>
        <p class="text-gray-400 text-sm">Upload asset, audio, animasi, model ke Roblox. Publish ke map, cek status moderasi semua dari WA.</p>
      </div>

      <div class="feature-card bg-gray-900 border border-gray-800 rounded-2xl p-6">
        <div class="text-3xl mb-3">🛡️</div>
        <h3 class="font-bold text-white mb-2">Anti-Bot & Security</h3>
        <p class="text-gray-400 text-sm">Dashboard dilindungi anti-bot, rate limiting, honeypot, dan pemblokiran konten judol otomatis.</p>
      </div>

      <div class="feature-card bg-gray-900 border border-gray-800 rounded-2xl p-6">
        <div class="text-3xl mb-3">⬇️</div>
        <h3 class="font-bold text-white mb-2">Downloader & Tools</h3>
        <p class="text-gray-400 text-sm">TikTok, YouTube, Instagram, Spotify, Terabox downloader. Sticker maker, audio editor Roblox, dan lainnya.</p>
      </div>

    </div>
  </section>

  {{-- HARGA SUNTIK PREVIEW --}}
  <section class="max-w-4xl mx-auto px-6 pb-16">
    <h2 class="text-2xl font-bold text-center text-white mb-2">List Harga Suntik</h2>
    <p class="text-center text-gray-500 text-sm mb-8">Login untuk akses & order</p>
    <div class="grid md:grid-cols-2 gap-4">

      <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
        <div class="text-lg font-bold mb-3">🎵 TikTok Followers</div>
        @foreach([
          [100,5000],[200,10000],[300,12000],[500,20000],[1000,40000]
        ] as [$q,$p])
        <div class="flex justify-between py-1.5 border-b border-gray-800 text-sm">
          <span class="text-gray-300">{{ number_format($q) }} followers</span>
          <span class="text-green-400 font-semibold">Rp{{ number_format($p,0,',','.') }}</span>
        </div>
        @endforeach
      </div>

      <div class="bg-gray-900 border border-gray-800 rounded-2xl p-5">
        <div class="text-lg font-bold mb-3">🎮 Roblox Followers</div>
        @foreach([
          [100,12000],[200,22000],[300,32000],[500,50000],[1000,95000]
        ] as [$q,$p])
        <div class="flex justify-between py-1.5 border-b border-gray-800 text-sm">
          <span class="text-gray-300">{{ number_format($q) }} followers</span>
          <span class="text-green-400 font-semibold">Rp{{ number_format($p,0,',','.') }}</span>
        </div>
        @endforeach
        <div class="mt-2 text-xs text-yellow-500">⚠️ Bukan friend/koneksi</div>
      </div>

    </div>
    <div class="text-center mt-6">
      <a href="{{ route('register') }}"
         class="bg-purple-600 hover:bg-purple-500 text-white font-bold px-8 py-3 rounded-xl transition inline-block">
        Login untuk Order →
      </a>
    </div>
  </section>

  {{-- FOOTER --}}
  <footer class="border-t border-gray-900 text-center text-gray-700 text-xs py-6">
    © 2026 AL STUDIO · Modular WhatsApp Automation · Powered by Syaa Development
  </footer>

</body>
</html>
