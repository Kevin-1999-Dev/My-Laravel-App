<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['start_date', 'end_date', 'title', 'description', 'version', 'status'])]
class LearningNote extends Model
{
    use SoftDeletes;

    /**
     * Filter notes by the given search criteria.
     *
     * @param  array<string, string|null>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['title'] ?? null, fn (Builder $q, string $title) => $q->whereLike('title', "%{$title}%"))
            ->when($filters['start_date'] ?? null, fn (Builder $q, string $date) => $q->whereDate('start_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn (Builder $q, string $date) => $q->whereDate('end_date', '<=', $date))
            ->when($filters['version'] ?? null, fn (Builder $q, string $version) => $q->where('version', $version))
            ->when($filters['status'] ?? null, fn (Builder $q, string $status) => $q->where('status', $status));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }
}
