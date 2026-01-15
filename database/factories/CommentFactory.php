<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\VideoPost;
use App\Models\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class CommentFactory extends Factory
{
    public function definition(): array
    {
        $commentables = [
            News::class,
            VideoPost::class,
            Comment::class,
        ];

        $type = fake()->randomElement($commentables);

        return [
            'text' => fake()->paragraph(),
            'user_id' => \App\Models\User::factory(),
            'commentable_id' => $type::inRandomOrder()->first()?->id ?? $type::factory(),
            'commentable_type' => $type,
        ];
    }
}
