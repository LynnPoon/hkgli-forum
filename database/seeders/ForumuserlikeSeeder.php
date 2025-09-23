<?php

namespace Database\Seeders;

use App\Models\Forumuserlike;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ForumuserlikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Forumuserlike::factory()->count(1000)->create();
    }
}
