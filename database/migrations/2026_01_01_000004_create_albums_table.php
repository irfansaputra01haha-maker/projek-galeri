<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('albums')) {
            // Database lama: tambahkan hanya kolom yang belum ada.
            Schema::table('albums', function (Blueprint $t) {
                if (! Schema::hasColumn('albums', 'category_id')) $t->unsignedBigInteger('category_id')->nullable();
                if (! Schema::hasColumn('albums', 'academic_year_id')) $t->unsignedBigInteger('academic_year_id')->nullable();
                if (! Schema::hasColumn('albums', 'user_id')) $t->unsignedBigInteger('user_id')->nullable();
                if (! Schema::hasColumn('albums', 'slug')) $t->string('slug')->nullable();
                if (! Schema::hasColumn('albums', 'description')) $t->text('description')->nullable();
                if (! Schema::hasColumn('albums', 'event_date')) $t->date('event_date')->nullable();
                if (! Schema::hasColumn('albums', 'location')) $t->string('location')->nullable();
                if (! Schema::hasColumn('albums', 'photographer')) $t->string('photographer')->nullable();
                if (! Schema::hasColumn('albums', 'cover_image')) $t->string('cover_image')->nullable();
                if (! Schema::hasColumn('albums', 'is_published')) $t->boolean('is_published')->default(false);
            });

            return;
        }

        Schema::create('albums', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('academic_year_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->date('event_date')->nullable();
            $t->string('location')->nullable();
            $t->string('photographer')->nullable();
            $t->string('cover_image')->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamps();
            $t->index(['is_published', 'event_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('albums');
    }
};
