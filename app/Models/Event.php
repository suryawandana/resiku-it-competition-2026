<?php

namespace App\Models;

use App\Enums\EventRegistrationStatus;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title',
    'image',
    'description',
    'location',
    'starts_at',
    'quota',
    'points_reward',
    'is_active',
    'created_by',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'quota' => 'integer',
            'points_reward' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<EventRegistration, $this>
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * @param  Builder<Event>  $query
     */
    public function scopeUpcoming(Builder $query): void
    {
        $query->where('is_active', true)->where('starts_at', '>', now());
    }

    /**
     * @param  Builder<Event>  $query
     */
    public function scopePast(Builder $query): void
    {
        $query->where('starts_at', '<=', now());
    }

    public function registeredCount(): int
    {
        if (array_key_exists('active_registrations_count', $this->attributes)) {
            return (int) $this->attributes['active_registrations_count'];
        }

        return $this->registrations()
            ->whereIn('status', [EventRegistrationStatus::Registered, EventRegistrationStatus::Attended])
            ->count();
    }

    public function remainingQuota(): ?int
    {
        if ($this->quota === null) {
            return null;
        }

        return max(0, $this->quota - $this->registeredCount());
    }

    public function isFull(): bool
    {
        return $this->remainingQuota() === 0;
    }

    public function hasStarted(): bool
    {
        return $this->starts_at->lte(now());
    }

    public function isRegistrationOpen(): bool
    {
        return $this->is_active && ! $this->hasStarted() && ! $this->isFull();
    }
}
