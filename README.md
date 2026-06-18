# Portal Berita Fullpower

Portal Berita Fullpower adalah aplikasi portal berita dan CMS redaksi berbasis Laravel. Aplikasi ini menyediakan halaman berita publik, pencarian, kategori, tag, video, galeri foto, komentar, serta panel admin dengan pembagian hak akses dan alur editorial.

## Fitur Utama

- Halaman berita publik, trending, kategori, tag, dan penulis
- Pencarian artikel menggunakan MySQL FULLTEXT
- Panel admin untuk artikel, kategori, tag, media, video, dan foto
- Alur editorial: draft, submitted, review, revision, published, dan archived
- Role dan permission untuk Superadmin, Editor, Reviewer, dan Wartawan
- Moderasi komentar, iklan, pengaturan situs, SEO, dan sitemap
- Audit log serta riwayat perubahan status artikel
- Progressive Web App (PWA) dan halaman offline
- Sanitasi HTML dan pembatasan akses untuk keamanan aplikasi

## Framework dan Teknologi

- PHP 8.2 atau lebih baru
- Laravel 12
- MySQL
- Laravel Blade
- Laravel Breeze
- Spatie Laravel Permission
- Vite 5
- Tailwind CSS 3
- Alpine.js
- CKEditor 5
- Intervention Image
- PHPUnit 11

## Persyaratan

Pastikan perangkat telah memiliki:

- PHP >= 8.2 beserta ekstensi yang dibutuhkan Laravel
- Composer
- MySQL atau MariaDB
- Node.js dan npm

## Cara Menjalankan Aplikasi

1. Clone repository dan masuk ke direktori proyek:

   ```bash
   git clone https://github.com/RickyImanuel-3030/webframework.git
   cd portal-berita-fullpower
   ```

2. Instal dependency PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

3. Salin konfigurasi environment:

   ```bash
   cp .env.example .env
   ```

   Untuk Windows PowerShell:

   ```powershell
   Copy-Item .env.example .env
   ```

4. Buat database MySQL, lalu sesuaikan konfigurasi berikut di file `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fullpower_news
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Buat application key, jalankan migrasi dan seeder, lalu buat symbolic link storage:

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```

6. Jalankan Vite:

   ```bash
   npm run dev
   ```

7. Pada terminal lain, jalankan server Laravel:

   ```bash
   php artisan serve
   ```

8. Buka `http://127.0.0.1:8000` di browser. Panel admin tersedia melalui `http://127.0.0.1:8000/admin`.

## Akun Demo

Seeder menyediakan akun berikut untuk lingkungan pengembangan:

```text
Email    : superadmin@example.com
Password : SuperAdmin@12345!
```

Jangan gunakan kredensial demo tersebut pada lingkungan produksi.

## Menjalankan Pengujian

```bash
php artisan test
```

## Build untuk Production

```bash
npm run build
php artisan optimize
```

Atur `APP_ENV=production` dan `APP_DEBUG=false`, kemudian jalankan queue worker jika fitur antrean digunakan:

```bash
php artisan queue:work --tries=3
```

## Lisensi

Proyek ini menggunakan lisensi MIT.
