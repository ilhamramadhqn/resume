<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ResumeDownloadController extends Controller
{
    public function __invoke(): BinaryFileResponse
    {
        $path = Setting::value('resume_pdf_path');
        abort_unless($path && Storage::disk('public')->exists($path), 404, 'Resume PDF belum tersedia.');

        return response()->download(Storage::disk('public')->path($path), 'CV-Ilham-Ramadhan.pdf');
    }
}
