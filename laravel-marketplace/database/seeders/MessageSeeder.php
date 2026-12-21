<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Message;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Message::factory()->count(100)
        ->state(
            function () {
                $dateTime = fake()->dateTimeBetween('-1 year', 'now');

                return [
                    'created_at' => $dateTime,
                    'updated_at' => $dateTime,
                ];
            }
        )
        ->create();
    }
}
