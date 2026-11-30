<?php

// ============================================
// AL STUDIO — KONFIGURASI HARGA SUNTIK
// ============================================

return [

    'platform' => [

        // ── TIKTOK ─────────────────────────────────
        'tiktok' => [
            'label' => 'TikTok',
            'icon'  => '🎵',
            'types' => [
                'followers' => [
                    'label' => 'Followers TikTok',
                    'unit'  => 'followers',
                    'packages' => [
                        ['qty' => 100,  'price' => 5000],
                        ['qty' => 200,  'price' => 10000],
                        ['qty' => 300,  'price' => 12000],
                        ['qty' => 400,  'price' => 18000],
                        ['qty' => 500,  'price' => 20000],
                        ['qty' => 1000, 'price' => 40000],
                    ],
                ],
                'like' => [
                    'label' => 'Like TikTok',
                    'unit'  => 'likes',
                    'packages' => [
                        ['qty' => 100,  'price' => 1000],
                        ['qty' => 200,  'price' => 2000],
                        ['qty' => 300,  'price' => 3000],
                        ['qty' => 400,  'price' => 4000],
                        ['qty' => 500,  'price' => 5000],
                        ['qty' => 1000, 'price' => 10000],
                    ],
                ],
                'viewers' => [
                    'label' => 'Views TikTok',
                    'unit'  => 'views',
                    'packages' => [
                        ['qty' => 1000,  'price' => 1000],
                        ['qty' => 2000,  'price' => 2000],
                        ['qty' => 3000,  'price' => 3000],
                        ['qty' => 4000,  'price' => 4000],
                        ['qty' => 5000,  'price' => 5000],
                        ['qty' => 10000, 'price' => 9000],
                        ['qty' => 20000, 'price' => 15000],
                    ],
                ],
            ],
        ],

        // ── INSTAGRAM ───────────────────────────────
        'instagram' => [
            'label' => 'Instagram',
            'icon'  => '📸',
            'types' => [
                'followers' => [
                    'label' => 'Followers Instagram',
                    'unit'  => 'followers',
                    'packages' => [
                        ['qty' => 100,  'price' => 3000],
                        ['qty' => 200,  'price' => 5000],
                        ['qty' => 300,  'price' => 12000],
                        ['qty' => 400,  'price' => 16000],
                        ['qty' => 500,  'price' => 20000],
                        ['qty' => 1000, 'price' => 25000],
                    ],
                ],
                'like' => [
                    'label' => 'Like Instagram',
                    'unit'  => 'likes',
                    'packages' => [
                        ['qty' => 100,  'price' => 1000],
                        ['qty' => 200,  'price' => 2000],
                        ['qty' => 300,  'price' => 3000],
                        ['qty' => 400,  'price' => 4000],
                        ['qty' => 500,  'price' => 5000],
                        ['qty' => 1000, 'price' => 10000],
                    ],
                ],
                'viewers' => [
                    'label' => 'Views Instagram',
                    'unit'  => 'views',
                    'packages' => [
                        ['qty' => 1000,  'price' => 1000],
                        ['qty' => 2000,  'price' => 2000],
                        ['qty' => 3000,  'price' => 2000],
                        ['qty' => 4000,  'price' => 4000],
                        ['qty' => 5000,  'price' => 5000],
                        ['qty' => 10000, 'price' => 9000],
                        ['qty' => 20000, 'price' => 15000],
                    ],
                ],
            ],
        ],

        // ── WHATSAPP CHANNEL ────────────────────────
        'whatsapp' => [
            'label' => 'WhatsApp Channel',
            'icon'  => '💬',
            'types' => [
                'pengikut' => [
                    'label' => 'Pengikut Saluran WA',
                    'unit'  => 'pengikut',
                    'packages' => [
                        ['qty' => 20,   'price' => 100],
                        ['qty' => 30,   'price' => 150],
                        ['qty' => 40,   'price' => 200],
                        ['qty' => 50,   'price' => 250],
                        ['qty' => 100,  'price' => 400],
                        ['qty' => 200,  'price' => 500],
                        ['qty' => 300,  'price' => 750],
                        ['qty' => 400,  'price' => 2000],
                        ['qty' => 500,  'price' => 3000],
                        ['qty' => 1000, 'price' => 5000],
                    ],
                ],
            ],
        ],

        // ── ROBLOX ──────────────────────────────────
        'roblox' => [
            'label' => 'Roblox',
            'icon'  => '🎮',
            'types' => [
                'followers' => [
                    'label' => 'Followers Roblox',
                    'unit'  => 'followers',
                    'note'  => 'Followers akun Roblox (bukan friend/koneksi)',
                    'packages' => [
                        ['qty' => 100,  'price' => 12000],
                        ['qty' => 200,  'price' => 22000],
                        ['qty' => 300,  'price' => 32000],
                        ['qty' => 400,  'price' => 42000],
                        ['qty' => 500,  'price' => 50000],
                        ['qty' => 1000, 'price' => 95000],
                    ],
                ],
            ],
        ],

    ],

    // ── PAYMENT ────────────────────────────────────
    'payment' => [
        'qris' => 'ID1026474760125A01',
        'dana' => '081213340817',
    ],

    // ── ESTIMASI WAKTU (menit per 100 unit) ────────
    'eta_per_100' => [
        'tiktok.followers'    => 15,
        'tiktok.like'         => 5,
        'tiktok.viewers'      => 3,
        'instagram.followers' => 20,
        'instagram.like'      => 5,
        'instagram.viewers'   => 3,
        'whatsapp.pengikut'   => 30,
        'roblox.followers'    => 45,  // lebih lama karena API Roblox lebih ketat
    ],
];
