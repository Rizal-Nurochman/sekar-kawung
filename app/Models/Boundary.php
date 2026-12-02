<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

#[Fillable(['scheme_id', 'description', 'sort_order', 'image_path', 'about_title', 'about_scope', 'about_summary'])]
class Boundary extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'scheme_id' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(static function (Boundary $boundary): void {
            $path = $boundary->image_path;

            if (! $path) {
                return;
            }

            Storage::disk('public')->delete($path);
        });
    }

    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    public function scheme(): BelongsTo
    {
        return $this->belongsTo(Scheme::class);
    }

    public function aboutCarbonPublication(): HasOne
    {
        return $this->hasOne(AboutCarbonPublication::class);
    }

    public function processes(): HasMany
    {
        return $this->hasMany(Process::class)->orderBy('sort_order');
    }
}
