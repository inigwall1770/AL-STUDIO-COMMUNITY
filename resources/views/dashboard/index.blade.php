@extends('layouts.app')
@section('title','Dashboard — AL STUDIO')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8"><h1 class="text-2xl font-bold mb-2">Halo, {{ auth()->user()->name }} 👋</h1><p class="text-gray-400 mb-7">Selamat datang di dashboard AL STUDIO.</p>
<div class="grid sm:grid-cols-3 gap-4 mb-8">
<a href="{{ route('sewa') }}" class="bg-gray-900 border border-gray-800 rounded-2xl p-5"><div class="text-3xl mb-2">🤖</div><b>Sewa Bot</b><p class="text-sm text-gray-400 mt-1">Lihat dan buat permintaan sewa.</p></a>
<a href="{{ route('device') }}" class="bg-gray-900 border border-gray-800 rounded-2xl p-5"><div class="text-3xl mb-2">📱</div><b>Link Perangkat</b><p class="text-sm text-gray-400 mt-1">Kelola koneksi WhatsApp.</p></a>
<a href="{{ route('suntik') }}" class="bg-gray-900 border border-gray-800 rounded-2xl p-5"><div class="text-3xl mb-2">💉</div><b>Suntik Sosmed</b><p class="text-sm text-gray-400 mt-1">Pilih paket dan buat order.</p></a>
</div>
<h2 class="font-bold text-lg mb-3">Order Suntik Terbaru</h2><div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
@if($orders->isEmpty())<p class="p-5 text-gray-400 text-sm">Belum ada order.</p>@else
@foreach($orders as $order)<div class="p-4 border-b border-gray-800 flex justify-between gap-3 text-sm"><span>{{ strtoupper($order->platform) }} · {{ number_format($order->qty) }} · {{ $order->target }}</span><span class="text-purple-300">{{ $order->status_label }}</span></div>@endforeach
@endif</div></div>
@endsection
