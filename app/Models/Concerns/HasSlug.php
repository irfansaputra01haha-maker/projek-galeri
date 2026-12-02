<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    /** Kolom sumber slug (default: title). Override di model bila perlu. */
    public function slugSource(): string
    {
        return 'title';
    }

    public static function bootHasSlug(): void
    {
        static::saving(function ($model) {
            if (! empty($model->slug)) {
                return;
            }

            $base = Str::slug($model->{$model->slugSource()}) ?: Str::lower(Str::random(6));
            $slug = $base;
            $i = 2;

            while (static::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i++;
            }

            $model->slug = $slug;
        });
    }
}
