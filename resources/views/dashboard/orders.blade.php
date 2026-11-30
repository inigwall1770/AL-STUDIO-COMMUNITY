@extends('layouts.app')
@section('title','Admin Orders — AL STUDIO')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-8"><h1 class="text-2xl font-bold mb-5">Order Suntik</h1><div class="bg-gray-900 border border-gray-800 rounded-xl overflow-x-auto"><table class="w-full text-sm"><thead><tr class="text-left text-gray-400"><th class="p-3">ID</th><th>User</th><th>Platform</th><th>Qty</th><th>Status</th></tr></thead><tbody>@foreach($orders as $order)<tr class="border-t border-gray-800"><td class="p-3">{{ $order->id }}</td><td>{{ $order->user?->email }}</td><td>{{ $order->platform }}</td><td>{{ $order->qty }}</td><td>{{ $order->status }}</td></tr>@endforeach</tbody></table></div><div class="mt-4">{{ $orders->links() }}</div></div>
@endsection
