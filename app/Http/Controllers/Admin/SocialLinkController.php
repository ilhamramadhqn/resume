<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SocialLinkRequest;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.resources.index', [
            'title' => 'Social Links', 'routeBase' => 'admin.social-links',
            'items' => SocialLink::orderBy('sort_order')->paginate(15),
            'columns' => ['platform' => 'Platform', 'label' => 'Label', 'url' => 'URL', 'is_published' => 'Published'],
            'sortResource' => 'social-links',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return $this->form(new SocialLink(['sort_order' => (int) SocialLink::max('sort_order') + 1]));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SocialLinkRequest $request): RedirectResponse
    {
        SocialLink::create($request->validated());

        return redirect()->route('admin.social-links.index')->with('success', 'Social link berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(SocialLink $socialLink): View
    {
        return $this->form($socialLink);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SocialLinkRequest $request, SocialLink $socialLink): RedirectResponse
    {
        $socialLink->update($request->validated());

        return redirect()->route('admin.social-links.index')->with('success', 'Social link berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        $socialLink->delete();

        return back()->with('success', 'Social link berhasil dihapus.');
    }

    private function form(SocialLink $model): View
    {
        return view('admin.resources.form', [
            'title' => 'Social Link', 'routeBase' => 'admin.social-links', 'model' => $model,
            'fields' => [
                ['name' => 'platform', 'label' => 'Platform', 'required' => true],
                ['name' => 'label', 'label' => 'Label', 'required' => true],
                ['name' => 'url', 'label' => 'URL', 'type' => 'url', 'required' => true, 'wide' => true],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0, 'required' => true],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
            ],
        ]);
    }
}
