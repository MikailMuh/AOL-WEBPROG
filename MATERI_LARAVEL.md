# Materi Laravel buat Project Web Programming

File ini acuan kode buat AI agent yang ngerjain project Web Programming. Isinya semua syntax dari file praktikum di kelas (CRUD Product + ganti bahasa) dan ketentuan project dari dosen. Baca bagian 1 sampai 3 sebelum nulis kode apa pun.

| Bagian | Isi |
| --- | --- |
| 1 | Aturan milih kode: Level 1, Level 2, Level 3 |
| 2 | Ketentuan project dari dosen |
| 3 | Indeks syntax materi (cari di sini dulu) |
| 4 | Kode lengkap materi |
| 5 | Bagian materi yang perlu dibenerin waktu dipakai di project |
| 6 | Pola Level 2 yang udah jadi |
| 7 | Aturan Level 3 |
| 8 | Cek sebelum bilang selesai |

---

## 1. Aturan milih kode

Setiap kali butuh kode (route, query, form, tombol, layout, apa pun), cek urut dari Level 1. Jangan loncat.

### Level 1: pakai yang ada di materi

Cari kebutuhannya di bagian 3. Kalau ada, pakai syntax itu persis. Yang boleh diganti cuma nama: model, tabel, kolom, URL, teks. Pengecualiannya cuma yang disebut di bagian 5.

Berlaku juga kalau ada cara lain yang lebih baru atau lebih pendek. Contoh: materi pakai route satu-satu, jadi jangan diganti `Route::resource`.

### Level 2: ga ada di materi, cari yang mirip

Ambil syntax Level 1 yang paling dekat, lalu kembangin sedikit. Cek dulu bagian 6, siapa tahu polanya udah ada.

Kode disebut Level 2 kalau **keempat** syarat ini kena:

1. Alurnya tetap route → controller → model → Blade.
2. Cuma pakai bawaan Laravel atau Bootstrap 5.0.2, tanpa package baru.
3. Bisa disebut turunan dari syntax Level 1 yang mana.
4. Ga nambah jenis file baru, kecuali yang emang diwajibin project: middleware, migration, seeder, file bahasa.

### Level 3: kode di luar materi

Boleh dipakai kalau Level 1 dan Level 2 sama-sama ga bisa nyelesaiin kebutuhannya. Aturannya di bagian 7.

### Kalau ada UI guideline (Figma, mockup, screenshot)

UI guideline nentuin **tampilannya**, file ini nentuin **syntax-nya**. Urutannya sama:

1. Cocokin tiap komponen di desain ke class Bootstrap di bagian 3.6.
2. Ga ada yang cocok: pakai komponen Bootstrap 5.0.2 lain yang paling mirip.
3. Masih ga dapet: tulis CSS sendiri di `public/css/style.css`, panggil pakai `asset()` kayak di `layout/bootstrap.blade.php`.

### Kalau ada yang bentrok

Yang di atas menang:

1. Permintaan user di chat
2. Ketentuan project dari dosen (bagian 2)
3. Level 1
4. Level 2
5. Level 3

Contoh: materi nyimpen data tanpa validasi, padahal dosen mewajibkan validasi. Jadi pakai pola simpan dari materi, **ditambah** validasi (6.1).

### Laporan tiap selesai ngerjain

Tulis singkat di chat, jangan di dalam kode project:

```text
Level 1: <syntax materi yang dipakai>
Level 2: <kode> (turunan dari <syntax Level 1>)
Level 3: <kode> (alasan Level 1 dan 2 ga cukup)
```

---

## 2. Ketentuan project dari dosen

Aplikasi web pakai Laravel, dikerjain kelompok 3–5 orang, nyelesaiin masalah nyata, dan bisa diuji ke target pengguna sebenarnya.

| No | Ketentuan | Ada di materi? | Pola yang dipakai |
| --- | --- | --- | --- |
| 1 | Laravel 12 atau 13, database minimal MySQL | Sebagian | Koneksi MySQL di `.env`, migration di 6.6 |
| 2a | Minimal 4 fitur utama yang mendukung CRUD | Ada | Bagian 3.7 dan 4 |
| 2b | Minimal 1 fitur transaksi (pembelian, pemesanan, pembayaran, peminjaman, dll.) | Ga ada | 6.7 |
| 3a | Authentication dan Authorization pakai Middleware | Cuma sepotong (`User.php`, `@auth`) | 6.4 dan 6.5 |
| 3b | Akses tiap level user dibatasi sesuai role | Ga ada | 6.5 |
| 4a | **Semua** form input wajib punya validasi | Ga ada | 6.1 |
| 4b | Notifikasi error atau sukses yang jelas dan user-friendly | Ga ada | 6.2 |
| 5 | Tampilan responsive, mobile-friendly, gampang dipahami | Sebagian | 3.6 dan 6.8 |
| 6 | Minimal 2 bahasa pakai Laravel Localization | Sebagian | 3.5 dan 6.3 |

**Dilarang di level mana pun: Laravel Livewire dan Filament.** Starter kit Laravel yang isinya Livewire ikut dilarang.

Yang bukan kode tapi tetap dinilai:

