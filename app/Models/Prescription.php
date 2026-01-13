<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prescription extends Model
{
    use HasUuids;

    public const STATUS_CREATED = 'created';
    public const STATUS_SERVED = 'served';
    public const STATUS_CANCELLED = 'cancelled';

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'encounter_id',
        'patient_id',
        'doctor_id',
        'status',
        'served_at',
        'note',
    ];

    protected $casts = [
        'served_at' => 'datetime',
    ];

    public function encounter(): BelongsTo
    {
        return $this->belongsTo(Encounter::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(PrescriptionLine::class);
    }

    public function isLocked(): bool
    {
        return in_array($this->status, [
            self::STATUS_SERVED,
            self::STATUS_CANCELLED
        ]);
    }
}
