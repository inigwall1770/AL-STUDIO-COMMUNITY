@extends('layouts.app')
@section('title','Sewa Bot — AL STUDIO')
@section('content')
<div class="max-w-3xl mx-auto px-4 py-8"><h1 class="text-2xl font-bold mb-2">🤖 Sewa Bot</h1><p class="text-gray-400 text-sm mb-6">Buat permintaan sewa bot. Paket dan aktivasi perlu dikonfirmasi admin.</p>
@if($errors->any())<div class="text-red-400 text-sm mb-4">{{ $errors->first() }}</div>@endif
<div class="bg-gray-900 border border-gray-800 rounded-2xl p-6 mb-7"><form method="POST" action="{{ route('sewa.order') }}" class="space-y-4">@csrf
<div><label class="block text-sm text-gray-300 mb-2">Paket</label><input name="package" required maxlength="80" placeholder="Nama paket sewa" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white"></div>
<div><label class="block text-sm text-gray-300 mb-2">Durasi</label><select name="duration" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white"><option value="7">7 hari</option><option value="30">30 hari</option></select></div>
<div><label class="block text-sm text-gray-300 mb-2">Catatan (opsional)</label><textarea name="note" maxlength="500" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white"></textarea></div>
<button class="bg-purple-600 rounded-lg px-5 py-3 font-bold">Buat Permintaan</button></form></div>
<h2 class="font-bold mb-3">Riwayat Permintaan</h2><div class="bg-gray-900 border border-gray-800 rounded-xl divide-y divide-gray-800">
@if($orders->isEmpty())<p class="p-5 text-gray-400 text-sm">Belum ada permintaan sewa.</p>@else @foreach($orders as $order)<div class="p-4 flex flex-wrap justify-between gap-2 text-sm"><span>#{{ $order->id }} · {{ $order->package }} · {{ $order->duration_days }} hari</span><span class="text-purple-300">{{ $order->status }}</span></div>@endforeach @endif
</div></div>
@endsection
