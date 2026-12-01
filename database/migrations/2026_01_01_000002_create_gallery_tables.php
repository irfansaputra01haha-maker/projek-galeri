<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 80)->unique();
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $t) {
            $t->id();
            $t->string('name', 20)->unique();
            $t->boolean('is_active')->default(false);
            $t->timestamps();
        });

        Schema::create('albums', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->foreignId('academic_year_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 150);
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->date('event_date');
            $t->string('location', 150)->nullable();
            $t->string('photographer', 150)->nullable();
            $t->string('tags')->nullable();
            $t->unsignedBigInteger('cover_photo_id')->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamps();
            $t->index(['is_published', 'event_date']);
        });

        Schema::create('photos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('album_id')->constrained()->cascadeOnDelete();
            $t->string('file_path');
            $t->string('thumbnail_path');
            $t->string('caption')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
            $t->index(['album_id', 'sort_order']);
        });

        Schema::create('videos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 150);
            $t->string('youtube_url');
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('school_name', 150);
            $t->string('tagline', 200)->nullable();
            $t->string('logo')->nullable();
            $t->string('banner')->nullable();
            $t->string('address')->nullable();
            $t->string('phone', 50)->nullable();
            $t->string('email', 150)->nullable();
            $t->string('instagram')->nullable();
            $t->string('facebook')->nullable();
            $t->string('youtube')->nullable();
            $t->boolean('watermark_enabled')->default(false);
            $t->boolean('allow_download')->default(true);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'videos', 'photos', 'albums', 'academic_years', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
