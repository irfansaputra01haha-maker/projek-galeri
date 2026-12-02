<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', ['setting' => Setting::current()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:200'],
            'hero_title' => ['nullable', 'string', 'max:150'],
            'hero_subtitle' => ['nullable', 'string', 'max:400'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:150'],
            'instagram' => ['nullable', 'url', 'max:255'],
            'facebook' => ['nullable', 'url', 'max:255'],
            'youtube' => ['nullable', 'url', 'max:255'],
            'maps_embed' => ['nullable', 'string', 'max:2000'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'hero_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
        ]);

        $data['watermark_enabled'] = $request->boolean('watermark_enabled');
        $data['maps_embed'] = $this->normalizeMapsEmbed($data['maps_embed'] ?? null);
        $setting = Setting::query()->first() ?? new Setting();

        foreach (['logo', 'hero_image'] as $field) {
            if ($request->hasFile($field)) {
                if ($setting->{$field}) {
                    Storage::disk('public')->delete($setting->{$field});
                }
                $data[$field] = $request->file($field)->store('settings', 'public');
            } else {
                unset($data[$field]);
            }
        }

        $setting->fill($data)->save();

        return back()->with('success', 'Pengaturan disimpan.');
    }

    /**
     * Terima kode <iframe> atau URL embed, simpan hanya URL embed Google Maps yang valid.
     */
    private function normalizeMapsEmbed(?string $input): ?string
    {
        $input = trim((string) $input);

        if ($input === '') {
            return null;
        }

        if (preg_match('~src=["\']([^"\']+)["\']~i', $input, $m)) {
            $input = html_entity_decode($m[1]);
        }

        if (! preg_match('~^https://(www\.google\.com/maps/embed|maps\.google\.com/maps)[/?]~i', $input)) {
            throw ValidationException::withMessages([
                'maps_embed' => 'Gunakan kode "Sematkan peta" dari Google Maps (Bagikan > Sematkan peta > Salin HTML), bukan tautan pendek.',
            ]);
        }

        return $input;
    }
}
