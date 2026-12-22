# Aturan project Tiket Konser (Web Programming, Laravel 12)

Sebelum ngoding, baca MATERI_LARAVEL.md bagian 1, 2, 3, dan 6.8. Kalau bentrok, file ini yang menang.

## Kondisi project
- Fitur udah lengkap dan udah dites. Tugas lu sekarang cuma TAMPILAN.
- Auth pakai Laravel UI (diizinkan dosen, walaupun di MATERI belum ditulis).
- Layout: `layouts/app` (publik + pembeli) dan `layouts/dashboard` (admin + penyelenggara, ada sidebar).
- Section konten namanya `konten`. `layouts/app` juga punya `@yield('content')` buat view login/register dari Laravel UI. Dua-duanya jangan dihapus.
- Notifikasi di `partials/alert`, tabel penjualan di `partials/sales`.

## Boleh diubah
- File di `resources/views/`
- `public/css/style.css` (bikin baru), dipanggil di KEDUA layout pakai `<link rel="stylesheet" href="{{ asset('css/style.css') }}">` di bawah link Bootstrap
- `lang/id/messages.php` dan `lang/en/messages.php`, cuma buat NAMBAH key teks baru

## DILARANG
- Ngubah routes, controller, model, migration, seeder, middleware, `bootstrap/app.php`, `config/`.
- Package atau library baru dalam bentuk apa pun: composer, npm, CDN, Google Fonts, icon library, Tailwind, Livewire, Filament, Alpine, React, Vue, jQuery.
- Jalanin `npm`, Vite, atau ngubah `resources/sass`, `resources/js`, `vite.config.js`, `package.json`.
- Pakai Bootstrap selain 5.0.2 lokal di `public/bootstrap-5.0.2-dist`. Cek class di getbootstrap.com/docs/5.0. Yang GA ADA di 5.0.2: `text-bg-*`, `hstack`, `vstack`, `bg-body-tertiary`, `bg-opacity-*`, `opacity-*`, `fw-semibold`, `rounded-4`, `object-fit-*`, `z-*`, `placeholder`. Variabel CSS komponen `--bs-*` juga belum ada, jadi bikin variabel sendiri di `style.css`.
- Blade component (`<x-...>`). Pakai `@include` partial aja kayak materi.
- Ngubah atau ngehapus bagian ini di form dan tombol:
  - atribut `name`, `id`, `for`, `action`, `method`
  - `@csrf`, `@method`, `@error`, `old()`, `request()`
  - `data-confirm` + `onclick="return confirm(this.dataset.confirm)"`
  - `id="order_quantity"` dan `id="total"` di checkout, soalnya dipakai JavaScript
- Nulis teks langsung di Blade. Semua teks lewat `__('messages.xxx')`, dan key baru wajib ada di `lang/id` DAN `lang/en`.

## Wajib
- Tetap responsive di lebar 375px. Tabel tetap dibungkus `table-responsive`.
- JavaScript cuma kalau ga bisa pakai Bootstrap, dalam bentuk vanilla JS pendek di Blade + komentar penjelasan.
- Kerjain per kelompok halaman. Tiap selesai satu kelompok, STOP, kasih laporan, terus tunggu gue ngetes.

## Laporan tiap selesai satu kelompok
- File yang diubah
- Level 1 / Level 2 / Level 3 (format MATERI bagian 1)
- Key bahasa baru
- Hal yang perlu gue cek manual