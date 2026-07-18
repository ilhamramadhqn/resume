<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkillRequest;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.resources.index', [
            'title' => 'Skills', 'routeBase' => 'admin.skills',
            'items' => Skill::orderBy('sort_order')->orderBy('name')->paginate(20),
            'columns' => ['name' => 'Skill', 'category' => 'Category', 'level' => 'Level', 'is_published' => 'Published'],
            'sortResource' => 'skills',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return $this->form(new Skill(['sort_order' => (int) Skill::max('sort_order') + 1]));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SkillRequest $request): RedirectResponse
    {
        Skill::create($request->validated());

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Skill $skill): View
    {
        return $this->form($skill);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SkillRequest $request, Skill $skill): RedirectResponse
    {
        $skill->update($request->validated());

        return redirect()->route('admin.skills.index')->with('success', 'Skill berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return back()->with('success', 'Skill berhasil dihapus.');
    }

    private function form(Skill $model): View
    {
        return view('admin.resources.form', [
            'title' => 'Skill', 'routeBase' => 'admin.skills', 'model' => $model,
            'fields' => [
                ['name' => 'name', 'label' => 'Skill Name', 'required' => true],
                ['name' => 'category', 'label' => 'Category', 'type' => 'select', 'required' => true, 'options' => [
                    'programming_language' => 'Programming Language', 'framework' => 'Framework', 'database' => 'Database', 'tool' => 'Tools',
                ]],
                ['name' => 'level', 'label' => 'Level'],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0, 'required' => true],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
            ],
        ]);
    }
}