- Ide realistis dan bisa diimplementasikan.
- Evaluasi akhir berupa feedback dari target pengguna, misalnya uji coba ke pengguna sebenarnya.
- User Manual format PDF. Minimal berisi deskripsi aplikasi, fitur utama, panduan instalasi dan penggunaan, serta screenshot.
- Source code, database, dan dokumentasi diunggah ke GitHub.
- Deployment ke hosting atau cloud opsional, jadi nilai plus.

---

## 3. Indeks syntax materi (Level 1)

### 3.1 Route (`routes/web.php`)

| Kebutuhan | Syntax |
| --- | --- |
| Tampilkan view langsung | `Route::get('/', function () { return view('welcome'); });` |
| Halaman lewat controller | `Route::get('/product', [ProductController::class,'index']);` |
| Simpan data baru | `Route::post('/product/process', [ProductController::class,'process']);` |
| Simpan perubahan | `Route::put('/product/update', [ProductController::class,'update']);` |
| Hapus data | `Route::delete('/product/delete/{id}', [ProductController::class,'delete']);` |
| Route pakai parameter | `Route::get('/product/edit/{id}', [ProductController::class,'edit']);` |
| Parameter di closure | `Route::get('/language/{locale}', function($locale){ ... });` |
| Kasih nama route | `->name('lang.switch')` |
| Cek nilai yang diizinkan | `if(!in_array($locale, ['id', 'en'])){ abort(400); }` |
| Simpan ke session | `session(['locale' => $locale]);` |
| Balik ke halaman sebelumnya | `return redirect()->back();` |

### 3.2 Controller dan Request

| Kebutuhan | Syntax |
| --- | --- |
| Import model pakai alias | `use App\Models\Product as ProductModel;` |
| Buka view | `return view('product.create');` |
| Kirim data ke view | `return view('product.index', compact('products'));` |
| Terima data form | `public function process(Request $request){ ... }` |
| Terima ID dari URL | `public function edit($id){ ... }` |
| Ambil isi input | `$request->product_name` atau `$request->input('product_name')` |
| Pindah halaman | `return redirect('/product');` |
| Debug (hapus kalau udah selesai) | `dd($request->all());` |

### 3.3 Model dan query (Eloquent)

| Kebutuhan | Syntax |
| --- | --- |
| Ambil semua data | `ProductModel::all()` |
| Ambil berdasarkan kolom | `ProductModel::where('id',$id)->get()` (hasilnya kumpulan data, jadi diakses `$product[0]->name`) |
| Ambil satu data, 404 kalau ga ada | `ProductModel::findOrFail($id)` (hasilnya satu object, jadi diakses `$product->name`) |
| Simpan data baru | `ProductModel::create(['name' => $request->product_name, ...]);` |
| Ubah data | `ProductModel::where('id',$request->product_id)->update(['name' => ...]);` |
| Hapus, cara 1 | `ProductModel::findOrFail($id)->delete();` |
| Hapus, cara 2 | `ProductModel::where('id',$id)->delete();` |
| Izinin semua kolom diisi lewat `create` | `protected $guarded = [];` |
| Izinin kolom tertentu aja | `protected $fillable = ['name','price','stock'];` |
| Sembunyiin kolom | `protected $hidden = ['password', 'remember_token'];` |
| Password otomatis di-hash | `'password' => 'hashed'` di method `casts()` |

### 3.4 Blade

| Kebutuhan | Syntax |
| --- | --- |
| Pakai layout | `@extends('layout.master')` |
| Isi bagian layout | `@section('konten') ... @endsection` |
| Tempat isi di layout | `@yield('konten')` |
| Sisipin file Blade lain | `@include('layout.bootstrap')` |
| Tampilkan data | `{{ $p->name }}` |
| Komentar | `{{-- BUAT TOMBOL EDIT --}}` |
| Perulangan | `@foreach ($products as $p) ... @endforeach` |
| Nomor urut | `{{ $loop->iteration }}` |
| Kondisi | `@if (...) ... @endif` |
| Beda tampilan login dan belum login | `@auth ... @else ... @endauth` |
| Cek route ada atau ga | `@if (Route::has('login'))` |
| Token form (wajib di semua form POST) | `@csrf` |
| Method selain POST | `@method('put')` dan `@method('delete')` |
| Link ke file di folder `public` | `{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}` |
| Link ke route bernama | `{{ route('login') }}` |
| Link ke route bernama + parameter | `{{ route('lang.switch', 'en') }}` |
| Link ke URL | `{{ url('/dashboard') }}` atau langsung `href="/product/create"` |

### 3.5 Bahasa (localization)

| Kebutuhan | Syntax |
| --- | --- |
| Teks dari `lang/{locale}/messages.php` | `{{ __('messages.welcome') }}` |
| Teks dari `lang/{locale}.json` | `{{ __('welcome') }}` |
| Bahasa yang lagi aktif | `app()->getLocale()` |
| Atribut `lang` di HTML | `<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">` |
| Tombol ganti bahasa | `<a href="{{ route('lang.switch', 'id') }}" class="btn btn-primary">ID</a>` |

Key `messages` yang dipakai di materi: `welcome`, `name`, `price`, `stok`, `action`, `tb_add_product`, `tb_edit_product`, `tb_delete_product`. Awalan `tb_` dipakai buat teks tombol.

Buat project, pakai `__('messages.xxx')`. Versi JSON cuma muncul sekali di materi, dan kalau file `lang/id.json` ga ada, yang tampil cuma tulisan `welcome`.

### 3.6 Tampilan (Bootstrap 5.0.2)

