<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class LatelaProjectsSeeder extends Seeder
{
    public function run(): void
    {
        $projects = json_decode(
            File::get(database_path('seeders/data/latela-projects.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        $source = database_path('seeders/assets/latela-projects');
        foreach ($projects as $project) {
            foreach (array_keys($project['gallery']) as $filename) {
                $path = $this->galleryPath($project['slug'], $filename);
                $target = storage_path('app/public/'.$path);

                if (File::isFile($target) && File::hash($target) === File::hash($source.'/'.$path)) {
                    continue;
                }

                File::ensureDirectoryExists(dirname($target));
                if (! File::copy($source.'/'.$path, $target)) {
                    throw new RuntimeException("Unable to restore Latela gallery image: {$path}");
                }
            }
        }

        DB::transaction(function () use ($projects): void {
            foreach ($projects as $attributes) {
                $gallery = $attributes['gallery'];
                $attributes['thumbnail_path'] = $this->galleryPath($attributes['slug'], $attributes['cover']);
                unset($attributes['gallery'], $attributes['cover']);

                $project = Project::query()->updateOrCreate(['slug' => $attributes['slug']], $attributes);

                $order = 1;
                foreach ($gallery as $filename => $caption) {
                    $project->images()->updateOrCreate(
                        ['image_path' => $this->galleryPath($project->slug, $filename)],
                        ['caption' => $caption, 'sort_order' => $order++],
                    );
                }
            }
        });
    }

    private function galleryPath(string $slug, string $filename): string
    {
        return "projects/gallery/{$slug}/{$filename}.webp";
    }
}
