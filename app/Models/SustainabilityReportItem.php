<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['sustainability_report_id', 'activity_id', 'option_id', 'quantity', 'emission_result', 'boundary_id', 'emission_quantified'])]
class SustainabilityReportItem extends Model
{
    protected function casts(): array
    {
        return [
            'sustainability_report_id' => 'integer',
            'activity_id' => 'integer',
            'option_id' => 'integer',
            'quantity' => 'decimal:4',
            'emission_result' => 'decimal:10',
            'boundary_id' => 'integer',
            'emission_quantified' => 'boolean',
        ];
    }

    public function reportBoundaryId(): ?int
    {
        return $this->boundary_id ?? ($this->emission_quantified === null
            ? $this->activity?->process?->boundary_id
            : null);
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(SustainabilityReport::class, 'sustainability_report_id');
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(Option::class);
    }
}
