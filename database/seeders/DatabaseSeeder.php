<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(['email' => env('ADMIN_EMAIL', 'ilhamramadhqn@gmail.com')], [
            'name' => 'Ilham Ramadhan',
            'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe123!')),
            'is_admin' => true,
        ]);

        Profile::query()->updateOrCreate(['email' => 'ilhamramadhqn@gmail.com'], [
            'full_name' => 'Ilham Ramadhan',
            'job_title' => 'IT Developer & Full-Stack Developer',
            'summary' => 'Information Systems graduate and Informatics alumnus with hands-on experience building full-stack web applications, enterprise systems, and responsive digital products.',
            'about' => 'I am an Information Systems graduate from Institut Digital Ekonomi LPKIA (GPA 3.59) and an Informatics graduate from Institut Teknologi Nasional Bandung (GPA 3.52). I enjoy learning new things, taking on technical challenges, and collaborating with teams to solve real business problems. My professional focus is programming, application development, system architecture, and dependable project delivery.',
            'phone' => '+62 898 8401 498',
            'location' => 'Kabupaten Bandung, Indonesia',
            'seo_description' => 'Portfolio of Ilham Ramadhan, an IT Developer and Full-Stack Developer based in Bandung, Indonesia.',
            'available_for_work' => true,
        ]);

        $experiences = [
            [
                'company' => 'PT. Hardan Teknologi Integra', 'location' => 'Bandung, Indonesia', 'position' => 'IT Developer', 'employment_type' => 'Full-time',
                'start_date' => '2023-09-01', 'end_date' => null, 'is_current' => true, 'sort_order' => 1,
                'description' => [
                    'Develop and maintain full-stack web applications for shipping management, shipbuilding management, and cooperative systems using CodeIgniter.',
                    'Design and implement end-to-end modules based on client business requirements, from database design to frontend delivery.',
                    'Translate client customization requests into scalable technical solutions and propose system improvements.',
                    'Perform bug fixing, debugging, performance optimization, estimation, planning, quality testing, deployment, and production maintenance.',
                ],
            ],
            [
                'company' => 'CV. Tirta Haderi', 'location' => 'Bandung, Indonesia', 'position' => 'Full-Stack Developer', 'employment_type' => 'Part-time',
                'start_date' => '2022-01-01', 'end_date' => '2023-02-01', 'is_current' => false, 'sort_order' => 2,
                'description' => [
                    'Developed a blog feature with dynamic site rendering to improve web performance.',
                    'Configured frontend reporting and monitoring to improve website quality.',
                    'Created promotional content for social media and e-commerce channels.',
                    'Proposed solutions to identified business problems and coordinated quality testing activities.',
                ],
            ],
            [
                'company' => 'PT Pos Indonesia (Persero)', 'location' => 'Bandung, Indonesia', 'position' => 'Web Platform Engineer', 'employment_type' => 'Internship',
                'start_date' => '2020-02-01', 'end_date' => '2020-04-01', 'is_current' => false, 'sort_order' => 3,
                'description' => [
                    'Entered employee assessment data and reported data-entry error records.',
                    'Assisted with prospective employee assessments.',
                    'Monitored and inspected the company application and proposed corrective improvements.',
                ],
            ],
            [
                'company' => 'Bandung Creative Hub', 'location' => 'Bandung, Indonesia', 'position' => 'Full-Stack Developer', 'employment_type' => 'Internship',
                'start_date' => '2019-09-01', 'end_date' => '2019-11-01', 'is_current' => false, 'sort_order' => 4,
                'description' => [
                    'Helped brainstorm, design, develop, test, deploy, and launch backend features for a scheduling information system across four teams.',
                    'Assisted software testing and maintained SQL stored procedures.',
                    'Wrote technical content for the company website.',
                ],
            ],
        ];
        foreach ($experiences as $experience) {
            Experience::query()->updateOrCreate(['company' => $experience['company'], 'position' => $experience['position']], $experience + ['is_published' => true]);
        }

        $educations = [
            ['institution' => 'Institut Teknologi Nasional', 'location' => 'Bandung, Indonesia', 'degree' => 'Bachelor', 'field_of_study' => 'Informatics', 'start_year' => 2021, 'end_year' => 2024, 'gpa' => 3.52, 'coursework' => ['Algorithms', 'Machine Learning', 'Data Mining', 'Data Science'], 'sort_order' => 1],
            ['institution' => 'Institut Digital Ekonomi LPKIA', 'location' => 'Bandung, Indonesia', 'degree' => 'Diploma', 'field_of_study' => 'Information Systems', 'start_year' => 2017, 'end_year' => 2020, 'gpa' => 3.59, 'coursework' => ['Algorithms', 'Data Structures', 'Clean Code & Design Pattern', 'Object-Oriented Programming', 'Database'], 'sort_order' => 2],
            ['institution' => 'SMA Negeri 1 Majalaya', 'location' => 'Kabupaten Bandung, Indonesia', 'degree' => 'High School', 'field_of_study' => 'Mathematics and Natural Sciences', 'start_year' => 2014, 'end_year' => 2017, 'gpa' => null, 'coursework' => ['Mathematics', 'Physics', 'Chemistry', 'Biology'], 'sort_order' => 3],
        ];
        foreach ($educations as $education) {
            Education::query()->updateOrCreate(['institution' => $education['institution']], $education + ['is_published' => true]);
        }

        $skills = [
            'programming_language' => ['PHP', 'JavaScript', 'HTML', 'CSS'],
            'framework' => ['Laravel', 'CodeIgniter', 'Node.js', 'Express.js'],
            'database' => ['MySQL', 'SQL'],
            'tool' => ['Git', 'Docker', 'Termius', 'Navicat', 'IBM Rational Rose', 'Microsoft Office', 'Adobe', 'CorelDRAW'],
        ];
        $skillOrder = 1;
        foreach ($skills as $category => $names) {
            foreach ($names as $name) {
                Skill::query()->updateOrCreate(['name' => $name, 'category' => $category], [
                    'level' => in_array($name, ['PHP', 'JavaScript', 'HTML', 'CSS']) ? 'Advanced' : null,
                    'sort_order' => $skillOrder++, 'is_published' => true,
                ]);
            }
        }

        $certificates = [
            ['name' => 'TOEFL', 'issuer' => 'English Proficiency Certification'],
            ['name' => 'TOEIC', 'issuer' => 'English Proficiency Certification'],
            ['name' => 'Database Administration Fundamentals', 'issuer' => 'Microsoft'],
            ['name' => 'MikroTik Certified Network Associate (MTCNA)', 'issuer' => 'MikroTik'],
            ['name' => 'Java Programming Fundamentals', 'issuer' => 'Oracle'],
            ['name' => 'Pelatihan Peningkatan Kemampuan Kewirausahaan Pemuda Tingkat Provinsi Jawa Barat', 'issuer' => 'DISPORA Jawa Barat'],
        ];
        foreach ($certificates as $index => $certificate) {
            Certificate::query()->updateOrCreate(['name' => $certificate['name']], $certificate + ['sort_order' => $index + 1, 'is_published' => true]);
        }

        $projects = [
            [
                'name' => 'Company Apps Management & E-commerce', 'slug' => 'company-apps-management-ecommerce', 'company' => 'CV. Arsa Samudra Pratama', 'role' => 'Full-Stack Developer', 'completed_at' => '2025-04-01',
                'short_description' => 'An integrated ERP, PMO, warehouse, finance, and e-commerce ecosystem supporting operations across multiple departments.',
                'description' => [
                    'Designed and developed an integrated ERP system covering item management, stock movements, transfers, returns, stock opname, procurement, and warehouse workflows.',
                    'Implemented finance modules for accounts receivable, accounts payable, invoice management, and financial reporting.',
                    'Built a PMO application for project planning, task tracking, and operational monitoring.',
                    'Developed the Latela e-commerce platform with product, order, payment, and customer management, then handled deployment, maintenance, and database optimization.',
                ],
                'technology_stack' => ['PHP', 'Laravel', 'MySQL', 'JavaScript', 'Tailwind CSS'], 'is_featured' => true, 'sort_order' => 1,
            ],
            [
                'name' => 'Corporate Company Website', 'slug' => 'tirta-haderi-company-website', 'company' => 'CV. Tirta Haderi', 'role' => 'Full-Stack Developer', 'completed_at' => '2022-03-01',
                'short_description' => 'A responsive, content-managed corporate website created to strengthen the company’s digital presence.',
                'description' => [
                    'Designed and developed the corporate website to improve access to company information.',
                    'Implemented responsive interfaces for desktop and mobile devices.',
                    'Built dynamic content management features and managed deployment, maintenance, and ongoing infrastructure improvements.',
                ],
                'technology_stack' => ['PHP', 'MySQL', 'JavaScript', 'HTML', 'CSS'], 'is_featured' => true, 'sort_order' => 2,
            ],
            [
                'name' => 'Majalaya.id Community Website', 'slug' => 'majalaya-community-website', 'company' => 'Majalaya.id', 'role' => 'Front-End Developer', 'completed_at' => '2021-06-01',
                'short_description' => 'A community-focused news and information portal for regional stories, public issues, and local engagement.',
                'description' => [
                    'Collaborated with community members and the development team to build an online news and information portal for the Majalaya region.',
                    'Developed responsive interfaces and article presentation features for accessible content across devices.',
                    'Contributed community-focused features supporting local news, public issues, and regional information sharing.',
                ],
                'technology_stack' => ['JavaScript', 'HTML', 'CSS', 'Responsive Design'], 'is_featured' => true, 'sort_order' => 3,
            ],
        ];
        foreach ($projects as $project) {
            Project::query()->updateOrCreate(['slug' => $project['slug']], $project + ['is_published' => true]);
        }

        SocialLink::query()->updateOrCreate(['platform' => 'LinkedIn'], ['label' => 'ilhamramadhqn', 'url' => 'https://www.linkedin.com/in/ilhamramadhqn', 'sort_order' => 1, 'is_published' => true]);
        SocialLink::query()->updateOrCreate(['platform' => 'GitHub'], ['label' => 'ilhamramadhqn', 'url' => 'https://github.com/ilhamramadhqn', 'sort_order' => 2, 'is_published' => true]);
        Setting::put('resume_pdf_path', 'resume/ilham-ramadhan-cv.pdf', 'file', 'resume');

        $resumeSource = resource_path('documents/CV-Ilham-Ramadhan.pdf');
        if (is_file($resumeSource)) {
            Storage::disk('public')->put('resume/ilham-ramadhan-cv.pdf', file_get_contents($resumeSource));
        }
    }
}
