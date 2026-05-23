<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
{
    protected $fillable = [
        'name', 'slug', 'type', 'description', 'requirements',
        'benefits', 'quota', 'min_ipk', 'period_start', 'period_end',
        'is_active', 'icon',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'is_active' => 'boolean',
            'min_ipk' => 'decimal:2',
        ];
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function isOpen(): bool
    {
        $now = now();
        return $this->is_active && $now->between($this->period_start, $this->period_end);
    }

    public function acceptedCount(): int
    {
        return $this->applications()->where('status', 'accepted')->count();
    }

    public function remainingQuota(): int
    {
        return max(0, $this->quota - $this->acceptedCount());
    }
}
