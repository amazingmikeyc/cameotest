<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class ResolutionType extends Model
{
    /** @use HasFactory<\Database\Factories\ResolutionTypeFactory> */
    use HasFactory;

    public function workTasks(): HasMany
    {
        return $this->hasMany(WorkTask::class);
    }

    public static function getWorkTaskCountsByDate(Carbon $fromDate, Carbon $toDate)
    {
        return static::withCount([
            'workTasks as count' => function ($query) use ($fromDate, $toDate) {
                $query->whereBetween('created_at', [$fromDate, $toDate])
                    ->whereHas('call', function ($callQuery) {
                        $callQuery->whereNotIn('stage', ['draft', 'archived']);
                    });
            }
        ])->get();
    }
}