| Komponen di desain | Syntax materi |
| --- | --- |
| Pembungkus halaman | `<div class='container-fluid'><div class='row'> ... </div></div>` |
| Kolom isi | `<div class="col">` |
| Judul tengah | `<h3 class="text-center">` |
| Tombol utama (tambah, simpan) | `class="btn btn-primary"` |
| Tombol edit | `class="btn btn-warning"` |
| Tombol hapus | `class="btn btn-danger"` |
| Tombol di bawah form | `class="btn btn-primary mt-2"` |
| Deretan tombol, numpuk di HP dan sejajar di layar lebar | `<div class="d-grid gap-2 d-md-block">` |
| Form dengan bingkai | `<form ... class="form-control">` |
| Label input | `<label class="form-label">` |
| Input teks dan angka | `<input type="text" class="form-control">`, `<input type="number" class="form-control">` |
| Data tersembunyi | `<input type="hidden" name="product_id" value="...">` |
| Tabel data | `<table class="table">` dengan `<th scope="col">` dan `<th scope="row">` |

Jangan contek tampilan `welcome.blade.php`. Itu halaman bawaan Laravel yang pakai Tailwind, sedangkan project ini pakai Bootstrap.

### 3.7 Cara bikin fitur CRUD baru dari materi

Salin pola Product, ganti namanya. Contoh buat Category:

| Yang dibuat | Di materi | Fitur baru |
| --- | --- | --- |
| Model | `app/Models/Product.php` | `app/Models/Category.php` |
| Controller | `ProductController.php` | `CategoryController.php` |
| Alias model | `Product as ProductModel` | `Category as CategoryModel` |
| Method | `index`, `create`, `process`, `edit`, `update`, `delete` | Sama persis |
| URL | `/product`, `/product/create`, `/product/process`, `/product/edit/{id}`, `/product/update`, `/product/delete/{id}` | Ganti `product` jadi `category` |
| View | `product/index`, `product/create`, `product/edit` | `category/index`, `category/create`, `category/edit` |
| Nama input | `product_name`, `product_price` | `category_name` |
| Nama kolom | `name`, `price`, `stock` | `name` |
| Key bahasa | `tb_add_product` | `tb_add_category` |

Tiap fitur baru wajib ditambah: migration (6.6), validasi (6.1), notifikasi (6.2), teks dua bahasa (6.3), dan pembatasan role (6.5).

---

## 4. Kode lengkap materi

Disalin apa adanya dari file praktikum. Folder view diambil dari pemanggilannya di kode (`view('product.index')` berarti `resources/views/product/index.blade.php`).

File ini dipakai di materi tapi isinya ga ikut disertakan, jadi jangan dianggap udah ada: `lang/`, migration `products`, middleware, dan `bootstrap/app.php`. Versi usulannya ada di bagian 6.

### `routes/web.php`

```php
<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//CREATE
Route::get('/product/create',[ProductController::class,'create']);
Route::post('/product/process',[ProductController::class,'process']);

//READ
Route::get('/product',[ProductController::class,'index']);

// EDIT
Route::get('/product/edit/{id}', [ProductController::class,'edit']);
Route::put('/product/update',[ProductController::class,'update']);

// DELETE
Route::delete('/product/delete/{id}',[ProductController::class,'delete']);

// ROUTE Switch Lang
Route::get('/language/{locale}', function($locale){
    // dd($locale);

    if(!in_array($locale, ['id', 'en'])){
        abort(400);
    }

    // simpan session locale yg dipilih
    session(['locale' => $locale]);

    return redirect()->back();

})->name('lang.switch');
```

### `app/Http/Controllers/ProductController.php`

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product as ProductModel;

class ProductController extends Controller
{
    //

    public function index(){
        //query untuk menampilkan semua data
        $products = ProductModel::all();
        // dd($products[2]->name);

        //data nya dilemparkan ke blade
        return view('product.index', compact('products'));
    }


    public function create(){
        return view('product.create');
    }

    public function process(Request $request){
        // dd($request);
        $name = $request->input('product_name');
        $price = $request->input('product_price');
        $stock = $request->input('product_stock');

        // dd($name, $price, $stock);

        // dd($request->all());
        //PROSES SIMPAN
        ProductModel::create([
            'name' => $request->product_name,
            'price' => $request->product_price,
            'stock' => $request->product_stock
        ]);
        return redirect('/product');
    }


    public function edit($id){
        // cari data berdasarkan ID didalam DB
        // dd($id);
        $product = ProductModel::where('id',$id)->get();
        // dd($product[0]->name);

        // datanya dikirim ke form edit
        return view('product.edit',compact('product'));
    }

    public function update(Request $request){
        // langsung simpan data
        // dd($request->all());
        
        ProductModel::where('id',$request->product_id)
        ->update([
            'name' => $request->product_name,
            'price' => $request->product_price,
            'stock' => $request->product_stock
        ]);
        // update product set field where id=id

        return redirect('/product');

    }

    public function delete($id){
        //cara 1
        // ProductModel::findOrFail($id)->delete();
        
        //cara 2
        ProductModel::where('id',$id)->delete();

        return redirect('/product');
    }
}
```

### `app/Models/Product.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $guarded = [];
    // protected $fillable = ['name','price','stock'];
}
```

### `app/Models/User.php`

Project Laravel 13 yang baru nulis `$fillable` dan `$hidden` sebagai `#[Fillable([...])]` dan `#[Hidden([...])]`. Dua-duanya jalan, pakai versi materi.

