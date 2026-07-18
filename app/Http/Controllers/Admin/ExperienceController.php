<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExperienceRequest;
use App\Models\Experience;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.resources.index', [
            'title' => 'Experience', 'routeBase' => 'admin.experiences',
            'items' => Experience::orderBy('sort_order')->orderByDesc('start_date')->paginate(15),
            'columns' => ['company' => 'Company', 'position' => 'Position', 'employment_type' => 'Type', 'start_date' => 'Start Date', 'end_label' => 'End Date', 'is_published' => 'Published'],
            'sortResource' => 'experiences',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return $this->form(new Experience(['sort_order' => (int) Experience::max('sort_order') + 1]));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ExperienceRequest $request): RedirectResponse
    {
        Experience::create($request->validated());

        return redirect()->route('admin.experiences.index')->with('success', 'Experience berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Experience $experience): View
    {
        return $this->form($experience);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ExperienceRequest $request, Experience $experience): RedirectResponse
    {
        $experience->update($request->validated());

        return redirect()->route('admin.experiences.index')->with('success', 'Experience berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Experience $experience): RedirectResponse
    {
        $experience->delete();

        return back()->with('success', 'Experience berhasil dihapus.');
    }

    private function form(Experience $model): View
    {
        return view('admin.resources.form', [
            'title' => 'Experience', 'routeBase' => 'admin.experiences', 'model' => $model,
            'fields' => [
                ['name' => 'company', 'label' => 'Company', 'required' => true],
                ['name' => 'position', 'label' => 'Position', 'required' => true],
                ['name' => 'location', 'label' => 'Location'],
                ['name' => 'employment_type', 'label' => 'Experience Type', 'type' => 'select', 'required' => true, 'options' => [
                    'Full-time' => 'Full-time employment',
                    'Part-time' => 'Part-time employment',
                    'Contract' => 'Contract',
                    'Freelance' => 'Freelance',
                    'Internship' => 'Internship',
                ]],
                ['name' => 'start_date', 'label' => 'Start Date', 'type' => 'date', 'required' => true],
                ['name' => 'end_date', 'label' => 'End Date', 'type' => 'date'],
                ['name' => 'is_current', 'label' => 'Present / currently working here', 'type' => 'checkbox', 'class' => 'sm:col-start-2'],
                ['name' => 'description', 'label' => 'Responsibilities (one per line)', 'type' => 'textarea', 'required' => true, 'wide' => true],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0, 'required' => true],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
            ],
        ]);
    }
}
