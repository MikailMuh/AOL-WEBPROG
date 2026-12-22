<?php

return [
    'required' => ':attribute wajib diisi.',
    'integer' => ':attribute harus berupa angka bulat.',
    'email' => ':attribute harus berupa email yang valid.',
    'unique' => ':attribute sudah dipakai.',
    'exists' => ':attribute tidak ditemukan.',
    'in' => ':attribute tidak valid.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => ':attribute salah.',
    'required_with' => ':attribute wajib diisi kalau :values diisi.',
    'date' => ':attribute harus berupa tanggal.',
    'after' => ':attribute harus di masa depan.',
    'image' => ':attribute harus berupa gambar.',
    'mimes' => ':attribute harus berformat :values.',
    'uploaded' => ':attribute gagal diunggah, ukurannya terlalu besar.',
    'max' => [
        'string' => ':attribute maksimal :max karakter.',
        'numeric' => ':attribute maksimal :max.',
        'file' => ':attribute maksimal :max KB.',
    ],
    'min' => [
        'string' => ':attribute minimal :min karakter.',
        'numeric' => ':attribute minimal :min.',
    ],

    // nama input yang tampil di pesan error
    'attributes' => [
        'name' => 'Nama', 'email' => 'Email', 'password' => 'Kata sandi',
        'user_name' => 'Nama', 'user_email' => 'Email', 'user_password' => 'Kata sandi', 'user_role' => 'Peran',
        'category_id' => 'Kategori', 'category_name' => 'Nama kategori',
        'venue_id' => 'Tempat', 'venue_name' => 'Nama tempat', 'venue_city' => 'Kota', 'venue_capacity' => 'Kapasitas',
        'concert_title' => 'Judul', 'concert_date' => 'Tanggal', 'concert_poster' => 'Poster', 'concert_description' => 'Deskripsi',
        'ticket_name' => 'Nama tiket', 'ticket_price' => 'Harga', 'ticket_quota' => 'Kuota',
        'order_quantity' => 'Jumlah tiket', 'payment_method' => 'Metode pembayaran',
        'keyword' => 'Kata kunci', 'city' => 'Kota',
        'profile_name' => 'Nama', 'profile_email' => 'Email', 'profile_password' => 'Kata sandi baru', 'current_password' => 'Kata sandi sekarang',
    ],
];