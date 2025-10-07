<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Bookstore;
use App\Models\Book;
use App\Models\Category;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Admin', 'description' => 'Administrator with full access'],
            ['name' => 'Businessmantor', 'description' => 'Business mentor who manages bookstores'],
            ['name' => 'Customer', 'description' => 'Customer who can place orders'],
            ['name' => 'Guest', 'description' => 'Guest user with limited access']
        ];

        foreach ($roles as $r) {
            Role::updateOrCreate(['name' => $r['name'], 'description' => $r['description']]);
        }

        $users = [
            ['first_name' => 'Admin', 'last_name' => 'User', 'email' => 'a@a.com', 'phone' => '1234567890', 'role_id' => 1, 'password' => bcrypt('password')],
            ['first_name' => 'Business', 'last_name' => 'Mentor', 'email' => 'b@b.com', 'phone' => '1234567891', 'role_id' => 2, 'password' => bcrypt('password')],
            ['first_name' => 'Customer', 'last_name' => 'User', 'email' => 'c@c.com', 'phone' => '1234567892', 'role_id' => 3, 'password' => bcrypt('password')],
        ];

        for ($i = 1; $i <= 20; $i++) {
            $users[] = [
                'first_name' => "Customer$i",
                'last_name' => "User$i",
                'email' => "cus$i@m.com",
                'phone' => "12345678" . str_pad($i, 2, '0', STR_PAD_LEFT),
                'role_id' => 3,
                'password' => bcrypt('password')
            ];
        }

        foreach ($users as $u) {
            User::updateOrCreate(
                [
                    'email' => $u['email'],
                    'first_name' => $u['first_name'],
                    'last_name' => $u['last_name'],
                    'phone' => $u['phone'],
                    'role_id' => $u['role_id'],
                    'password' => $u['password']
                ]
            );
        }

        $categories = ['Fiction', 'Non-Fiction', 'Science Fiction', 'Fantasy', 'Biography', 'History', 'Children', 'Mystery', 'Romance', 'Horror'];

        foreach ($categories as $category) {
            Category::updateOrCreate(['name' => $category]);
        }

        for ($i = 1; $i <= 30; $i++) {
            $bookstore = Bookstore::updateOrCreate(
                [
                    'name' => "Bookstore $i",
                    'address' => "Address $i",
                    'phone_number' => "123456789$i",
                    'email' => "email$i@gmail.com",
                    'avatar' => "https://api.dicebear.com/7.x/micah/png?seed=Bookstore$i",
                    'businessmantor_id' => 2,
                    'website' => "www.bookstore$i.com",
                ]
            );

            for ($j = 1; $j <= 10; $j++) {
                $book =  Book::updateOrCreate(
                    [
                        'title' => "Book $j of " . $bookstore->name,
                        'author' => "Author $j",
                        'description' => "Description for Book $j of " . $bookstore->name,
                        'publisher' => "Publisher $j",
                        'publication_date' => now()->subDays(rand(1, 1000)),
                        'isbn' => 'ISBN' . rand(1000000000, 9999999999),
                        'price' => rand(10, 100),
                        'stock_quantity' => rand(1, 50),
                        'bookstore_id' => $bookstore->id,
                        'cover_image' => "https://picsum.photos/seed/$j/200/300",
                        'sales_count' => rand(0, 500)
                    ]
                );

                $categoryIds = Category::inRandomOrder()->take(rand(1, 3))->pluck('id');
                $book->categories()->sync($categoryIds);

                $numReviews = rand(0, 8);
                $userIds = User::where('role_id', 3)->inRandomOrder()->limit($numReviews)->pluck('id');

                foreach ($userIds as $userId) {
                    $book->reviews()->updateOrCreate(
                        [
                            'user_id' => $userId,
                            'rating' => rand(1, 5),
                            'comment' => "This is a review comment for " . $book->title,
                        ]
                    );
                }
            }

        }
    }
}