```php
<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
```

### `resources/views/layout/bootstrap.blade.php`

```blade
<link rel="stylesheet" href="{{ asset('bootstrap-5.0.2-dist/css/bootstrap.min.css') }}">
```

### `resources/views/layout/master.blade.php`

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @include('layout.bootstrap')
</head>
<body>
<div class='container-fluid'>
    <div class='row'>
        @yield('konten')
    </div>
</div>
    
</body>
</html>
```

### `resources/views/product/index.blade.php`

```blade
@extends('layout.master')

@section('konten')
<div class="col">

    <div class="d-grid gap-2 d-md-block">
        <a href="{{ route('lang.switch', 'en') }}" class="btn btn-primary">EN</a>
        <a href="{{ route('lang.switch', 'id') }}" class="btn btn-primary">ID</a>
    </div>

    <h3 class="text-center">{{ __('messages.welcome') }}</h3>
    <h3 class="text-center">{{ __('welcome') }}</h3>

    <a href="/product/create" class="btn btn-primary">+ {{ __('messages.tb_add_product') }}</a>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">{{ __('messages.name') }}</th>
                <th scope="col">{{ __('messages.price') }}</th>
                <th scope="col">{{ __('messages.stok') }}</th>
                <th scope="col">{{ __('messages.action') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $p)
            <tr>
                <th scope="row">{{ $loop->iteration }}</th>
                <td>{{ $p->name }}</td>
                <td>{{ $p->price }}</td>
                <td>{{ $p->stock }}</td>
                <td>
                    {{-- area button untuk edit dan delete --}}
                    {{-- BUAT TOMBOL EDIT --}}
                    <a href="/product/edit/{{ $p->id }}" class="btn btn-warning">{{ __('messages.tb_edit_product') }}</a>

                    {{-- BUAT TOMBOL DELETE --}}
                    <form action="/product/delete/{{ $p->id }}" method="post">
                        @csrf
                        @method('delete')

                        <button type="submit" class="btn btn-danger">{{ __('messages.tb_delete_product') }}</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
```

### `resources/views/product/create.blade.php`

```blade
@extends('layout.master')

@section('konten')
<div class="col">
    <form action="/product/process" method="post" class="form-control">
        @csrf

        <label for="" class="form-label">Product Name</label>
        <input type="text" name="product_name" id="" class="form-control">

        <label for="" class="form-label">Product Price</label>
        <input type="number" name="product_price" id="" class="form-control">

        <label for="" class="form-label">Product Stock</label>
        <input type="number" name="product_stock" id="" class="form-control">

        <button type="submit" class="btn btn-primary mt-2">Save Product</button>
    </form>
</div>
@endsection
```

### `resources/views/product/edit.blade.php`

```blade
@extends('layout.master')

@section('konten')
<div class="col">
    <form action="/product/update" method="post" class="form-control">
        @csrf
        @method('put')

        <input type="hidden" name="product_id" value="{{ $product[0]->id }}">

        <label for="" class="form-label">Product Name</label>
        <input type="text" name="product_name" id="" class="form-control" value="{{ $product[0]->name }}">

        <label for="" class="form-label">Product Price</label>
        <input type="number" name="product_price" id="" class="form-control" value="{{ $product[0]->price }}">

        <label for="" class="form-label">Product Stock</label>
        <input type="number" name="product_stock" id="" class="form-control" value="{{ $product[0]->stock }}">

        <button type="submit" class="btn btn-primary mt-2">Save Product</button>
    </form>
</div>
@endsection
```

### `resources/views/welcome.blade.php` (potongan)

Halaman bawaan Laravel. Yang kepakai cuma pola menu login ini (class Tailwind-nya dibuang):

```blade
@if (Route::has('login'))
    <nav>
        @auth
            <a href="{{ url('/dashboard') }}">Dashboard</a>
        @else
            <a href="{{ route('login') }}">Log in</a>

            @if (Route::has('register'))
                <a href="{{ route('register') }}">Register</a>
            @endif
        @endauth
    </nav>
@endif
```

File itu juga manggil `@vite(['resources/css/app.css', 'resources/js/app.js'])`. Project ini ga butuh Vite karena Bootstrap dipanggil lewat `asset()`.

### File bawaan Laravel yang belum diubah di materi

`app/Http/Controllers/Controller.php`, induk semua controller:

```php
<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
}
```

`app/Providers/AppServiceProvider.php`:

```php
<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
```

`bootstrap/providers.php`, daftar provider yang aktif:

```php
<?php

