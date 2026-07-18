<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResumeRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function edit(): View
    {
        return view('admin.resume.edit', ['resumePath' => Setting::value('resume_pdf_path')]);
    }

    public function update(ResumeRequest $request): RedirectResponse
    {
        $oldPath = Setting::value('resume_pdf_path');
        $path = $request->file('resume_pdf')->storeAs('resume', 'ilham-ramadhan-cv.pdf', 'public');

        if ($oldPath && $oldPath !== $path) {
            Storage::disk('public')->delete($oldPath);
        }
        Setting::put('resume_pdf_path', $path, 'file', 'resume');

        return back()->with('success', 'Resume PDF berhasil diperbarui.');
    }
}
