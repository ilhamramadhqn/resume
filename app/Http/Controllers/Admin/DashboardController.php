<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'Experiences' => Experience::count(),
                'Education' => Education::count(),
                'Skills' => Skill::count(),
                'Certificates' => Certificate::count(),
                'Portfolio' => Project::count(),
            ],
            'projects' => Project::latest()->take(5)->get(),
        ]);
    }
}
