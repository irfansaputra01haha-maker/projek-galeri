<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('settings')) {
            Schema::table('settings', function (Blueprint $t) {
                foreach (['tagline', 'hero_title', 'logo', 'hero_image', 'phone', 'email', 'instagram', 'facebook', 'youtube'] as $col) {
                    if (! Schema::hasColumn('settings', $col)) $t->string($col)->nullable();
                }
                foreach (['hero_subtitle', 'address', 'maps_embed'] as $col) {
                    if (! Schema::hasColumn('settings', $col)) $t->text($col)->nullable();
                }
                if (! Schema::hasColumn('settings', 'school_name')) $t->string('school_name')->default('SMK TI DWIGUNA');
                if (! Schema::hasColumn('settings', 'watermark_enabled')) $t->boolean('watermark_enabled')->default(false);
                if (! Schema::hasColumn('settings', 'created_at')) $t->timestamps();
            });

            return;
        }

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('school_name')->default('SMK TI DWIGUNA');
            $t->string('tagline')->nullable();
            $t->string('hero_title')->nullable();
            $t->text('hero_subtitle')->nullable();
            $t->string('logo')->nullable();
            $t->string('hero_image')->nullable();
            $t->text('address')->nullable();
            $t->string('phone')->nullable();
            $t->string('email')->nullable();
            $t->string('instagram')->nullable();
            $t->string('facebook')->nullable();
            $t->string('youtube')->nullable();
            $t->text('maps_embed')->nullable();
            $t->boolean('watermark_enabled')->default(false);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
