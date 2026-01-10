<?php
# 3. composer dump-autoload                     => 클래스맵에 생성된 클래스 추가
# vendor > composer > autoload_classmap.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        # 2.
        $this->call([
            PostTableSeeder::class,
        ]);
    }
}
