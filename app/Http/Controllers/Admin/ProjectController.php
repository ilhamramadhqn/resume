<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.projects.index', ['projects' => Project::withCount('images')->orderBy('sort_order')->paginate(15)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.projects.form', ['project' => new Project(['sort_order' => (int) Project::max('sort_order') + 1])]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProjectRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('thumbnail_path');
        $data['slug'] = $this->uniqueSlug($data['name']);
        if ($request->hasFile('thumbnail_path')) {
            $data['thumbnail_path'] = $request->file('thumbnail_path')->store('projects/thumbnails', 'public');
        }
        $project = Project::create($data);

        return redirect()->route('admin.projects.images.index', $project)->with('success', 'Project dibuat. Tambahkan gallery screenshot di sini.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Project $project): View
    {
        return view('admin.projects.form', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->safe()->except('thumbnail_path');
        if ($project->name !== $data['name']) {
            $data['slug'] = $this->uniqueSlug($data['name'], $project->id);
        }
        if ($request->hasFile('thumbnail_path')) {
            if ($project->thumbnail_path) {
                Storage::disk('public')->delete($project->thumbnail_path);
            }
            $data['thumbnail_path'] = $request->file('thumbnail_path')->store('projects/thumbnails', 'public');
        }
        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project): RedirectResponse
    {
        if ($project->thumbnail_path) {
            Storage::disk('public')->delete($project->thumbnail_path);
        }
        Storage::disk('public')->delete($project->images->pluck('image_path')->all());
        $project->delete();

        return back()->with('success', 'Project berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'project';
        $slug = $base;
        $counter = 2;
        while (Project::where('slug', $slug)->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
