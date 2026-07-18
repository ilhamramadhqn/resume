<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectImageRequest;
use App\Http\Requests\SortOrderRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProjectImageController extends Controller
{
    public function index(Project $project): View
    {
        return view('admin.projects.images', ['project' => $project->load('images')]);
    }

    public function store(ProjectImageRequest $request, Project $project): RedirectResponse
    {
        $data = $request->safe()->except('image_path');
        $data['image_path'] = $request->file('image_path')->store('projects/gallery', 'public');
        $project->images()->create($data);

        return back()->with('success', 'Screenshot berhasil ditambahkan.');
    }

    public function destroy(Project $project, ProjectImage $projectImage): RedirectResponse
    {
        abort_unless($projectImage->project_id === $project->id, 404);
        Storage::disk('public')->delete($projectImage->image_path);
        $projectImage->delete();

        return back()->with('success', 'Screenshot berhasil dihapus.');
    }

    public function update(ProjectImageRequest $request, Project $project, ProjectImage $projectImage): RedirectResponse
    {
        abort_unless($projectImage->project_id === $project->id, 404);
        $data = $request->safe()->except('image_path');

        if ($request->hasFile('image_path')) {
            Storage::disk('public')->delete($projectImage->image_path);
            $data['image_path'] = $request->file('image_path')->store('projects/gallery', 'public');
        }

        $projectImage->update($data);

        return back()->with('success', 'Screenshot berhasil diperbarui.');
    }

    public function sortOrder(SortOrderRequest $request, Project $project): JsonResponse
    {
        $items = collect($request->validated('items'));
        $ids = $items->pluck('id');

        if ($project->images()->whereKey($ids)->count() !== $ids->count()) {
            throw ValidationException::withMessages(['items' => 'One or more gallery items are invalid.']);
        }

        DB::transaction(function () use ($items, $project): void {
            $items->each(fn (array $item) => ProjectImage::query()
                ->where('project_id', $project->id)
                ->whereKey($item['id'])
                ->update(['sort_order' => $item['sort_order']]));
        });

        return response()->json(['message' => 'Gallery order saved.']);
    }
}
