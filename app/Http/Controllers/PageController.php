<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', $this->common() + [
            'featuredProjects' => Project::published()->where('is_featured', true)->with('images')->orderBy('sort_order')->take(3)->get(),
            'latestExperiences' => Experience::published()->orderBy('sort_order')->take(3)->get(),
            'skillGroups' => Skill::published()->orderBy('sort_order')->get()->groupBy('category'),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', $this->common() + [
            'experiences' => Experience::published()->orderBy('sort_order')->get(),
            'educations' => Education::published()->orderBy('sort_order')->get(),
        ]);
    }

    public function experience(): View
    {
        $experiences = Experience::published()->orderBy('sort_order')->get();
        $internshipCount = $experiences
            ->filter(fn (Experience $experience) => strcasecmp((string) $experience->employment_type, 'Internship') === 0)
            ->count();

        return view('pages.experience', $this->common() + [
            'experiences' => $experiences,
            'experienceStats' => [
                'total' => $experiences->count(),
                'professional' => $experiences->count() - $internshipCount,
                'internships' => $internshipCount,
                'current' => $experiences->where('is_current', true)->count(),
            ],
        ]);
    }

    public function portfolio(): View
    {
        return view('pages.portfolio.index', $this->common() + [
            'projects' => Project::published()->with('images')->orderBy('sort_order')->paginate(9),
        ]);
    }

    public function project(Project $project): View
    {
        abort_unless($project->is_published || auth()->user()?->is_admin, 404);

        return view('pages.portfolio.show', $this->common() + [
            'project' => $project->load('images'),
            'relatedProjects' => Project::published()->whereKeyNot($project->id)->orderBy('sort_order')->take(2)->get(),
        ]);
    }

    public function skills(): View
    {
        return view('pages.skills', $this->common() + [
            'skillGroups' => Skill::published()->orderBy('sort_order')->get()->groupBy('category'),
        ]);
    }

    public function certificates(): View
    {
        return view('pages.certificates', $this->common() + [
            'certificates' => Certificate::published()->orderBy('sort_order')->get(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', $this->common());
    }

    private function common(): array
    {
        return [
            'profile' => Profile::query()->first(),
            'socialLinks' => SocialLink::query()->where('is_published', true)->orderBy('sort_order')->get(),
        ];
    }
}