return [
    App\Providers\AppServiceProvider::class,
];
```

`routes/console.php`, contoh perintah artisan sendiri (`php artisan inspire`):

```php
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
```

---

## 5. Yang perlu dibenerin waktu dipakai di project

Kode materi itu contoh latihan. Di project, bagian ini jangan disalin mentah:

| Di materi | Akibatnya | Yang dipakai di project |
| --- | --- | --- |
| `process` dan `update` ga ada validasi | Form kosong bikin error 500 | Tambah `$request->validate()` (6.1) |
| `edit` pakai `where('id',$id)->get()` lalu `$product[0]` | ID yang ga ada bikin error 500 | `ProductModel::findOrFail($id)`, lalu di view `$product[0]->name` jadi `$product->name`. Masih Level 1, ada di `delete` cara 1 |
| `/language/{locale}` cuma nyimpen ke session | Tombol EN/ID ga ngubah bahasa | Middleware `SetLocale` (6.3) |
| Teks di `create`, `edit`, dan `master` ditulis langsung | Halaman itu ga ikut ganti bahasa | Semua teks lewat `__('messages.xxx')` |
| `<html lang="en">` dan `<title>Document</title>` di `master` | Salah waktu bahasanya Indonesia | Pola `lang` di 3.5, judul dari `config('app.name')` |
| `<label for="">` dan `id=""` kosong | Klik label ga milih input-nya | Isi `for` dan `id` dengan nama input |
| `$name`, `$price`, `$stock` di `process` ga kepakai | Kode mubazir | Langsung `$request->product_name` |
| `master` cuma manggil CSS Bootstrap | Menu lipat, modal, dan dropdown ga jalan | Tambah JS Bootstrap (6.8) |
| Tabel tanpa pembungkus | Kepotong di layar HP | `<div class="table-responsive">` (6.8) |
| `$guarded = []` di model | Semua kolom bisa diisi | Aman selama kolomnya ditulis satu-satu kayak di materi. Jangan pernah `create($request->all())` |

---

## 6. Pola Level 2 yang udah jadi

Kode di bagian ini **bukan dari materi kelas**. Ini turunan dari materi buat nutup ketentuan dosen yang belum dicontohin. Contohnya tetap pakai Product, sesuaiin sama ide project.

### 6.1 Validasi form

Turunan dari: `process(Request $request)` dan `update(Request $request)`.

`app/Http/Controllers/ProductController.php`, ganti method `edit`, `process`, dan `update`:

```php
    public function process(Request $request){
        // kalau gagal, otomatis balik ke form bawa pesan error
        $request->validate([
            'product_name' => 'required|max:255',
            'product_price' => 'required|integer|min:0',
            'product_stock' => 'required|integer|min:0'
        ]);

        ProductModel::create([
            'name' => $request->product_name,
            'price' => $request->product_price,
            'stock' => $request->product_stock
        ]);

        return redirect('/product')->with('success', __('messages.product_created'));
    }

    public function edit($id){
        $product = ProductModel::findOrFail($id);

        return view('product.edit', compact('product'));
    }

    public function update(Request $request){
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'product_name' => 'required|max:255',
            'product_price' => 'required|integer|min:0',
            'product_stock' => 'required|integer|min:0'
        ]);

        ProductModel::where('id',$request->product_id)
        ->update([
            'name' => $request->product_name,
            'price' => $request->product_price,
            'stock' => $request->product_stock
        ]);

        return redirect('/product')->with('success', __('messages.product_updated'));
    }
```

`resources/views/product/create.blade.php`:

```blade
@extends('layout.master')

@section('konten')
<div class="col">
    <form action="/product/process" method="post" class="form-control">
        @csrf

        <label for="product_name" class="form-label">{{ __('messages.name') }}</label>
        <input type="text" name="product_name" id="product_name" class="form-control @error('product_name') is-invalid @enderror" value="{{ old('product_name') }}">
        @error('product_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <label for="product_price" class="form-label">{{ __('messages.price') }}</label>
        <input type="number" name="product_price" id="product_price" class="form-control @error('product_price') is-invalid @enderror" value="{{ old('product_price') }}">
        @error('product_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <label for="product_stock" class="form-label">{{ __('messages.stok') }}</label>
        <input type="number" name="product_stock" id="product_stock" class="form-control @error('product_stock') is-invalid @enderror" value="{{ old('product_stock') }}">
        @error('product_stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_save') }}</button>
    </form>
</div>
@endsection
```

Form edit sama, bedanya ada `@method('put')`, input hidden `product_id`, dan nilai awal dari database:

```blade
value="{{ old('product_name', $product->name) }}"
```

### 6.2 Notifikasi sukses dan error

Turunan dari: `session([...])` di route bahasa dan `redirect('/product')`.

Kirim dari controller:

```php
return redirect('/product')->with('success', __('messages.product_created'));
return redirect('/product')->with('error', __('messages.product_in_use'));
```

Tampilkan sekali di layout, jadi semua halaman kebagian.

`resources/views/layout/alert.blade.php`:

```blade
@if (session('success'))
    <div class="alert alert-success mt-3" role="alert">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger mt-3" role="alert">{{ session('error') }}</div>
@endif
```

Tombol hapus ditambah konfirmasi:

```blade
<button type="submit" class="btn btn-danger" onclick="return confirm('{{ __('messages.confirm_delete') }}')">{{ __('messages.tb_delete_product') }}</button>
```

### 6.3 Ganti bahasa sampai beneran jalan

Turunan dari: route `lang.switch` dan `app()->getLocale()`.

`app/Http/Middleware/SetLocale.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // ambil bahasa yang disimpan route lang.switch
        app()->setLocale(session('locale', config('app.locale')));

        return $next($request);
    }
}
```

Daftarin di `bootstrap/app.php` (kode lengkapnya di 6.5). Laravel 12 dan 13 udah ga punya `app/Http/Kernel.php`.

Folder `lang` belum ada di project Laravel baru, jadi bikin sendiri. Key di dua bahasa harus sama persis.

`lang/en/messages.php`:

```php
<?php

