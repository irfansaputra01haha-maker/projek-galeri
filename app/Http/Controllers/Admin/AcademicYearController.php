<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    public function index()
    {
        return view('admin.simple', [
            'title' => 'Tahun ajaran',
            'base' => 'admin.academic-years',
            'items' => AcademicYear::withCount('albums')->orderByDesc('name')->get(),
            'countLabel' => 'album',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:20', 'unique:academic_years,name']]);
        AcademicYear::create($data);

        return back()->with('success', 'Tahun ajaran ditambahkan.');
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20', Rule::unique('academic_years', 'name')->ignore($academicYear->id)],
        ]);
        $academicYear->update($data);

        return back()->with('success', 'Tahun ajaran disimpan.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();

        return back()->with('success', 'Tahun ajaran dihapus.');
    }
}
