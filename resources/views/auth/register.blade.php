@extends('layouts.app')
@section('title','Daftar — AL STUDIO')
@section('content')
<div class="max-w-md mx-auto px-4 py-12"><div class="bg-gray-900 border border-gray-800 rounded-2xl p-7">
<h1 class="text-2xl font-bold mb-2">Buat Akun</h1><p class="text-gray-400 text-sm mb-6">Daftar untuk menggunakan layanan AL STUDIO.</p>
@if($errors->any())<div class="text-red-400 text-sm mb-4">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('register') }}" class="space-y-4">@csrf
<input name="name" required maxlength="100" value="{{ old('name') }}" placeholder="Nama" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white">
<input name="email" type="email" required value="{{ old('email') }}" placeholder="Email" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white">
<input name="password" type="password" required minlength="8" placeholder="Password (min. 8 karakter)" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white">
<input name="password_confirmation" type="password" required placeholder="Ulangi password" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white">
<button class="w-full bg-purple-600 rounded-lg py-3 font-bold">Daftar</button></form>
<p class="text-sm text-gray-400 mt-5">Sudah punya akun? <a class="text-purple-400" href="{{ route('login') }}">Login</a></p>
</div></div>
@endsection
