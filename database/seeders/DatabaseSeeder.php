<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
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

        foreach ($users as $u) {
            User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'first_name' => $u['first_name'],
                    'last_name' => $u['last_name'],
                    'phone' => $u['phone'],
                    'role_id' => $u['role_id'],
                    'password' => $u['password']
                ]
            );
        }
    }
}
