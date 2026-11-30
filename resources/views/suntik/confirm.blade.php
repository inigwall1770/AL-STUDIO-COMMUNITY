@extends('layouts.app')
@section('title','Konfirmasi Pembayaran — AL STUDIO')

@section('content')
<div class="max-w-lg mx-auto px-4 py-8">

  <h1 class="text-2xl font-bold text-white mb-6">💳 Konfirmasi Pembayaran</h1>

  {{-- Detail Order --}}
  <div class="bg-gray-900 border border-gray-700 rounded-2xl p-5 mb-5">
    <div class="text-gray-400 text-xs uppercase tracking-wider mb-3">Detail Order</div>
    <table class="w-full text-sm">
      <tr class="border-b border-gray-800">
        <td class="py-2 text-gray-400">Order ID</td>
        <td class="py-2 text-white font-mono">#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
      </tr>
      <tr class="border-b border-gray-800">
        <td class="py-2 text-gray-400">Platform</td>
        <td class="py-2 text-white">{{ $platLabel }}</td>
      </tr>
      <tr class="border-b border-gray-800">
        <td class="py-2 text-gray-400">Tipe</td>
        <td class="py-2 text-white">{{ $typeLabel }}</td>
      </tr>
      <tr class="border-b border-gray-800">
        <td class="py-2 text-gray-400">Jumlah</td>
        <td class="py-2 text-white font-semibold">{{ number_format($order->qty) }}</td>
      </tr>
      <tr class="border-b border-gray-800">
        <td class="py-2 text-gray-400">Target</td>
        <td class="py-2 text-white break-all">{{ $order->target }}</td>
      </tr>
      <tr class="border-b border-gray-800">
        <td class="py-2 text-gray-400">Estimasi</td>
        <td class="py-2 text-yellow-400">
          ~{{ $etaMins < 60 ? $etaMins.' menit' : ceil($etaMins/60).' jam' }}
        </td>
      </tr>
      <tr>
        <td class="py-2 text-gray-400">Total</td>
        <td class="py-2 text-green-400 text-xl font-bold">
          Rp{{ number_format($order->price, 0, ',', '.') }}
        </td>
      </tr>
    </table>
  </div>

  {{-- Metode Bayar --}}
  <div class="bg-gray-900 border border-gray-700 rounded-2xl p-5 mb-5">
    <div class="text-gray-400 text-xs uppercase tracking-wider mb-3">Metode Pembayaran</div>

    <div class="flex gap-3 mb-4">
      <button onclick="showPay('qris')"
        class="pay-tab flex-1 border border-gray-700 rounded-lg py-2 text-white text-sm hover:border-purple-400 transition"
        id="tab-qris">
        🔲 QRIS All Pay
      </button>
      <button onclick="showPay('dana')"
        class="pay-tab flex-1 border border-gray-700 rounded-lg py-2 text-white text-sm hover:border-purple-400 transition"
        id="tab-dana">
        💜 DANA
      </button>
    </div>

    {{-- QRIS --}}
    <div id="pay-qris" class="hidden text-center">
      <p class="text-gray-400 text-sm mb-3">Scan QRIS di bawah dengan aplikasi apapun</p>
      {{-- Render QRIS dari NMID --}}
      <div class="bg-white rounded-xl p-4 inline-block mb-3">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode('00020101021226560014ID.CO.QRIS.WWW0215'.$payment['qris'].'0303UME51440014ID.CO.QRIS.WWW0215'.$payment['qris'].'0303UME5204481253033605802ID5908ALSTUDIO6013JAKARTA SELATAN61051234062070703A016304') }}"
          alt="QRIS" class="w-48 h-48 mx-auto">
      </div>
      <p class="text-gray-500 text-xs">NMID: {{ $payment['qris'] }}</p>
    </div>

    {{-- DANA --}}
    <div id="pay-dana" class="hidden text-center">
      <p class="text-gray-400 text-sm mb-3">Transfer ke DANA berikut:</p>
      <div class="bg-gray-800 rounded-xl p-4 mb-3">
        <div class="text-blue-400 text-2xl font-bold mb-1">{{ $payment['dana'] }}</div>
        <div class="text-gray-400 text-sm">a/n AL STUDIO</div>
      </div>
      <button onclick="navigator.clipboard.writeText('{{ $payment['dana'] }}')"
        class="text-xs text-purple-400 hover:text-purple-300">
        📋 Salin Nomor
      </button>
    </div>
  </div>

  {{-- Instruksi --}}
  <div class="bg-blue-900/30 border border-blue-700 rounded-xl p-4 mb-5 text-sm text-blue-200">
    <div class="font-semibold mb-2">📋 Langkah setelah bayar:</div>
    <ol class="list-decimal ml-4 space-y-1 text-gray-300">
      <li>Bayar sesuai nominal di atas</li>
      <li>Kirim bukti transfer ke owner WA</li>
      <li>Order akan diproses dalam estimasi waktu</li>
      <li>Pantau status di <a href="{{ route('suntik.status', $order->id) }}" class="text-purple-400 underline">halaman status</a></li>
    </ol>
  </div>

  {{-- Status tracker (polling) --}}
  <div id="tracker" class="bg-gray-900 border border-gray-700 rounded-2xl p-5">
    <div class="text-gray-400 text-xs uppercase tracking-wider mb-3">Status Order</div>
    <div class="flex items-center gap-3 mb-2">
      <div id="statusDot" class="w-3 h-3 rounded-full bg-yellow-400 animate-pulse"></div>
      <span id="statusText" class="text-white text-sm">Menunggu pembayaran...</span>
    </div>
    <div class="bg-gray-800 rounded-full h-2 overflow-hidden">
      <div id="progressBar" class="h-2 bg-purple-500 transition-all duration-500" style="width:0%"></div>
    </div>
    <div class="text-right text-xs text-gray-500 mt-1" id="progressPct">0%</div>
  </div>

  <a href="{{ route('suntik') }}" class="block mt-4 text-center text-gray-500 text-sm hover:text-gray-300">
    ← Kembali ke Suntik
  </a>
</div>

<script>
const ORDER_ID = {{ $order->id }};

function showPay(method) {
  ['qris','dana'].forEach(m => {
    document.getElementById('pay-'+m).classList.add('hidden');
    document.getElementById('tab-'+m).classList.remove('border-purple-400');
  });
  document.getElementById('pay-'+method).classList.remove('hidden');
  document.getElementById('tab-'+method).classList.add('border-purple-400');
}
showPay('qris');

// Polling status setiap 10 detik
const statusMap = {
  pending_payment: { text: 'Menunggu pembayaran...', color: 'bg-yellow-400' },
  processing:      { text: 'Sedang diproses...', color: 'bg-blue-400' },
  done:            { text: '✅ Selesai!', color: 'bg-green-400' },
  failed:          { text: '❌ Gagal', color: 'bg-red-400' },
};

async function pollStatus() {
  try {
    const res  = await fetch(`/suntik/status/${ORDER_ID}`);
    const data = await res.json();
    const info = statusMap[data.status] || statusMap.pending_payment;

    document.getElementById('statusDot').className  = `w-3 h-3 rounded-full ${info.color}`;
    document.getElementById('statusText').textContent = info.text;
    document.getElementById('progressBar').style.width = data.progress + '%';
    document.getElementById('progressPct').textContent  = data.progress + '%';

    if (data.status === 'done' || data.status === 'failed') return; // stop polling
  } catch(e) {}
  setTimeout(pollStatus, 10000);
}
pollStatus();
</script>
@endsection
