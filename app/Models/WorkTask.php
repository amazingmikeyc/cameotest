<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkTask extends Model
{
    /** @use HasFactory<\Database\Factories\WorkTaskFactory> */
    use HasFactory;

    public function resolutionType(): BelongsTo
    {
        return $this->belongsTo(ResolutionType::class);
    }

    public function call(): BelongsTo
    {
        return $this->belongsTo(Call::class);
    }
}
