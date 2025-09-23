<?php

namespace Database\Seeders;

use App\Models\Hkgliforum;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HkgliforumSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Hkgliforum::factory()->count(100)->create();
    }
}
