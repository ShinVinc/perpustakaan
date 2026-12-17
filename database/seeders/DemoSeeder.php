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
        User::updateOrCreate(
            ['email' => 'admin@perpus.test'],
            [
                'name' => 'Admin Perpustakaan',
                'password' => 'password123',
                'role' => User::ROLE_ADMIN,
            ]
        );

        User::updateOrCreate(
            ['email' => 'anggota1@perpus.test'],
            [
                'name' => 'Anggota Satu',
                'password' => 'password123',
                'role' => User::ROLE_MEMBER,
                'phone' => '081200000001',
            ]
        );

        $books = [
            [
                'isbn' => '9780132350884',
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'category' => 'Teknologi',
                'publisher' => 'Prentice Hall',
                'year' => 2008,
                'stock' => 3,
                'price' => 250000,
            ],
            [
                'isbn' => '9780135957059',
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas, Andrew Hunt',
                'category' => 'Teknologi',
                'publisher' => 'Addison-Wesley',
                'year' => 2019,
                'stock' => 0,
                'price' => 275000,
            ],
            [
                'isbn' => '9780062316097',
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'category' => 'Sejarah',
                'publisher' => 'Harper',
                'year' => 2015,
                'stock' => 2,
                'price' => 180000,
            ],
            [
                'isbn' => '9780735211292',
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'category' => 'Pengembangan Diri',
                'publisher' => 'Avery',
                'year' => 2018,
                'stock' => 4,
                'price' => 150000,
            ],
            [
                'isbn' => '9780061120084',
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'category' => 'Fiksi',
                'publisher' => 'Harper Perennial',
                'year' => 1960,
                'stock' => 2,
                'price' => 120000,
            ],
            [
                'isbn' => '9780451524935',
                'title' => '1984',
                'author' => 'George Orwell',
                'category' => 'Fiksi',
                'publisher' => 'Signet Classics',
                'year' => 1949,
                'stock' => 1,
                'price' => 95000,
            ],
            [
                'isbn' => '9780062315007',
                'title' => 'The Alchemist',
                'author' => 'Paulo Coelho',
                'category' => 'Fiksi',
                'publisher' => 'HarperOne',
                'year' => 1988,
                'stock' => 0,
                'price' => 110000,
            ],
            [
                'isbn' => '9780747532699',
                'title' => "Harry Potter and the Philosopher's Stone",
                'author' => 'J.K. Rowling',
                'category' => 'Fiksi',
                'publisher' => 'Bloomsbury',
                'year' => 1997,
                'stock' => 3,
                'price' => 160000,
            ],
        ];

        foreach ($books as $data) {
            $category = Category::firstOrCreate(['name' => $data['category']]);
            $publisher = Publisher::firstOrCreate(
                ['name' => $data['publisher']],
                ['address' => 'Jakarta']
            );

            Book::updateOrCreate(
                ['isbn' => $data['isbn']],
                [
                    'title' => $data['title'],
                    'author' => $data['author'],
                    'cover_url' => 'https://covers.openlibrary.org/b/isbn/'.$data['isbn'].'-L.jpg',
                    'category_id' => $category->id,
                    'publisher_id' => $publisher->id,
                    'year' => $data['year'],
                    'stock' => $data['stock'],
                    'price' => $data['price'],
                ]
            );
        }
    }
}
