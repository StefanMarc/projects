<?php

namespace Database\Factories;

use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\User;
use App\Models\Ad;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'content' => $this->faker->paragraphs(2, true),
            'user_id' => User::inRandomOrder()->first()->id,
            'ad_id' => Ad::inRandomOrder()->first()->id,
        ];
    }
}