return [
    // dari materi
    'welcome' => 'Welcome',
    'name' => 'Name',
    'price' => 'Price',
    'stok' => 'Stock',
    'action' => 'Action',
    'tb_add_product' => 'Add Product',
    'tb_edit_product' => 'Edit',
    'tb_delete_product' => 'Delete',

    // tambahan
    'product' => 'Product',
    'order' => 'Order',
    'quantity' => 'Quantity',
    'total' => 'Total',
    'email' => 'Email',
    'password' => 'Password',
    'password_confirmation' => 'Confirm Password',
    'tb_save' => 'Save',
    'tb_login' => 'Log in',
    'tb_register' => 'Register',
    'tb_logout' => 'Log out',
    'tb_add_order' => 'Create Order',
    'confirm_delete' => 'Delete this data?',
    'product_created' => 'Product saved.',
    'product_updated' => 'Product updated.',
    'product_deleted' => 'Product deleted.',
    'product_in_use' => 'This product already has orders, so it cannot be deleted.',
    'order_created' => 'Order placed.',
    'stock_not_enough' => 'Not enough stock.',
    'login_failed' => 'Wrong email or password.',
];
```

`lang/id/messages.php`:

```php
<?php

return [
    // dari materi
    'welcome' => 'Selamat Datang',
    'name' => 'Nama',
    'price' => 'Harga',
    'stok' => 'Stok',
    'action' => 'Aksi',
    'tb_add_product' => 'Tambah Produk',
    'tb_edit_product' => 'Ubah',
    'tb_delete_product' => 'Hapus',

    // tambahan
    'product' => 'Produk',
    'order' => 'Pesanan',
    'quantity' => 'Jumlah',
    'total' => 'Total',
    'email' => 'Email',
    'password' => 'Kata Sandi',
    'password_confirmation' => 'Ulangi Kata Sandi',
    'tb_save' => 'Simpan',
    'tb_login' => 'Masuk',
    'tb_register' => 'Daftar',
    'tb_logout' => 'Keluar',
    'tb_add_order' => 'Buat Pesanan',
    'confirm_delete' => 'Hapus data ini?',
    'product_created' => 'Produk berhasil disimpan.',
    'product_updated' => 'Produk berhasil diubah.',
    'product_deleted' => 'Produk berhasil dihapus.',
    'product_in_use' => 'Produk ini sudah punya pesanan, jadi tidak bisa dihapus.',
    'order_created' => 'Pesanan berhasil dibuat.',
    'stock_not_enough' => 'Stok tidak cukup.',
    'login_failed' => 'Email atau kata sandi salah.',
];
```

Pesan validasi bawaan Laravel cuma ada bahasa Inggris. Tanpa file ini, error form tetap Inggris walaupun bahasanya Indonesia. Tambahin rule lain sesuai yang dipakai.

`lang/id/validation.php`:

```php
<?php

return [
    'required' => ':attribute wajib diisi.',
    'integer' => ':attribute harus berupa angka bulat.',
    'email' => ':attribute harus berupa email yang valid.',
    'unique' => ':attribute sudah dipakai.',
    'exists' => ':attribute tidak ditemukan.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
    ],
    'min' => [
        'numeric' => ':attribute minimal :min.',
        'string' => ':attribute minimal :min karakter.',
    ],

    // nama input yang tampil di pesan error
    'attributes' => [
        'product_id' => 'Produk',
        'product_name' => 'Nama produk',
        'product_price' => 'Harga produk',
        'product_stock' => 'Stok produk',
        'order_quantity' => 'Jumlah pesanan',
        'name' => 'Nama',
        'email' => 'Email',
        'password' => 'Kata sandi',
    ],
];
```

### 6.4 Login, register, logout

Turunan dari: `User.php`, alur `create` lalu `process`, dan `route('login')` di `welcome.blade.php`.

Nama input di sini `name`, `email`, `password` tanpa awalan, karena `Auth::attempt` nyocokin langsung ke nama kolom.

`app/Http/Controllers/AuthController.php`:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User as UserModel;

class AuthController extends Controller
{
    public function login(){
        return view('auth.login');
    }

    public function loginProcess(Request $request){
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(!Auth::attempt($data)){
            return redirect()->back()
            ->withErrors(['email' => __('messages.login_failed')])
            ->onlyInput('email');
        }

        // ganti ID session biar aman
        $request->session()->regenerate();

        return redirect()->intended('/product');
    }

    public function register(){
        return view('auth.register');
    }

    public function registerProcess(Request $request){
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed'
        ]);

        // password otomatis di-hash dari casts() di User.php
        // role ga diisi dari form, jadi orang ga bisa daftar sebagai admin
        $user = UserModel::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/product');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
```

`resources/views/auth/login.blade.php`:

```blade
@extends('layout.master')

@section('konten')
<div class="col-12 col-md-6 col-lg-4 mx-auto">
    <h3 class="text-center">{{ __('messages.tb_login') }}</h3>

    <form action="/login/process" method="post" class="form-control">
        @csrf

        <label for="email" class="form-label">{{ __('messages.email') }}</label>
        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <label for="password" class="form-label">{{ __('messages.password') }}</label>
        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_login') }}</button>
    </form>
</div>
@endsection
```

