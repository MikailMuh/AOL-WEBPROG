<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Concert;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Venue;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        User::create(['name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Promotor Satu', 'email' => 'organizer@example.com', 'password' => 'password', 'role' => 'organizer']);
        User::create(['name' => 'Pembeli Satu', 'email' => 'customer@example.com', 'password' => 'password', 'role' => 'customer']);

        foreach(['Pop', 'Rock', 'Jazz'] as $name){
            Category::create(['name' => $name]);
        }

        Venue::create(['name' => 'Istora Senayan', 'city' => 'Jakarta', 'capacity' => 7000]);

        Concert::create([
            'user_id' => 2, 
            'category_id' => 1,
            'venue_id' => 1,
            'title' => 'Konser Contoh',
            'date' => now()->addMonth(),
            'poster' => 'posters/contoh.jpg',
            'description' => 'Konser buat ngetes.'
        ]);

        Ticket::create(['concert_id' => 1, 'name' => 'VIP', 'price' => 750000, 'quota' => 50]);
        Ticket::create(['concert_id' => 1, 'name' => 'Festival', 'price' => 300000, 'quota' => 200]);
    }
}
