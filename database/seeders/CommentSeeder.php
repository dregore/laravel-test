<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\VideoPost;
use App\Models\News;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Comment::factory(20)->create([
            'commentable_type' => fake()->randomElement([VideoPost::class, News::class]),
        ]);

        Comment::factory(550)->create();
    }
}
