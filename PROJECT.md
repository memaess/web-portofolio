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

- Hero dengan foto profil, ringkasan, skill, dan unduh CV.
- Section Tentang, Pengalaman Kerja (timeline), Pendidikan, dan Kontak.
- Tombol kontak: email (`maesaraga02@gmail.com`), WhatsApp, unduh CV.
- Tema gelap/terang berbasis daisyUI `theme-controller`; pilihan disimpan di `localStorage`.
- Favicon adaptif: `favicon.png` untuk browser terang, `favicon-dark.png` untuk browser gelap.
- Responsif: navbar dengan dropdown menu di mobile, grid dan timeline menyesuaikan layar.

## Struktur Penting

```
app/Models/User.php                         Model user + trait HasRoles
config/permission.php                       Konfigurasi Spatie Permission
database/migrations/                        Migrasi user, cache, job, permission
resources/css/app.css                       Tailwind, daisyUI, tema night/light
resources/js/app.js                         Persistensi pilihan tema
resources/views/welcome.blade.php           Halaman portofolio (route /)
routes/web.php                              Route halaman utama
public/me.jpg                               Foto profil
public/cv.pdf                                CV untuk diunduh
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

## Branch

Branch pengembangan: `dev`.
Repository: https://github.com/memaess/web-portofolio
