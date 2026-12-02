<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('photos')) {
            Schema::table('photos', function (Blueprint $t) {
                if (! Schema::hasColumn('photos', 'thumbnail_path')) $t->string('thumbnail_path')->nullable();
                if (! Schema::hasColumn('photos', 'caption')) $t->string('caption')->nullable();
                if (! Schema::hasColumn('photos', 'sort_order')) $t->unsignedInteger('sort_order')->default(0);
            });

            return;
        }

        Schema::create('photos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('album_id')->constrained()->cascadeOnDelete();
            $t->string('file_path');
            $t->string('thumbnail_path');
            $t->string('caption')->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
