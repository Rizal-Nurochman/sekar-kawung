<?php

namespace App\Actions\Admin;

use App\Models\Activity;
use App\Models\Boundary;
use App\Models\Process;
use App\Models\Scheme;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class BulkReorder
{
    /**
     * @var array<int, class-string<Model>>
     */
    private const ALLOWED = [
        Boundary::class,
        Process::class,
        Activity::class,
        Scheme::class,
    ];

    /**
     * Reorder records within a parent scope using gap*10 strategy.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<int>  $orderedIds
     */
    public function handle(string $modelClass, string $parentColumn, int $parentId, array $orderedIds): void
    {
        if (! in_array($modelClass, self::ALLOWED, true)) {
            throw new InvalidArgumentException("Model [{$modelClass}] tidak diizinkan untuk BulkReorder.");
        }

        if (count($orderedIds) === 0) {
            throw ValidationException::withMessages([
                'ids' => 'Daftar id tidak boleh kosong.',
            ]);
        }

        if (count($orderedIds) !== count(array_unique($orderedIds))) {
            throw ValidationException::withMessages([
                'ids' => 'Daftar id harus unik.',
            ]);
        }

        $expectedCount = $modelClass::where($parentColumn, $parentId)->count();

        if (count($orderedIds) !== $expectedCount) {
            throw ValidationException::withMessages([
                'ids' => 'Semua baris harus terlihat sebelum mengurutkan (hapus filter/paginasi dulu).',
            ]);
        }

        $count = $modelClass::where($parentColumn, $parentId)
            ->whereIn('id', $orderedIds)
            ->count();

        if ($count !== count($orderedIds)) {
            throw ValidationException::withMessages([
                'ids' => 'Beberapa id tidak ditemukan dalam parent yang ditentukan.',
            ]);
        }

        DB::transaction(function () use ($modelClass, $orderedIds): void {
            foreach ($orderedIds as $idx => $id) {
                $modelClass::where('id', $id)->update(['sort_order' => $idx * 10]);
            }
        });
    }
}
