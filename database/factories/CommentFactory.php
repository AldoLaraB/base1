<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'post_id' => Post::factory(),
            'user_id' => User::factory(),
            'content' => fake()->sentence(12),
            'is_approved' => true,
        ];
    }

    public function unapproved(): static
    {
        return $this->state(fn (): array => [
            'is_approved' => false,
        ]);
    }
}
