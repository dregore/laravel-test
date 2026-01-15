<?php

namespace Database\Factories;

use App\Models\VideoPost;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class VideoPostFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = VideoPost::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(5); // Generate a random sentence for the title

        return [
            'title' => $title,
            'description' => $this->faker->paragraphs(3, true), // Multiple paragraphs as a string
        ];
    }
}
