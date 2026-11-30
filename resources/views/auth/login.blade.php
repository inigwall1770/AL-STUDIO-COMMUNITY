@extends('layouts.app')
@section('title','Login — AL STUDIO')
@section('content')
<div class="max-w-md mx-auto px-4 py-12">
  <div class="bg-gray-900 border border-gray-800 rounded-2xl p-7">
    <h1 class="text-2xl font-bold mb-2">Login AL STUDIO</h1><p class="text-gray-400 text-sm mb-6">Masuk ke dashboard kamu.</p>
    @if($errors->any())<div class="text-red-400 text-sm mb-4">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('login') }}" class="space-y-4">@csrf
      <input name="email" type="email" required value="{{ old('email') }}" placeholder="Email" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white">
      <input name="password" type="password" required placeholder="Password" class="w-full bg-gray-800 border border-gray-700 rounded-lg p-3 text-white">
      <label class="flex gap-2 text-sm text-gray-400"><input type="checkbox" name="remember"> Ingat saya</label>
      <button class="w-full bg-purple-600 rounded-lg py-3 font-bold">Login</button>
    </form>
    <p class="text-sm text-gray-400 mt-5">Belum punya akun? <a class="text-purple-400" href="{{ route('register') }}">Daftar</a></p>
  </div>
</div>
@endsection
