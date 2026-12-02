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
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use JsonException;
use RuntimeException;

class PortfolioContentSeeder extends Seeder
{
    /**
     * Restore the current portfolio snapshot and its public media.
     *
     * @throws JsonException
     */
    public function run(): void
    {
        $snapshot = $this->snapshot();

        $this->restorePublicAssets();

        DB::transaction(function () use ($snapshot): void {
            $this->seedAdmin($snapshot['users']);
            $this->seedRows(Profile::class, $snapshot['profiles'], ['email']);
            $this->seedRows(Experience::class, $snapshot['experiences'], ['company', 'position']);
            $this->seedRows(Education::class, $snapshot['educations'], ['institution', 'degree']);
            $this->seedRows(Skill::class, $snapshot['skills'], ['name', 'category']);
            $this->seedRows(Certificate::class, $snapshot['certificates'], ['name', 'issuer']);
            $this->seedProjects($snapshot['projects']);
            $this->seedRows(SocialLink::class, $snapshot['social_links'], ['platform']);
            $this->seedRows(Setting::class, $snapshot['settings'], ['key']);
        });
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     *
     * @throws JsonException
     */
    private function snapshot(): array
    {
        $path = database_path('seeders/data/portfolio-content.json');

        if (! File::isFile($path)) {
            throw new RuntimeException("Portfolio seed snapshot not found: {$path}");
        }

        return json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR);
    }

    private function restorePublicAssets(): void
    {
        $source = database_path('seeders/assets/public');
        $destination = storage_path('app/public');

        if (! File::isDirectory($source)) {
            throw new RuntimeException("Portfolio seed assets not found: {$source}");
        }

        File::ensureDirectoryExists($destination);

        if (! File::copyDirectory($source, $destination)) {
            throw new RuntimeException("Unable to copy portfolio seed assets to: {$destination}");
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $users
     */
    private function seedAdmin(array $users): void
    {
        $user = $users[0] ?? throw new RuntimeException('The portfolio seed snapshot has no admin user.');
        $email = env('ADMIN_EMAIL', $user['email']);

        User::query()->updateOrCreate(['email' => $email], [
            'name' => $user['name'],
            'password' => Hash::make(env('ADMIN_PASSWORD', 'ChangeMe123!')),
            'is_admin' => (bool) $user['is_admin'],
        ]);
    }

    /**
     * @param  class-string<Model>  $model
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<int, string>  $identity
     */
    private function seedRows(string $model, array $rows, array $identity): void
    {
        foreach ($rows as $row) {
            $model::query()->updateOrCreate(Arr::only($row, $identity), $row);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $projects
     */
    private function seedProjects(array $projects): void
    {
        foreach ($projects as $row) {
            $images = $row['images'];
            unset($row['images']);

            $project = Project::query()->updateOrCreate(['slug' => $row['slug']], $row);

            $project->images()->delete();
            $project->images()->createMany($images);
        }
    }
}
