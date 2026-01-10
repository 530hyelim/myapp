<?php
# php artisan make:migration create_posts_table --create=posts
# php artisan migrate
# php artisan migrate:rollback
# php artisan migrate:refresh [--seed]  => 롤백후 다시 마이그레이션 (드롭 후 재생성 / 기존데이터 삭제)

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->text('content');
            $table->string('email', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
