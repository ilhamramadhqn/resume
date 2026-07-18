<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'is_published' => 'boolean',
            'description' => 'array',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getEndLabelAttribute(): string
    {
        return $this->is_current ? 'Present' : ($this->end_date?->format('M Y') ?? 'Not specified');
    }

    public function getDurationLabelAttribute(): string
    {
        $periodEnd = $this->is_current ? now() : $this->end_date;

        if (! $this->start_date || ! $periodEnd) {
            return 'Duration unavailable';
        }

        $totalMonths = (int) floor($this->start_date->diffInMonths($periodEnd));

        if ($totalMonths < 1) {
            return 'Less than a month';
        }

        $years = intdiv($totalMonths, 12);
        $months = $totalMonths % 12;
        $parts = [];

        if ($years > 0) {
            $parts[] = $years.' '.($years === 1 ? 'yr' : 'yrs');
        }

        if ($months > 0) {
            $parts[] = $months.' '.($months === 1 ? 'mo' : 'mos');
        }

        return implode(' ', $parts);
    }
}
