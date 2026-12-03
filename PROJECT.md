# PROJECT.md

Website portofolio pribadi **Maesaraga Kelana** — Fullstack Web Developer.
Halaman tunggal berisi profil, pengalaman kerja, pendidikan, dan kontak.

## Stack

| Bagian | Teknologi |
| --- | --- |
| Framework | Laravel 13.x |
| Bahasa | PHP 8.4 |
| Komponen dinamis | Livewire 4.x |
| Hak akses | spatie/laravel-permission 8.x |
| CSS | Tailwind CSS 4 + daisyUI 5 |
| Build tool | Vite 8 |
| Database | SQLite (default) |

## Fitur

- Hero dengan foto profil, ringkasan, fakta jumlah sistem, dan unduh CV.
- Section Layanan, Karya (4 sistem berjalan), Pengalaman Kerja, Pendidikan, dan Kontak.
- Tombol kontak: email (`maesaraga02@gmail.com`), WhatsApp, unduh CV PDF.
- Tema gelap/terang berbasis daisyUI `theme-controller`; pilihan disimpan di `localStorage`.
- Transisi tema memakai View Transitions API: lingkaran tema baru membuka dari tombol tema.
- Animasi scroll ringan (`IntersectionObserver`) pada judul, daftar, kartu, dan kontak.
- Favicon adaptif: `favicon.png` untuk browser terang, `favicon-dark.png` untuk browser gelap.
- Responsif: hero dua kolom dan link navbar mulai 768px, dropdown di bawahnya, nama brand disembunyikan di bawah 360px, target sentuh 44px, tanpa overflow 320–1920px.
- Diaudit pada 320, 360, 390, 414, 640, 768, 820, 1024, 1280, dan 1920px tanpa overflow atau overlap navbar.

## Struktur Penting

```
app/Models/User.php                         Model user + trait HasRoles
config/permission.php                       Konfigurasi Spatie Permission
database/migrations/                        Migrasi user, cache, job, permission
resources/css/app.css                       Tailwind, daisyUI, tema, font, animasi
resources/js/app.js                         Tema + View Transition, reveal, menu mobile
resources/views/welcome.blade.php           Halaman portofolio (route /)
routes/web.php                              Route halaman utama
public/me.jpg                               Foto profil
public/cv.pdf                               CV untuk diunduh
public/favicon.png, favicon-dark.png        Favicon adaptif
public/maess-icon.jpg                       Sumber logo
```

## Setup Lokal

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

Atau:

```sh
composer run dev
```

Di Windows PowerShell, gunakan `npm.cmd run build` / `npm.cmd run dev` jika `npm` diblokir execution policy.

## Perintah Umum

```sh
php artisan test              # jalankan test
vendor/bin/pint               # format PHP
npm run build                 # build asset produksi
php artisan migrate           # migrasi database
```

## Database

Default memakai SQLite (`database/database.sqlite`). Migrasi yang sudah berjalan:

- `users`, `cache`, `jobs` (bawaan Laravel)
- Tabel permission dari Spatie (`permissions`, `roles`, `model_has_*`)

## Tema

Tema diatur di `resources/css/app.css`:

```css
@plugin "daisyui" {
    themes: light --default, night;
}
```

`light` adalah tema default. Tombol di navbar menukar ke `night` dan menyimpan pilihan di `localStorage`. Tipografi memakai Red Hat Display untuk judul dan Red Hat Text untuk teks, dimuat lewat plugin font Vite.

## Desain dan Interaksi

- Palette `cool-grey-cobalt`: ground `#eef0f3`, surface `#e3e6eb`, ink `#0b0c0e`, accent `#1f2de6`.
- Satu sistem: radius kecil, satu accent, tanpa gradient atau shadow dekoratif.
- Desktop/tablet memakai satu section per layar; mobile tumbuh mengikuti konten.
- Hero dua kolom mulai 768px dan memenuhi layar pertama (`min-height`) di tablet ke atas.
- Navbar: link horizontal mulai 768px, dropdown di bawah 768px, nama brand disembunyikan di bawah 360px.
- Perubahan tema dianimasikan dengan `clip-path: circle()` dari posisi tombol tema.
- Blok `[data-reveal]` muncul saat masuk viewport; `prefers-reduced-motion` mematikan animasi.
- Tanpa JavaScript, konten tetap terlihat (animasi hanya lapisan tambahan).

## Branch

Branch pengembangan: `dev`.
Repository: https://github.com/memaess/web-portofolio
