<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * AntiBot Middleware
 * - Rate limit per IP
 * - Block UA scanner / headless browser
 * - Block honeypot field (form spam)
 * - Block keyword judol / scam di request body
 */
class AntiBot
{
    // UA fragment bot umum
    private const BOT_UA = [
        'python-requests','curl','wget','scrapy','httpclient',
        'go-http-client','axios','node-fetch','libwww','java/',
        'phantomjs','selenium','headlesschrome','puppeteer',
        'playwright','zgrab','masscan','nikto','sqlmap',
    ];

    // Kata kunci konten terlarang (judol, scam)
    private const BANNED_KEYWORDS = [
        'slot','gacor','maxwin','judi','togel','situs slot',
        'link alternatif','daftar slot','bonus slot','rtp slot',
        'pragmatic','pg soft','demo slot','scatter hitam',
    ];

    public function handle(Request $request, Closure $next)
    {
        $ip = $request->ip();

        // ── 1. Rate limit: 60 req/menit per IP ────────
        $key   = "antibot:rl:{$ip}";
        $hits  = Cache::get($key, 0);
        if ($hits >= 60) {
            Log::warning("[AntiBot] Rate limit hit: {$ip}");
            return response()->json(['error' => 'Too many requests'], 429);
        }
        Cache::put($key, $hits + 1, 60);

        // ── 2. Blokir User-Agent bot ──────────────────
        $ua = strtolower($request->header('User-Agent', ''));
        foreach (self::BOT_UA as $fragment) {
            if (str_contains($ua, $fragment)) {
                Log::warning("[AntiBot] Bot UA blocked: {$ip} | {$ua}");
                abort(403, 'Bot not allowed.');
            }
        }

        // ── 3. Blokir request tanpa UA sama sekali ────
        if (empty($ua)) {
            abort(403, 'No User-Agent.');
        }

        // ── 4. Honeypot field (form invisible) ────────
        // Di form HTML ada field: <input type="text" name="_hp" style="display:none">
        // Bot ngisi, human nggak
        if ($request->input('_hp') !== null && $request->input('_hp') !== '') {
            Log::warning("[AntiBot] Honeypot triggered: {$ip}");
            abort(403, 'Bot detected.');
        }

        // ── 5. Blokir keyword judol di body ───────────
        $body = strtolower($request->getContent() . implode(' ', $request->all()));
        foreach (self::BANNED_KEYWORDS as $kw) {
            if (str_contains($body, $kw)) {
                Log::warning("[AntiBot] Banned keyword '{$kw}' from {$ip}");
                abort(403, 'Konten tidak diizinkan.');
            }
        }

        // ── 6. Blokir referrer dari domain judol ──────
        $ref = strtolower($request->header('Referer', ''));
        $bannedRef = ['slot','judi','togel','casino','bet'];
        foreach ($bannedRef as $br) {
            if (str_contains($ref, $br)) {
                abort(403, 'Referrer tidak diizinkan.');
            }
        }

        return $next($request);
    }
}
