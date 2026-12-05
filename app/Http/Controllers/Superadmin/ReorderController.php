<?php

namespace App\Http\Controllers\Superadmin;

use App\Actions\Admin\BulkReorder;
use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Boundary;
use App\Models\Process;
use App\Models\Scheme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReorderController extends Controller
{
    /**
     * @var array<string, array{0: class-string, 1: string|null}>
     */
    private const MAP = [
        'boundaries' => [Boundary::class, 'scheme_id'],
        'processes' => [Process::class, 'boundary_id'],
        'activities' => [Activity::class, 'process_id'],
        'schemes' => [Scheme::class, null],
    ];

    public function __invoke(Request $request, string $type): JsonResponse
    {
        if (! array_key_exists($type, self::MAP)) {
            abort(404);
        }

        [$modelClass, $parentColumn] = self::MAP[$type];

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
            'parent_id' => [$parentColumn === null ? 'nullable' : 'required', 'integer'],
        ]);

        if ($parentColumn === null) {
            $orderedIds = $validated['ids'];
            $total = $modelClass::query()->count();
            if (count($orderedIds) !== $total) {
                return response()->json(['message' => 'Semua baris harus terlihat sebelum mengurutkan.'], 422);
            }
            $count = $modelClass::whereIn('id', $orderedIds)->count();
            if ($count !== count($orderedIds)) {
                return response()->json(['message' => 'Invalid ids'], 422);
            }

            DB::transaction(function () use ($modelClass, $orderedIds): void {
                foreach ($orderedIds as $idx => $id) {
                    $modelClass::where('id', $id)->update(['sort_order' => $idx * 10]);
                }
            });

            return response()->json(['ok' => true]);
        }

        /** @var BulkReorder $action */
        $action = app(BulkReorder::class);
        $action->handle($modelClass, $parentColumn, (int) $validated['parent_id'], $validated['ids']);

        return response()->json(['ok' => true]);
    }
}
