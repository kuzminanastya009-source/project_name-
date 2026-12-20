<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // дз 4: автор — случайный существующий пользователь (если пользователей нет — без автора)
        $user = \App\Models\User::inRandomOrder()->first();

        return [
            //привязка к случайной сущ статье
            'article_id' => \App\Models\Article::inRandomOrder()->first()->id ?? \App\Models\Article::factory(),
        'user_id' => $user?->id,
        'author' => $user?->name ?? $this->faker->name(),
        'content' => $this->faker->paragraph(2),
        // лаба 9: примерно 70% фейковых комментариев уже одобрены, остальные ждут модерации
        'is_approved' => $this->faker->boolean(70),
        ];
    }
}
