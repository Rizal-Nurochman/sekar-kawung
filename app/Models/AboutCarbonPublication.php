<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutCarbonPublication extends Model
{
    protected function casts(): array
    {
        return ['emission' => 'decimal:10'];
    }
}
