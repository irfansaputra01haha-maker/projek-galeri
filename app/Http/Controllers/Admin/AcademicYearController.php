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
        $years = AcademicYear::withCount('albums')->orderByDesc('name')->get();

        return view('admin.academic-years.index', compact('years'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:20', 'unique:academic_years,name']]);
        AcademicYear::create($data + ['is_active' => $request->boolean('is_active')]);

        return back()->with('success', 'Tahun ajaran ditambahkan.');
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20', Rule::unique('academic_years', 'name')->ignore($academicYear->id)],
        ]);
        $academicYear->update($data + ['is_active' => $request->boolean('is_active')]);

        return back()->with('success', 'Tahun ajaran diperbarui.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();

        return back()->with('success', 'Tahun ajaran dihapus.');
    }
}
