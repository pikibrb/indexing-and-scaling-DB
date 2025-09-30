<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $total = 500000;
        $batch = 5000;           
        $loops = $total / $batch;

        for ($i = 0; $i < $loops; $i++) {
            Post::factory()->count($batch)->create();
        }
    }
}
