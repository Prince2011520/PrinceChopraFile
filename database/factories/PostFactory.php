<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        
        $tags = $this->faker->randomElements($array = array ('Nature','Tech','Sports'));
        return [
            'title' => $this->faker->word(),
            'description' => $this->faker->realText(),
            'author_id' => User::all()->random()->id,
            'category' =>Category::all()->random()->id,
            'image' => $this->faker->image(public_path('uploads/images'), 640, 480, null, false,true),
            'tags' => serialize($tags)
        ];
    }
}
