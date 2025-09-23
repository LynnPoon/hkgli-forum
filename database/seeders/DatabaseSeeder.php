<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // default user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password')
        ]);

        User::factory(19)->create();

        $this->call([
            HkgliforumSeeder::class
        ]);
        
        $this->call([
            CategorySeeder::class
        ]);

        $this->call([
            CommentSeeder::class
        ]);

        $this->call([
            ForumuserlikeSeeder::class
        ]);

        $this->call([
            CommentuserlikeSeeder::class
        ]);

        $this->call([
            FriendSeeder::class
        ]);
    }
}
