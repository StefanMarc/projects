<?php

namespace Database\Factories;

use App\Models\Bid;
use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Ad;
use App\Models\User;

/**
 * @extends Factory<Bid>
 */
class BidFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ad = Ad::inRandomOrder()->first();
        return [
            'ad_id' => $ad->id,
            'amount' => $this->faker->randomFloat(2, 1, $ad->price),
            'user_id' => User::inRandomOrder()->first()->id,
        ];
    }
}
