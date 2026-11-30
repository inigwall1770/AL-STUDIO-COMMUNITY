# AL STUDIO — Laravel 11

Project ini mempertahankan file fitur, konfigurasi harga, route, dan tampilan asli dari ZIP sumber. File Laravel dasar dan file pendukung yang hilang ditambahkan agar struktur menjadi proyek Laravel yang dapat dipasang.

## Persyaratan
- PHP 8.2 atau lebih baru
- Composer 2
- Ekstensi PHP umum Laravel: ctype, curl, dom, fileinfo, filter, hash, mbstring, openssl, pcre, PDO, session, tokenizer, xml

## Instalasi lokal
```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```
Buka http://127.0.0.1:8000

## Konfigurasi admin dan WhatsApp
Isi `.env`:
```env
ADMIN_EMAIL=email-admin-kamu@example.com
DEVICE_API_URL=https://alamat-api-whatsapp-kamu
DEVICE_API_TOKEN=token-dari-provider
```
Admin ditentukan berdasarkan email yang cocok persis dengan `ADMIN_EMAIL`. API WhatsApp eksternal harus menyediakan endpoint `GET /qr`, `POST /pair`, dan `POST /unlink` dengan respons JSON yang sesuai dengan tampilan asli. Tanpa provider tersebut, fitur QR/pair tidak dapat bekerja; aplikasi akan mengembalikan HTTP 503 dan tidak membuat QR/kode palsu.

## Database
Default memakai SQLite. File `database/database.sqlite` sudah disertakan. Untuk MySQL, ubah `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

## Catatan penting integrasi
- Fitur suntik mempertahankan paket/harga pada `config/suntik.php`. Pembuatan order dan status tersimpan di database. Tidak ada API penyedia suntik atau callback pembayaran di ZIP sumber, sehingga pemrosesan otomatis dan verifikasi pembayaran belum terhubung.
- QRIS/DANA pada sumber merupakan instruksi pembayaran manual. Verifikasi harus dilakukan admin di luar aplikasi sampai gateway pembayaran resmi dikonfigurasi.
- Modul sewa memiliki route permintaan dan aktivasi administratif. Harga paket, layanan provisioning bot, dan server bot tidak tersedia dalam ZIP sumber; aktivasi status di database tidak otomatis menyediakan bot.
- `AntiBot` asli dipertahankan dan didaftarkan sebagai middleware `verified.bot`. Periksa aturan pemblokirannya sebelum produksi karena dapat menolak request tertentu.
- Tampilan, file controller suntik, model, migration suntik, konfigurasi harga, dan route asal tidak diubah.

## Deploy
Jangan commit `.env`, `vendor/`, kredensial, atau token. Set document root hosting ke folder `public/`. Jalankan `php artisan migrate --force` saat deploy dan pastikan `storage/` serta `bootstrap/cache/` writable.


## Membuat akun Owner AL STUDIO

1. Salin `.env.example` menjadi `.env` (jangan commit `.env` ke GitHub).
2. Isi `AL_OWNER_EMAIL=alstudio@owner.id` dan `AL_OWNER_PASSWORD` dengan password kuat yang diberikan secara privat.
3. Jalankan `php artisan key:generate`, `php artisan migrate --seed`.
4. Login dengan email Owner dan password dari konfigurasi privat tersebut.

Role `owner` ditetapkan oleh seeder backend; form registrasi publik tidak dapat memilih role. Owner mendapat bypass pembayaran internal untuk order sewa dan order suntik. Status `paid`/`active` hanya melewati tagihan internal; pemrosesan eksternal tetap membutuhkan API provider yang sah dan saldo/kuota provider. Jangan pernah mengunggah `.env` ke GitHub.
