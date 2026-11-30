<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DeviceController extends Controller
{
    private function provider()
    {
        $url = rtrim((string) config('alstudio.device_api_url'), '/');
        abort_if($url === '', 503, 'Layanan koneksi WhatsApp belum dikonfigurasi. Isi DEVICE_API_URL dan DEVICE_API_TOKEN.');
        return Http::acceptJson()->withToken((string) config('alstudio.device_api_token'))->timeout(20)->baseUrl($url);
    }

    public function index() { return view('dashboard.device'); }

    public function getQR()
    {
        $response = $this->provider()->get('/qr');
        return response()->json($response->json(), $response->status());
    }

    public function pair(Request $request)
    {
        $data = $request->validate(['phone' => ['required','regex:/^\+?[0-9]{8,15}$/']]);
        $response = $this->provider()->post('/pair', $data);
        return response()->json($response->json(), $response->status());
    }

    public function unlink()
    {
        $response = $this->provider()->post('/unlink');
        return response()->json($response->json(), $response->status());
    }
}