`auth/register.blade.php` polanya sama: action ke `/register/process`, input `name`, `email`, `password`, dan `password_confirmation` (dibutuhin rule `confirmed`).

### 6.5 Role dan pembatasan akses

Turunan dari: `in_array` + `abort` di route `lang.switch`.

`app/Http/Middleware/CheckRole.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if(!in_array($request->user()->role, $roles)){
            abort(403);
        }

        return $next($request);
    }
}
```

`bootstrap/app.php`, isi bagian `withMiddleware`, sisanya biarin:

```php
    ->withMiddleware(function (Middleware $middleware): void {
        // jalan di semua halaman web
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);

        // biar bisa dipanggil 'role:admin' di route
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
    })
```

`routes/web.php`, kelompokin route sesuai akses. Route bahasa dari materi tetap di luar kelompok:

```php
// BELUM LOGIN
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'login'])->name('login');
    Route::post('/login/process', [AuthController::class,'loginProcess']);
    Route::get('/register', [AuthController::class,'register'])->name('register');
    Route::post('/register/process', [AuthController::class,'registerProcess']);
});

// SEMUA YANG UDAH LOGIN
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class,'logout'])->name('logout');
    Route::get('/product', [ProductController::class,'index']);
    Route::get('/order', [OrderController::class,'index']);
    Route::get('/order/create', [OrderController::class,'create']);
    Route::post('/order/process', [OrderController::class,'process']);
});

// KHUSUS ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/product/create', [ProductController::class,'create']);
    Route::post('/product/process', [ProductController::class,'process']);
    Route::get('/product/edit/{id}', [ProductController::class,'edit']);
    Route::put('/product/update', [ProductController::class,'update']);
    Route::delete('/product/delete/{id}', [ProductController::class,'delete']);
});
```

Sembunyiin tombol admin di Blade. Ini cuma tampilan, yang ngamanin tetap middleware:

```blade
@if (auth()->user()->role == 'admin')
    <a href="/product/create" class="btn btn-primary">+ {{ __('messages.tb_add_product') }}</a>
@endif
```

Data milik user selalu difilter pakai ID yang lagi login, jangan pakai ID dari form atau URL:

```php
OrderModel::where('user_id', $request->user()->id)->get();
```

### 6.6 Migration, relasi, seeder

Turunan dari: kolom yang dipakai di `ProductModel::create([...])`. Migration asli dari kelas ga ada di file materi, jadi tipe kolom di bawah ini usulan.

Laravel baru default-nya SQLite. Ganti ke MySQL di `.env` (nama database, username, dan password sesuaiin):

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Bikin file: `php artisan make:migration create_products_table`. Isi method `up`:

```php
Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->unsignedBigInteger('price');
    $table->integer('stock');
    $table->timestamps();
});
```

Kolom role di tabel `users` (`php artisan make:migration add_role_to_users_table`):

```php
Schema::table('users', function (Blueprint $table) {
    $table->string('role')->default('customer');
});
```

Tabel transaksi yang nyambung ke user dan product:

```php
Schema::create('orders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained();
    $table->foreignId('product_id')->constrained();
    $table->integer('quantity');
    $table->unsignedBigInteger('total');
    $table->timestamps();
});
```

`app/Models/Order.php`:

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    // satu order punya satu product
    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
```

Admin pertama dibikin lewat `database/seeders/DatabaseSeeder.php`, karena form register cuma bikin customer. Isi method `run`, lalu jalanin `php artisan db:seed`:

```php
User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => 'password',
    'role' => 'admin'
]);
```

### 6.7 Fitur transaksi

Turunan dari: `process()` dan `update([...])`.

`DB::transaction` bikin semua query di dalamnya berhasil bareng atau batal bareng, jadi ga ada pesanan masuk tapi stok ga berkurang. Harga selalu diambil dari database, jangan dari form.

`app/Http/Controllers/OrderController.php`:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order as OrderModel;
use App\Models\Product as ProductModel;

class OrderController extends Controller
{
    public function index(Request $request){
        // with('product') biar nama product keambil sekalian
        $orders = OrderModel::with('product')->where('user_id', $request->user()->id)->get();

        return view('order.index', compact('orders'));
    }

    public function create(){
        $products = ProductModel::where('stock', '>', 0)->get();

        return view('order.create', compact('products'));
    }

    public function process(Request $request){
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'order_quantity' => 'required|integer|min:1'
        ]);

        $success = DB::transaction(function () use ($request) {
            // kunci baris product biar stok ga dipakai dua orang bareng
            $product = ProductModel::lockForUpdate()->findOrFail($request->product_id);

            if($product->stock < $request->order_quantity){
                return false;
            }

            OrderModel::create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'quantity' => $request->order_quantity,
                'total' => $product->price * $request->order_quantity
            ]);

            $product->update([
                'stock' => $product->stock - $request->order_quantity
            ]);

            return true;
        });

        if(!$success){
            return redirect('/order/create')->withInput()->with('error', __('messages.stock_not_enough'));
        }

        return redirect('/order')->with('success', __('messages.order_created'));
    }
}
```

`resources/views/order/create.blade.php`:

