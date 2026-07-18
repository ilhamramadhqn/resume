<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SortOrderRequest;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SortOrderController extends Controller
{
    private const RESOURCES = [
        'experiences' => Experience::class,
        'educations' => Education::class,
        'skills' => Skill::class,
        'certificates' => Certificate::class,
        'projects' => Project::class,
        'social-links' => SocialLink::class,
    ];

    public function __invoke(SortOrderRequest $request, string $resource): JsonResponse
    {
        abort_unless(isset(self::RESOURCES[$resource]), 404);

        $model = self::RESOURCES[$resource];
        $items = collect($request->validated('items'));
        $ids = $items->pluck('id');

        if ($model::query()->whereKey($ids)->count() !== $ids->count()) {
            throw ValidationException::withMessages(['items' => 'One or more items are invalid.']);
        }

        DB::transaction(function () use ($items, $model): void {
            $items->each(fn (array $item) => $model::query()->whereKey($item['id'])->update(['sort_order' => $item['sort_order']]));
        });

        return response()->json(['message' => 'Order saved.']);
    }
}
