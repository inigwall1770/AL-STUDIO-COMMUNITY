<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SuntikOrder;

class SuntikController extends Controller
{
    private array $cfg;

    public function __construct()
    {
        $this->cfg = config('suntik');
    }

    // ── Halaman pilih suntik ───────────────────────
    public function index()
    {
        return view('suntik.index', [
            'platforms' => $this->cfg['platform'],
            'payment'   => $this->cfg['payment'],
        ]);
    }

    // ── Submit order suntik ────────────────────────
    public function order(Request $request)
    {
        $request->validate([
            'platform' => 'required|string',
            'type'     => 'required|string',
            'qty'      => 'required|integer|min:1',
            'target'   => 'required|string|max:255',  // username / link
        ]);

        $platform = $request->platform;
        $type     = $request->type;
        $qty      = (int) $request->qty;

        // Validasi platform & type ada di config
        $platCfg = $this->cfg['platform'][$platform] ?? null;
        $typeCfg = $platCfg['types'][$type] ?? null;
        if (! $platCfg || ! $typeCfg) {
            return back()->withErrors(['platform' => 'Platform/tipe tidak valid.']);
        }

        // Cari package yang match qty
        $pkg = collect($typeCfg['packages'])->firstWhere('qty', $qty);
        if (! $pkg) {
            return back()->withErrors(['qty' => 'Jumlah tidak tersedia dalam paket.']);
        }

        $etaKey  = "{$platform}.{$type}";
        $etaMins = $this->cfg['eta_per_100'][$etaKey] ?? 10;
        $etaTotal = (int) ceil(($qty / 100) * $etaMins);

        // Simpan order ke DB
        $owner = Auth::user()->isOwner();
        $order = SuntikOrder::create([
            'user_id'    => Auth::id(),
            'platform'   => $platform,
            'type'       => $type,
            'qty'        => $qty,
            'price'      => $owner ? 0 : $pkg['price'],
            'target'     => $request->target,
            'status'     => $owner ? 'paid' : 'pending_payment',
            'eta_minutes'=> $etaTotal,
        ]);

        return view('suntik.confirm', [
            'order'   => $order,
            'payment' => $this->cfg['payment'],
            'platLabel' => $platCfg['label'],
            'typeLabel' => $typeCfg['label'],
            'etaMins'   => $etaTotal,
        ]);
    }

    // ── Cek status order ──────────────────────────
    public function status($id)
    {
        $order = SuntikOrder::where('id', $id)
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

        // Simulasi progress berdasarkan waktu sejak dibuat
        $elapsedMins = now()->diffInMinutes($order->created_at);
        $progress    = 0;

        if ($order->status === 'processing') {
            $progress = min(99, (int)(($elapsedMins / max(1, $order->eta_minutes)) * 100));
        } elseif ($order->status === 'done') {
            $progress = 100;
        }

        return response()->json([
            'status'   => $order->status,
            'progress' => $progress,
            'qty'      => $order->qty,
            'platform' => $order->platform,
            'type'     => $order->type,
            'target'   => $order->target,
            'eta'      => $order->eta_minutes,
        ]);
    }
}