```blade
@extends('layout.master')

@section('konten')
<div class="col">
    <form action="/order/process" method="post" class="form-control">
        @csrf

        <label for="product_id" class="form-label">{{ __('messages.product') }}</label>
        <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror">
            @foreach ($products as $p)
                <option value="{{ $p->id }}" @if (old('product_id') == $p->id) selected @endif>{{ $p->name }} ({{ __('messages.stok') }}: {{ $p->stock }})</option>
            @endforeach
        </select>
        @error('product_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <label for="order_quantity" class="form-label">{{ __('messages.quantity') }}</label>
        <input type="number" name="order_quantity" id="order_quantity" class="form-control @error('order_quantity') is-invalid @enderror" value="{{ old('order_quantity', 1) }}">
        @error('order_quantity')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn btn-primary mt-2">{{ __('messages.tb_add_order') }}</button>
    </form>
</div>
@endsection
```

`order/index.blade.php` polanya sama kayak `product/index.blade.php`. Nama product diambil lewat relasi: `{{ $o->product->name }}`.

Product yang udah punya order ga bisa dihapus karena foreign key. Cek dulu di `ProductController`, dan tambah `use App\Models\Order as OrderModel;` di atas:

```php
    public function delete($id){
        if(OrderModel::where('product_id',$id)->exists()){
            return redirect('/product')->with('error', __('messages.product_in_use'));
        }

        ProductModel::where('id',$id)->delete();

        return redirect('/product')->with('success', __('messages.product_deleted'));
    }
```

### 6.8 Layout responsive

Turunan dari: `layout/master.blade.php`, `@include`, dan `asset()`.

`resources/views/layout/master.blade.php`:

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    @include('layout.bootstrap')
</head>
<body>
    @include('layout.navbar')

<div class='container-fluid'>
    @include('layout.alert')

    <div class='row'>
        @yield('konten')
    </div>
</div>

    {{-- dibutuhin navbar, modal, dan dropdown --}}
    <script src="{{ asset('bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
```

`resources/views/layout/navbar.blade.php`:

```blade
<nav class="navbar navbar-expand-md navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="/product">{{ config('app.name') }}</a>

        {{-- tombol menu di layar HP --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <div class="navbar-nav me-auto">
                @auth
                    <a class="nav-link" href="/product">{{ __('messages.product') }}</a>
                    <a class="nav-link" href="/order">{{ __('messages.order') }}</a>
                @endauth
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('lang.switch', 'en') }}" class="btn btn-primary">EN</a>
                <a href="{{ route('lang.switch', 'id') }}" class="btn btn-primary">ID</a>

                @auth
                    <form action="{{ route('logout') }}" method="post">
                        @csrf
                        <button type="submit" class="btn btn-danger">{{ __('messages.tb_logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">{{ __('messages.tb_login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">{{ __('messages.tb_register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
```

Tombol EN/ID udah pindah ke navbar, jadi hapus yang di `product/index.blade.php` biar ga dobel.

Aturan tampilan HP:

- Bungkus semua tabel: `<div class="table-responsive"><table class="table"> ... </table></div>`.
- Kolom yang numpuk di HP dan sejajar di layar lebar: `class="col-12 col-md-6"`.
- Bootstrap-nya **5.0.2**, jadi contoh dari dokumentasi 5.3 belum tentu jalan. Yang ga ada di 5.0.2 antara lain `text-bg-*`, `hstack`, `vstack`, `bg-body-tertiary`, `bg-opacity-*`, `opacity-*`, `fw-semibold`, `rounded-4`, `object-fit-*`, dan `z-*`. Pakai dokumentasi `getbootstrap.com/docs/5.0`.

---

## 7. Aturan Level 3

Masuk sini kalau Level 1 dan 2 ga bisa. Contohnya grafik, export PDF, payment gateway, peta, atau ambil data tanpa reload halaman.

Pilih yang paling atas dulu:

1. Fitur bawaan Laravel yang belum disebut di file ini. Cek dokumentasi sesuai versi project (`php artisan --version`).
2. JavaScript biasa di Blade.
3. Package tambahan. Bilang dulu ke user nama package dan alasannya sebelum install.

Aturannya:

- Livewire dan Filament tetap dilarang.
- Batasi Level 3 di bagian yang butuh aja. Route, controller, dan Blade di sekitarnya tetap pakai pola materi.
- Kasih komentar singkat yang jelasin cara kerjanya, biar anggota kelompok bisa jelasin waktu ditanya dosen.
- Jangan ganti fondasi project: frontend tetap Blade + Bootstrap (bukan React, Vue, atau Tailwind), dan database tetap MySQL.

---

## 8. Cek sebelum bilang selesai

- [ ] Syntax udah dicari di bagian 3 dan 6 sebelum pakai Level 3.
- [ ] Penamaan ngikutin materi: method `index/create/process/edit/update/delete`, alias `XxxModel`, input `xxx_name`, section `konten`.
- [ ] Semua form punya `@csrf`, validasi di controller, dan pesan error di Blade.
- [ ] Semua aksi simpan, ubah, dan hapus ngasih notifikasi.
- [ ] Semua teks lewat `__()` dan key-nya ada di `lang/en` dan `lang/id`.
- [ ] Route udah masuk kelompok akses yang bener dan dicoba pakai tiap role.
- [ ] Halaman dicek di lebar HP (sekitar 375px), ga ada yang kepotong.
- [ ] Ga ada `dd()` yang ketinggalan.
- [ ] Ga ada Livewire atau Filament di `composer.json`.
- [ ] Laporan Level 1, 2, 3 udah ditulis di chat.
