<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::insert([
            [
                'name' => 'Конференц-зал "Премьер"',
                'description' => 'Просторный зал с современным оборудованием',
                'type' => 'Аудитория',
                'capacity' => 100,
                'price_per_hour' => 5000.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Коворкинг "Старт"',
                'description' => 'Открытое пространство для небольших встреч',
                'type' => 'Коворкинг',
                'capacity' => 20,
                'price_per_hour' => 1500.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Кинозал "Премьера"',
                'description' => 'Зал с большим экраном и объемным звуком',
                'type' => 'Кинозал',
                'capacity' => 150,
                'price_per_hour' => 8000.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}