@extends('layouts.app')
@section('title','Link Perangkat WA — AL STUDIO')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">

  <h1 class="text-2xl font-bold text-white mb-1">📱 Link Perangkat WhatsApp</h1>
  <p class="text-gray-400 text-sm mb-6">Setelah sewa aktif, hubungkan akun WA kamu ke bot.</p>

  {{-- Status --}}
  <div id="deviceStatus" class="bg-gray-900 border border-gray-700 rounded-2xl p-5 mb-5">
    <div class="flex items-center gap-3">
      <div id="statusDot" class="w-3 h-3 rounded-full bg-gray-600"></div>
      <span id="statusLabel" class="text-gray-400 text-sm">Belum terhubung</span>
    </div>
  </div>

  {{-- Metode Pair --}}
  <div class="bg-gray-900 border border-gray-700 rounded-2xl p-6 mb-5">
    <div class="flex gap-3 mb-5">
      <button onclick="showMode('qr')"
        class="pair-tab flex-1 border border-gray-700 rounded-lg py-2 text-sm text-white hover:border-purple-400 transition"
        id="tab-qr">
        🔲 Scan QR
      </button>
      <button onclick="showMode('code')"
        class="pair-tab flex-1 border border-gray-700 rounded-lg py-2 text-sm text-white hover:border-purple-400 transition"
        id="tab-code">
        🔑 Kode Pairing
      </button>
    </div>

    {{-- MODE QR --}}
    <div id="mode-qr">
      <p class="text-gray-400 text-sm mb-4">
        Buka WhatsApp → <strong>Perangkat Tertaut</strong> → <strong>Tautkan Perangkat</strong> → Scan QR di bawah.
      </p>
      <div class="text-center">
        <div id="qrBox" class="inline-block bg-white p-4 rounded-xl">
          <div class="w-48 h-48 flex items-center justify-center text-gray-400 text-sm" id="qrPlaceholder">
            Klik tombol untuk generate QR
          </div>
          <img id="qrImg" class="w-48 h-48 hidden" alt="QR Code">
        </div>
        <div class="mt-3 text-xs text-gray-500" id="qrTimer"></div>
        <button onclick="generateQR()"
          class="mt-4 bg-purple-600 hover:bg-purple-500 text-white px-6 py-2 rounded-lg text-sm transition"
          id="btnQR">
          🔄 Generate QR
        </button>
      </div>
    </div>

    {{-- MODE KODE --}}
    <div id="mode-code" class="hidden">
      <p class="text-gray-400 text-sm mb-4">
        Buka WhatsApp → <strong>Perangkat Tertaut</strong> → <strong>Tautkan dengan nomor telepon</strong> → Masukkan kode di bawah.
      </p>
      <form id="codeForm" class="mb-4">
        @csrf
        <label class="text-gray-400 text-xs uppercase tracking-wider mb-2 block">Nomor WA kamu</label>
        <div class="flex gap-2">
          <input type="text" id="phoneInput" placeholder="628xxxxxxxxxx"
            class="flex-1 bg-gray-800 border border-gray-600 rounded-lg px-4 py-2.5 text-white focus:border-purple-500 outline-none text-sm">
          <button type="button" onclick="requestCode()"
            class="bg-purple-600 hover:bg-purple-500 text-white px-5 py-2 rounded-lg text-sm transition">
            Minta Kode
          </button>
        </div>
      </form>
      <div id="codeDisplay" class="hidden">
        <div class="text-gray-400 text-xs uppercase tracking-wider mb-2">Kode Pairing</div>
        <div class="bg-gray-800 rounded-xl p-4 text-center">
          <div class="text-4xl font-mono font-black tracking-widest text-purple-400" id="pairCode">----</div>
          <div class="text-gray-500 text-xs mt-2" id="codeTimer">Berlaku 60 detik</div>
        </div>
        <p class="text-gray-500 text-xs mt-3 text-center">
          Masukkan kode ini di WhatsApp → Tautkan dengan nomor telepon
        </p>
      </div>
    </div>
  </div>

  {{-- Instruksi langkah --}}
  <div class="bg-blue-900/20 border border-blue-800 rounded-xl p-4 text-sm text-blue-200">
    <div class="font-semibold mb-2">📋 Alur setelah pair berhasil:</div>
    <ol class="list-decimal ml-4 space-y-1 text-gray-300">
      <li>Bot otomatis join ke grup yang sudah didaftarkan</li>
      <li>Ketik <code class="bg-gray-800 px-1 rounded">.menu</code> di grup untuk cek semua fitur</li>
      <li>Bot siap digunakan 24/7</li>
    </ol>
  </div>

</div>

<script>
function showMode(mode) {
  ['qr','code'].forEach(m => {
    document.getElementById('mode-'+m).classList.toggle('hidden', m !== mode);
    document.getElementById('tab-'+m).classList.toggle('border-purple-400', m === mode);
  });
}
showMode('qr');

let qrInterval = null;

async function generateQR() {
  document.getElementById('btnQR').disabled  = true;
  document.getElementById('qrPlaceholder').textContent = 'Generating...';

  try {
    const res  = await fetch('{{ route("device.qr") }}', {
      headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
    });
    const data = await res.json();

    if (data.qr) {
      document.getElementById('qrImg').src = data.qr;
      document.getElementById('qrImg').classList.remove('hidden');
      document.getElementById('qrPlaceholder').classList.add('hidden');

      // Countdown 60 detik
      let secs = 60;
      clearInterval(qrInterval);
      qrInterval = setInterval(() => {
        document.getElementById('qrTimer').textContent = `QR berlaku ${secs--}s`;
        if (secs < 0) {
          clearInterval(qrInterval);
          document.getElementById('qrTimer').textContent = 'QR expired. Generate ulang.';
          document.getElementById('btnQR').disabled = false;
        }
      }, 1000);
    }
  } catch(e) {
    document.getElementById('qrPlaceholder').textContent = 'Gagal generate QR. Coba lagi.';
  }
  document.getElementById('btnQR').disabled = false;
}

async function requestCode() {
  const phone = document.getElementById('phoneInput').value.trim();
  if (!phone) return alert('Masukkan nomor WA kamu!');

  try {
    const res  = await fetch('{{ route("device.pair") }}', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
      },
      body: JSON.stringify({ phone }),
    });
    const data = await res.json();

    if (data.code) {
      document.getElementById('pairCode').textContent = data.code;
      document.getElementById('codeDisplay').classList.remove('hidden');

      let secs = 60;
      const t  = setInterval(() => {
        document.getElementById('codeTimer').textContent = `Berlaku ${secs--} detik`;
        if (secs < 0) {
          clearInterval(t);
          document.getElementById('codeTimer').textContent = 'Kode expired. Minta lagi.';
          document.getElementById('pairCode').textContent = '----';
        }
      }, 1000);
    } else {
      alert(data.message || 'Gagal minta kode.');
    }
  } catch(e) {
    alert('Error: ' + e.message);
  }
}
</script>
@endsection
