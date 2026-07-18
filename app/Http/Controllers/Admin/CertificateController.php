<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CertificateRequest;
use App\Models\Certificate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.resources.index', [
            'title' => 'Certificates', 'routeBase' => 'admin.certificates',
            'items' => Certificate::orderBy('sort_order')->paginate(15),
            'columns' => ['name' => 'Certificate', 'issuer' => 'Issuer', 'issued_at' => 'Issued', 'is_published' => 'Published'],
            'sortResource' => 'certificates',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return $this->form(new Certificate(['sort_order' => (int) Certificate::max('sort_order') + 1]));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CertificateRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image_path');
        if ($request->hasFile('image_path')) {
            $data['image_path'] = $request->file('image_path')->store('certificates', 'public');
        }
        Certificate::create($data);

        return redirect()->route('admin.certificates.index')->with('success', 'Certificate berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(Certificate $certificate): View
    {
        return $this->form($certificate);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CertificateRequest $request, Certificate $certificate): RedirectResponse
    {
        $data = $request->safe()->except('image_path');
        if ($request->hasFile('image_path')) {
            if ($certificate->image_path) {
                Storage::disk('public')->delete($certificate->image_path);
            }
            $data['image_path'] = $request->file('image_path')->store('certificates', 'public');
        }
        $certificate->update($data);

        return redirect()->route('admin.certificates.index')->with('success', 'Certificate berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Certificate $certificate): RedirectResponse
    {
        if ($certificate->image_path) {
            Storage::disk('public')->delete($certificate->image_path);
        }
        $certificate->delete();

        return back()->with('success', 'Certificate berhasil dihapus.');
    }

    private function form(Certificate $model): View
    {
        return view('admin.resources.form', [
            'title' => 'Certificate', 'routeBase' => 'admin.certificates', 'model' => $model,
            'fields' => [
                ['name' => 'name', 'label' => 'Certificate Name', 'required' => true, 'wide' => true],
                ['name' => 'issuer', 'label' => 'Issuer'],
                ['name' => 'issued_at', 'label' => 'Issue Date', 'type' => 'date'],
                ['name' => 'credential_url', 'label' => 'Credential URL', 'type' => 'url', 'wide' => true],
                [
                    'name' => 'image_path',
                    'label' => 'Certificate Image',
                    'type' => 'file',
                    'accept' => 'image/*',
                    'wide' => true,
                    'crop' => ['aspect' => 1.6, 'width' => 1600, 'height' => 1000, 'title' => 'Crop certificate image'],
                ],
                ['name' => 'sort_order', 'label' => 'Sort Order', 'type' => 'number', 'default' => 0, 'required' => true],
                ['name' => 'is_published', 'label' => 'Published', 'type' => 'checkbox', 'default' => true],
            ],
        ]);
    }
}
