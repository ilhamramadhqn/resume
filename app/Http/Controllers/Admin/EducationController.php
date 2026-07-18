<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\EducationRequest;
use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.resources.index', [
            'title' => 'Education', 'routeBase' => 'admin.educations',
            'items' => Education::orderBy('sort_order')->orderByDesc('start_year')->paginate(15),
            'columns' => ['institution' => 'Institution', 'degree' => 'Degree', 'start_year' => 'Start', 'end_year' => 'End'],
            'sortResource' => 'educations',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return $this->form(new Education(['sort_order' => (int) Education::max('sort_order') + 1]));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EducationRequest $request): RedirectResponse
    {
        Education::create($request->validated());

        return redirect()->route('admin.educations.index')->with('success', 'Education berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Education $education): View
    {
        return $this->form($education);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EducationRequest $request, Education $education): RedirectResponse
    {
        $education->update($request->validated());

        return redirect()->route('admin.educations.index')->with('success', 'Education berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education): RedirectResponse
    {
        $education->delete();

        return back()->with('success', 'Education berhasil dihapus.');
    }

    private function form(Education $model): View
    {
        return view('admin.resources.form', [
            'title' => 'Education', 'routeBase' => 'admin.educations', 'model' => $model,
            'fields' => [
                ['name' => 'institution', 'label' => 'Institution', 'required' => true],
                ['name' => 'degree', 'label' => 'Degree', 'required' => true],
                ['name' => 'field_of_study', 'label' => 'Field of Study'],
                ['name' => 'location', 'label' => 'Location'],
                ['name' => 'start_year', 'label' => 'Start Year', 'type' => 'number', 'required' => true],
                ['name' => 'end_year', 'label' => 'End Year', 'type' => 'number'],
                ['name' => 'gpa', 'label' => 'GPA', 'type' => 'number', 'step' => '0.01'],
                ['name' => 'coursework', 'label' => 'Coursework (comma separated)', 'wide' => true],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0, 'required' => true],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
            ],
        ]);
    }
}
