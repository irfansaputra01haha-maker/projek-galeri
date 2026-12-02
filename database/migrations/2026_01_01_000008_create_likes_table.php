<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('likes')) {
            return;
        }

        Schema::create('likes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('album_id')->constrained()->cascadeOnDelete();
            $t->string('visitor_hash', 64);
            $t->timestamps();
            $t->unique(['album_id', 'visitor_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};
