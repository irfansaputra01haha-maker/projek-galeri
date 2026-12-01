<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use App\Models\Video;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $scope = fn () => Album::query()
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('user_id', $user->id));

        $stats = [
            'Total Album' => $scope()->count(),
            'Album Terbit' => $scope()->where('is_published', true)->count(),
            'Album Draft' => $scope()->where('is_published', false)->count(),
            'Total Foto' => Photo::whereIn('album_id', $scope()->select('id'))->count(),
        ];
        if ($user->isSuperAdmin()) {
            $stats['Video'] = Video::count();
        }

        $recent = $scope()->with(['category', 'coverPhoto'])->withCount('photos')->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
