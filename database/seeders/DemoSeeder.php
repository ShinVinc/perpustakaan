<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Perpustakaan',
            'email'    => 'admin@perpus.test',
            'password' => 'password123',
            'role'     => User::ROLE_ADMIN,
        ]);

        User::create([
            'name'     => 'Anggota Satu',
            'email'    => 'anggota1@perpus.test',
            'password' => 'password123',
            'role'     => User::ROLE_MEMBER,
            'phone'    => '081200000001',
        ]);

        $categories = collect(['Fiksi', 'Sains', 'Sejarah', 'Teknologi'])
            ->map(fn ($name) => Category::create(['name' => $name]));

        $publishers = collect(['Gramedia', 'Erlangga', 'Informatika'])
            ->map(fn ($name) => Publisher::create([
                'name'    => $name,
                'address' => 'Jakarta',
            ]));

        for ($i = 1; $i <= 15; $i++) {
            Book::create([
                'isbn'         => '978-000-000-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'title'        => "Buku Contoh {$i}",
                'author'       => "Penulis {$i}",
                'category_id'  => $categories->random()->id,
                'publisher_id' => $publishers->random()->id,
                'year'         => rand(2000, 2025),
                'stock'        => $i % 4 === 0 ? 0 : rand(1, 5),
            ]);
        }
    }
}
