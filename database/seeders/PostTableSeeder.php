<?php
# 1. php artisan make:seeder PostTableSeeder    => 씨더 클래스 생성
# database > seeders > DatabaseSeeder.php
# 4. php artisan db:seed                        => 더미 데이터 입력

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker; # https://fakerphp.github.io

class PostTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // DB::table('posts')->insert([
        //     'subject' => '첫번째 시딩 제목입니다',
        //     'content' => '본문입니다.'
        // ]);

        $faker = Faker::create();
        foreach(range(1, 100) as $index) {
            DB::table('posts')->insert([
                'subject' => $faker->sentence(5),
                'content' => $faker->paragraph(4),
                'email' => $faker->email()
            ]);
        }
    }
}
