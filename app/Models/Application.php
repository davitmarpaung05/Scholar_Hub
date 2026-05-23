<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'user_id', 'scholarship_id', 'full_name', 'email', 'phone',
        'semester', 'ipk', 'status', 'admin_notes', 'reviewed_by', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'ipk' => 'decimal:2',
            'reviewed_at' => 'datetime',
        ];
    }

    // Status constants
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';

    const STATUS_LABELS = [
        'pending' => 'Belum Diverifikasi',
        'processing' => 'Diproses',
        'accepted' => 'Diterima',
        'rejected' => 'Ditolak',
    ];

    const STATUS_COLORS = [
        'pending' => 'yellow',
        'processing' => 'blue',
        'accepted' => 'green',
        'rejected' => 'red',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scholarship()
    {
        return $this->belongsTo(Scholarship::class);
    }

    public function files()
    {
        return $this->hasMany(ApplicationFile::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'gray';
    }
}
