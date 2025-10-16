<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserImage;
use App\Models\User;

/*
class UserImageSeeder extends Seeder
{
    public function run(): void
    {
        UserImage::factory()
            ->count(100000)
            ->make()
            ->each(function ($image) {
                $image->user_id = User::inRandomOrder()->first()->id;
                $image->save();
            });
    }
}
*/

class UserImageSeeder extends Seeder
{

    public function run(): void
    {
        $usersIds = User::pluck('id')->toArray();
        $batchSize = 1000;

        for ($i = 0; $i < 100; $i++) {
            $images = [];

            for ($j = 0; $j < $batchSize; $j++) {
                $images[] = [
                    'user_id' => $usersIds[array_rand($usersIds)],
                    'image' => fake()->imageUrl(640, 480, 'people'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            UserImage::insert($images);
        }
    }
}

