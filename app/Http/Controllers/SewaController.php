<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SewaController extends Controller
{
    public function index()
    {
        $orders = DB::table('sewa_orders')->where('user_id', Auth::id())->latest()->get();
        return view('sewa.index', compact('orders'));
    }

    public function order(Request $request)
    {
        $data = $request->validate([
            'package' => ['required','string','max:80'],
            'duration' => ['required','integer','in:7,30'],
            'note' => ['nullable','string','max:500'],
        ]);
        $owner = Auth::user()->isOwner();
        $id = DB::table('sewa_orders')->insertGetId([
            'user_id' => Auth::id(), 'package' => $data['package'], 'duration_days' => $data['duration'],
            'note' => $data['note'] ?? null, 'status' => $owner ? 'active' : 'pending_payment',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return redirect()->route('sewa')->with('success', $owner
            ? 'Order Owner #'.$id.' dibuat gratis dan melewati pembayaran internal.'
            : 'Permintaan sewa #'.$id.' berhasil dibuat. Silakan hubungi admin untuk konfirmasi pembayaran.');
    }

    public function confirm(Request $request)
    {
        $data = $request->validate(['order_id' => ['required','integer','exists:sewa_orders,id']]);
        $updated = DB::table('sewa_orders')->where('id', $data['order_id'])->where('user_id', Auth::id())->update(['status'=>'payment_reported','updated_at'=>now()]);
        abort_unless($updated, 404);
        return back()->with('success', 'Konfirmasi pembayaran dicatat dan menunggu pemeriksaan admin.');
    }

    public function aktivasi(Request $request)
    {
        $data = $request->validate(['order_id'=>['required','integer','exists:sewa_orders,id']]);
        DB::table('sewa_orders')->where('id', $data['order_id'])->update(['status'=>'active','activated_at'=>now(),'updated_at'=>now()]);
        return back()->with('success', 'Status order sewa diaktifkan. Integrasi provisioning bot tetap perlu dikonfigurasi.');
    }
}
