<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('videos')) {
            Schema::table('videos', function (Blueprint $t) {
                if (! Schema::hasColumn('videos', 'category_id')) $t->unsignedBigInteger('category_id')->nullable();
                if (! Schema::hasColumn('videos', 'description')) $t->text('description')->nullable();
            });

            return;
        }

        Schema::create('videos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->string('youtube_url');
            $t->text('description')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
