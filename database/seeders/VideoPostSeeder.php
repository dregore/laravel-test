<?php

namespace Database\Seeders;

use App\Models\VideoPost;
use Illuminate\Database\Seeder;

class VideoPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Create 50 random posts
        VideoPost::factory(50)->create();
    }
}
