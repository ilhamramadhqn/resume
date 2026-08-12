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

/**
 * Snapshot of the live content, generated from the database.
 * Every write is updateOrCreate, so re-running never duplicates rows.
 */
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
            'birth_place' => 'Bandung',
            'profile_photo' => 'profile/NIcJLH7AlaZv4X02oTMkyQjrrboPYYGWVLeciEbP.png',
            'seo_description' => 'Portfolio of Ilham Ramadhan, an IT Developer and Full-Stack Developer based in Bandung, Indonesia.',
            'available_for_work' => true,
        ]);

        foreach ([
            [
                'company' => 'PT. Hardan Teknologi Integra',
                'location' => 'Bandung, Indonesia',
                'position' => 'IT Developer',
                'employment_type' => 'Full-time',
                'start_date' => '2023-09-01',
                'end_date' => null,
                'is_current' => true,
                'description' => [
                    'Develop and maintain full-stack web applications for shipping management, shipbuilding management, and cooperative systems using CodeIgniter.',
                    'Design and implement end-to-end modules based on client business requirements, from database design to frontend delivery.',
                    'Translate client customization requests into scalable technical solutions and propose system improvements.',
                    'Perform bug fixing, debugging, performance optimization, estimation, planning, quality testing, deployment, and production maintenance.',
                ],
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'company' => 'CV. Tirta Haderi',
                'location' => 'Bandung, Indonesia',
                'position' => 'Full-Stack Developer',
                'employment_type' => 'Part-time',
                'start_date' => '2022-01-01',
                'end_date' => '2023-02-01',
                'is_current' => false,
                'description' => [
                    'Developed a blog feature with dynamic site rendering to improve web performance.',
                    'Configured frontend reporting and monitoring to improve website quality.',
                    'Created promotional content for social media and e-commerce channels.',
                    'Proposed solutions to identified business problems and coordinated quality testing activities.',
                ],
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'company' => 'PT Pos Indonesia (Persero)',
                'location' => 'Bandung, Indonesia',
                'position' => 'Web Platform Engineer',
                'employment_type' => 'Internship',
                'start_date' => '2020-02-01',
                'end_date' => '2020-04-01',
                'is_current' => false,
                'description' => [
                    'Entered employee assessment data and reported data-entry error records.',
                    'Assisted with prospective employee assessments.',
                    'Monitored and inspected the company application and proposed corrective improvements.',
                ],
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'company' => 'Bandung Creative Hub',
                'location' => 'Bandung, Indonesia',
                'position' => 'Full-Stack Developer',
                'employment_type' => 'Internship',
                'start_date' => '2019-09-01',
                'end_date' => '2019-11-01',
                'is_current' => false,
                'description' => [
                    'Helped brainstorm, design, develop, test, deploy, and launch backend features for a scheduling information system across four teams.',
                    'Assisted software testing and maintained SQL stored procedures.',
                    'Wrote technical content for the company website.',
                ],
                'sort_order' => 4,
                'is_published' => true,
            ],
        ] as $row) {
            Experience::query()->updateOrCreate(
                ['company' => $row['company'], 'position' => $row['position']],
                $row,
            );
        }

        foreach ([
            [
                'institution' => 'Institut Teknologi Nasional',
                'location' => 'Bandung, Indonesia',
                'degree' => 'Bachelor',
                'field_of_study' => 'Informatics',
                'start_year' => 2021,
                'end_year' => 2024,
                'gpa' => '3.52',
                'coursework' => [
                    'Algorithms',
                    'Machine Learning',
                    'Data Mining',
                    'Data Science',
                ],
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'institution' => 'Institut Digital Ekonomi LPKIA',
                'location' => 'Bandung, Indonesia',
                'degree' => 'Diploma',
                'field_of_study' => 'Information Systems',
                'start_year' => 2017,
                'end_year' => 2020,
                'gpa' => '3.59',
                'coursework' => [
                    'Algorithms',
                    'Data Structures',
                    'Clean Code & Design Pattern',
                    'Object-Oriented Programming',
                    'Database',
                ],
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'institution' => 'SMA Negeri 1 Majalaya',
                'location' => 'Kabupaten Bandung, Indonesia',
                'degree' => 'High School',
                'field_of_study' => 'Mathematics and Natural Sciences',
                'start_year' => 2014,
                'end_year' => 2017,
                'gpa' => null,
                'coursework' => [
                    'Mathematics',
                    'Physics',
                    'Chemistry',
                    'Biology',
                ],
                'sort_order' => 3,
                'is_published' => true,
            ],
        ] as $row) {
            Education::query()->updateOrCreate(['institution' => $row['institution']], $row);
        }

        foreach ([
            [
                'name' => 'PHP',
                'category' => 'programming_language',
                'level' => 'Advanced',
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'name' => 'JavaScript',
                'category' => 'programming_language',
                'level' => 'Advanced',
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'name' => 'HTML',
                'category' => 'programming_language',
                'level' => 'Advanced',
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'name' => 'CSS',
                'category' => 'programming_language',
                'level' => 'Advanced',
                'sort_order' => 4,
                'is_published' => true,
            ],
            [
                'name' => 'Laravel',
                'category' => 'framework',
                'level' => 'Advanced',
                'sort_order' => 5,
                'is_published' => true,
            ],
            [
                'name' => 'CodeIgniter',
                'category' => 'framework',
                'level' => 'Advanced',
                'sort_order' => 6,
                'is_published' => true,
            ],
            [
                'name' => 'Node.js',
                'category' => 'framework',
                'level' => 'Advanced',
                'sort_order' => 7,
                'is_published' => true,
            ],
            [
                'name' => 'Express.js',
                'category' => 'framework',
                'level' => 'Advanced',
                'sort_order' => 8,
                'is_published' => true,
            ],
            [
                'name' => 'MySQL',
                'category' => 'database',
                'level' => null,
                'sort_order' => 9,
                'is_published' => true,
            ],
            [
                'name' => 'SQLServer',
                'category' => 'database',
                'level' => null,
                'sort_order' => 10,
                'is_published' => true,
            ],
            [
                'name' => 'Git',
                'category' => 'tool',
                'level' => null,
                'sort_order' => 11,
                'is_published' => true,
            ],
            [
                'name' => 'Docker',
                'category' => 'tool',
                'level' => null,
                'sort_order' => 12,
                'is_published' => true,
            ],
            [
                'name' => 'Termius',
                'category' => 'tool',
                'level' => null,
                'sort_order' => 13,
                'is_published' => true,
            ],
            [
                'name' => 'Navicat',
                'category' => 'tool',
                'level' => null,
                'sort_order' => 14,
                'is_published' => true,
            ],
            [
                'name' => 'IBM Rational Rose',
                'category' => 'tool',
                'level' => null,
                'sort_order' => 15,
                'is_published' => true,
            ],
            [
                'name' => 'Microsoft Office',
                'category' => 'tool',
                'level' => null,
                'sort_order' => 16,
                'is_published' => true,
            ],
            [
                'name' => 'Adobe',
                'category' => 'tool',
                'level' => null,
                'sort_order' => 17,
                'is_published' => true,
            ],
            [
                'name' => 'CorelDRAW',
                'category' => 'tool',
                'level' => null,
                'sort_order' => 18,
                'is_published' => true,
            ],
            [
                'name' => 'Postgree',
                'category' => 'database',
                'level' => null,
                'sort_order' => 19,
                'is_published' => true,
            ],
        ] as $row) {
            Skill::query()->updateOrCreate(
                ['name' => $row['name'], 'category' => $row['category']],
                $row,
            );
        }

        foreach ([
            [
                'name' => 'TOEFL',
                'issuer' => 'English Proficiency Certification',
                'issued_at' => null,
                'credential_url' => null,
                'image_path' => null,
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'name' => 'TOEIC',
                'issuer' => 'English Proficiency Certification',
                'issued_at' => null,
                'credential_url' => null,
                'image_path' => null,
                'sort_order' => 2,
                'is_published' => true,
            ],
            [
                'name' => 'Database Administration Fundamentals',
                'issuer' => 'Microsoft',
                'issued_at' => null,
                'credential_url' => null,
                'image_path' => null,
                'sort_order' => 3,
                'is_published' => true,
            ],
            [
                'name' => 'MikroTik Certified Network Associate (MTCNA)',
                'issuer' => 'MikroTik',
                'issued_at' => null,
                'credential_url' => null,
                'image_path' => null,
                'sort_order' => 4,
                'is_published' => true,
            ],
            [
                'name' => 'Java Programming Fundamentals',
                'issuer' => 'Oracle',
                'issued_at' => null,
                'credential_url' => null,
                'image_path' => null,
                'sort_order' => 5,
                'is_published' => true,
            ],
            [
                'name' => 'Pelatihan Peningkatan Kemampuan Kewirausahaan Pemuda Tingkat Provinsi Jawa Barat',
                'issuer' => 'DISPORA Jawa Barat',
                'issued_at' => null,
                'credential_url' => null,
                'image_path' => null,
                'sort_order' => 6,
                'is_published' => true,
            ],
        ] as $row) {
            Certificate::query()->updateOrCreate(['name' => $row['name']], $row);
        }

        // No project rows in the source database.

        foreach ([
            [
                'platform' => 'LinkedIn',
                'label' => 'ilhamramadhqn',
                'url' => 'https://www.linkedin.com/in/ilhamramadhqn',
                'sort_order' => 1,
                'is_published' => true,
            ],
            [
                'platform' => 'GitHub',
                'label' => 'ilhamramadhqn',
                'url' => 'https://github.com/ilhamramadhqn',
                'sort_order' => 2,
                'is_published' => true,
            ],
        ] as $row) {
            SocialLink::query()->updateOrCreate(['platform' => $row['platform']], $row);
        }

        Setting::put('resume_pdf_path', 'resume/ilham-ramadhan-cv.pdf', 'file', 'resume');
    }
}
