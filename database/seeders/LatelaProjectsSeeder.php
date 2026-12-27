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
        $destinations = $this->publicAssetDestinations();
        foreach ($projects as $project) {
            foreach (array_keys($project['gallery']) as $filename) {
                $path = $this->galleryPath($project['slug'], $filename);
                foreach ($destinations as $destination) {
                    $this->restoreImage($source.'/'.$path, $destination.'/'.$path);
                }
            }
        }

        DB::transaction(function () use ($projects): void {
            foreach ($projects as $attributes) {
                $gallery = $attributes['gallery'];
                $attributes['thumbnail_path'] = $this->galleryPath($attributes['slug'], $attributes['cover']);
                unset($attributes['gallery'], $attributes['cover']);

                $project = Project::query()->firstOrCreate(['slug' => $attributes['slug']], $attributes);
                $project->update(['thumbnail_path' => $attributes['thumbnail_path']]);

                $order = 1;
                $paths = [];
                foreach ($gallery as $filename => $caption) {
                    $path = $this->galleryPath($project->slug, $filename);
                    $paths[] = $path;
                    $project->images()->updateOrCreate(
                        ['image_path' => $path],
                        ['caption' => $caption, 'sort_order' => $order++],
                    );
                }

                // Admin uploads use the parent gallery directory, outside these seed-managed folders.
                $project->images()
                    ->where('image_path', 'like', "projects/gallery/{$project->slug}/%")
                    ->whereNotIn('image_path', $paths)
                    ->delete();
            }
        });
    }

    /** @return list<string> */
    private function publicAssetDestinations(): array
    {
        $storage = storage_path('app/public');
        $publicDirectory = public_path('storage');

        // Older deployments serve a real public/storage directory instead of the storage link.
        if (! app()->runningUnitTests() && File::isDirectory($publicDirectory)
            && ! is_link($publicDirectory) && realpath($publicDirectory) !== realpath($storage)) {
            return [$storage, $publicDirectory];
        }

        return [$storage];
    }

    private function restoreImage(string $source, string $target): void
    {
        if (! File::isFile($source)) {
            throw new RuntimeException("Latela gallery seed image not found: {$source}");
        }

        if (File::isFile($target) && File::hash($target) === File::hash($source)) {
            return;
        }

        File::ensureDirectoryExists(dirname($target));
        if (! File::copy($source, $target)) {
            throw new RuntimeException("Unable to restore Latela gallery image: {$target}");
        }
    }

    private function galleryPath(string $slug, string $filename): string
    {
        return "projects/gallery/{$slug}/{$filename}.webp";
    }
}
