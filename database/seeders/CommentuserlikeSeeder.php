<?php

namespace Database\Seeders;

use App\Models\Commentuserlike;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentuserlikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Commentuserlike::factory()->count(5000)->create();
    }
}
