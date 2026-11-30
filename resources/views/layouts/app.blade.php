<!DOCTYPE html>
<html lang="id" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','AL STUDIO')</title>
  {{-- Tailwind CDN --}}
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body { background:#0d0d0f; font-family:'Inter',sans-serif; }
    ::-webkit-scrollbar { width:4px; } 
    ::-webkit-scrollbar-thumb { background:#6d28d9; border-radius:2px; }
  </style>
</head>
<body class="text-white min-h-screen">

{{-- NAVBAR --}}
<nav class="border-b border-gray-800 bg-gray-950/80 backdrop-blur sticky top-0 z-50">
  <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
    <a href="{{ route('dashboard') }}" class="font-bold text-purple-400 text-lg tracking-wide">
      ✦ AL STUDIO
    </a>
    <div class="flex items-center gap-4 text-sm">
      @auth
        <a href="{{ route('suntik') }}" class="text-gray-300 hover:text-white transition">💉 Suntik</a>
        <a href="{{ route('sewa') }}"   class="text-gray-300 hover:text-white transition">🤖 Sewa Bot</a>
        <a href="{{ route('device') }}" class="text-gray-300 hover:text-white transition">📱 Device</a>
        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button class="text-gray-500 hover:text-red-400 transition">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}"    class="text-gray-300 hover:text-white">Login</a>
        <a href="{{ route('register') }}" class="bg-purple-600 hover:bg-purple-500 px-4 py-1.5 rounded-lg transition">Daftar</a>
      @endauth
    </div>
  </div>
</nav>

{{-- CONTENT --}}
<main>
  @if(session('success'))
    <div class="max-w-4xl mx-auto px-4 pt-4">
      <div class="bg-green-900/50 border border-green-700 text-green-300 rounded-lg px-4 py-2 text-sm">
        ✅ {{ session('success') }}
      </div>
    </div>
  @endif
  @if(session('error'))
    <div class="max-w-4xl mx-auto px-4 pt-4">
      <div class="bg-red-900/50 border border-red-700 text-red-300 rounded-lg px-4 py-2 text-sm">
        ❌ {{ session('error') }}
      </div>
    </div>
  @endif
  @yield('content')
</main>

<footer class="text-center text-gray-700 text-xs py-6 mt-10">
  © 2026 AL STUDIO — Powered by Syaa Development
</footer>

</body>
</html>
