@extends('layouts.app')
@section('title','Suntik Sosmed — AL STUDIO')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

  <h1 class="text-2xl font-bold text-white mb-1">💉 Suntik Sosmed</h1>
  <p class="text-gray-400 text-sm mb-6">Pilih platform, tipe, dan paket. Bayar → proses otomatis.</p>

  {{-- STEP 1: Pilih platform --}}
  <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6" id="platformGrid">
    @foreach($platforms as $key => $plat)
    <button onclick="selectPlatform('{{ $key }}')"
      class="platform-btn border border-gray-700 rounded-xl p-4 text-center hover:border-purple-500 transition"
      data-key="{{ $key }}">
      <div class="text-3xl mb-1">{{ $plat['icon'] }}</div>
      <div class="text-white text-sm font-semibold">{{ $plat['label'] }}</div>
    </button>
    @endforeach
  </div>

  {{-- STEP 2: Form order --}}
  <div id="orderForm" class="hidden bg-gray-900 border border-gray-700 rounded-2xl p-6">
    <form method="POST" action="{{ route('suntik.order') }}" id="suntikForm">
      @csrf
      <input type="hidden" name="platform" id="inputPlatform">

      {{-- Pilih tipe --}}
      <div class="mb-4">
        <label class="text-gray-400 text-xs uppercase tracking-wider mb-2 block">Pilih Tipe</label>
        <div id="typeGrid" class="grid grid-cols-2 md:grid-cols-3 gap-2"></div>
        <input type="hidden" name="type" id="inputType">
      </div>

      {{-- Pilih paket --}}
      <div class="mb-4" id="packageSection" style="display:none">
        <label class="text-gray-400 text-xs uppercase tracking-wider mb-2 block">Pilih Paket</label>
        <div id="packageGrid" class="grid grid-cols-2 md:grid-cols-3 gap-2"></div>
        <input type="hidden" name="qty" id="inputQty">
      </div>

      {{-- Note Roblox --}}
      <div id="robloxNote" class="hidden mb-4 bg-yellow-900/40 border border-yellow-600 rounded-lg p-3 text-yellow-300 text-sm">
        ⚠️ Followers Roblox = follower akun (bukan friend/koneksi). Masukkan username Roblox kamu.
      </div>

      {{-- Target --}}
      <div class="mb-5" id="targetSection" style="display:none">
        <label class="text-gray-400 text-xs uppercase tracking-wider mb-2 block">
          Username / Link Target
        </label>
        <input type="text" name="target" id="inputTarget"
          placeholder="cth: @username atau link profil"
          class="w-full bg-gray-800 border border-gray-600 rounded-lg px-4 py-2.5 text-white focus:border-purple-500 outline-none">
        @error('target') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
      </div>

      {{-- Summary harga --}}
      <div id="summary" class="hidden mb-5 bg-gray-800 rounded-xl p-4 flex justify-between items-center">
        <div>
          <div class="text-gray-400 text-xs">Total Bayar</div>
          <div class="text-2xl font-bold text-green-400" id="summaryPrice">Rp0</div>
        </div>
        <div class="text-right">
          <div class="text-gray-400 text-xs">Estimasi Selesai</div>
          <div class="text-white font-semibold" id="summaryEta">-</div>
        </div>
      </div>

      <button type="submit" id="btnOrder"
        class="hidden w-full bg-purple-600 hover:bg-purple-500 text-white font-bold py-3 rounded-xl transition">
        💳 Lanjut Bayar
      </button>
    </form>
  </div>

</div>

{{-- Data dari PHP ke JS --}}
<script>
const PLATFORMS = @json($platforms);
const ETA_PER_100 = @json(config('suntik.eta_per_100'));

let selectedPlatform = null;
let selectedType     = null;
let selectedPkg      = null;

function selectPlatform(key) {
  selectedPlatform = key;
  selectedType     = null;
  selectedPkg      = null;
  document.getElementById('inputPlatform').value = key;

  // Highlight tombol
  document.querySelectorAll('.platform-btn').forEach(b => {
    b.classList.toggle('border-purple-500', b.dataset.key === key);
    b.classList.toggle('bg-purple-900/30', b.dataset.key === key);
  });

  // Render tipe
  const types = PLATFORMS[key].types;
  const grid  = document.getElementById('typeGrid');
  grid.innerHTML = '';
  for (const [tkey, tval] of Object.entries(types)) {
    grid.innerHTML += `
      <button type="button" onclick="selectType('${tkey}')"
        class="type-btn border border-gray-700 rounded-lg px-3 py-2 text-white text-sm hover:border-purple-400 transition"
        data-tkey="${tkey}">
        ${tval.label}
      </button>`;
  }

  document.getElementById('packageSection').style.display = 'none';
  document.getElementById('targetSection').style.display  = 'none';
  document.getElementById('summary').classList.add('hidden');
  document.getElementById('btnOrder').classList.add('hidden');
  document.getElementById('orderForm').classList.remove('hidden');

  // Roblox note
  document.getElementById('robloxNote').classList.toggle('hidden', key !== 'roblox');
}

function selectType(tkey) {
  selectedType = tkey;
  selectedPkg  = null;
  document.getElementById('inputType').value = tkey;

  document.querySelectorAll('.type-btn').forEach(b => {
    b.classList.toggle('border-purple-400', b.dataset.tkey === tkey);
  });

  const pkgs = PLATFORMS[selectedPlatform].types[tkey].packages;
  const grid = document.getElementById('packageGrid');
  grid.innerHTML = '';
  pkgs.forEach(pkg => {
    const fmtQty   = pkg.qty >= 1000 ? (pkg.qty/1000)+'K' : pkg.qty;
    const fmtPrice = 'Rp' + pkg.price.toLocaleString('id-ID');
    grid.innerHTML += `
      <button type="button" onclick="selectPkg(${pkg.qty}, ${pkg.price})"
        class="pkg-btn border border-gray-700 rounded-lg p-3 text-center hover:border-green-400 transition"
        data-qty="${pkg.qty}">
        <div class="text-white font-bold">${fmtQty}</div>
        <div class="text-green-400 text-sm">${fmtPrice}</div>
      </button>`;
  });

  document.getElementById('packageSection').style.display = 'block';
  document.getElementById('targetSection').style.display  = 'none';
  document.getElementById('summary').classList.add('hidden');
  document.getElementById('btnOrder').classList.add('hidden');
}

function selectPkg(qty, price) {
  selectedPkg = { qty, price };
  document.getElementById('inputQty').value = qty;

  document.querySelectorAll('.pkg-btn').forEach(b => {
    b.classList.toggle('border-green-400', parseInt(b.dataset.qty) === qty);
    b.classList.toggle('bg-green-900/20', parseInt(b.dataset.qty) === qty);
  });

  // Hitung ETA
  const etaKey = `${selectedPlatform}.${selectedType}`;
  const etaPer100 = ETA_PER_100[etaKey] || 10;
  const etaTotal  = Math.ceil((qty / 100) * etaPer100);
  const etaText   = etaTotal < 60
    ? `~${etaTotal} menit`
    : `~${Math.ceil(etaTotal/60)} jam`;

  document.getElementById('summaryPrice').textContent = 'Rp' + price.toLocaleString('id-ID');
  document.getElementById('summaryEta').textContent   = etaText;
  document.getElementById('summary').classList.remove('hidden');
  document.getElementById('targetSection').style.display = 'block';
  document.getElementById('btnOrder').classList.remove('hidden');
}
</script>
@endsection
