<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',
        'program_id',
        'course_id',
        'tutor_id',
        'class_type',
        'status',
        'started_at',
        'completed_at',
        'access_expires_at',
        'manual_extension_until',
        'extension_reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'access_expires_at' => 'datetime',
            'manual_extension_until' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function tutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(ClassSession::class)->orderBy('session_date');
    }

    /**
     * Recalculate access_expires_at based on the latest Completed session:
     * 1 calendar month after the last Completed session date (Cancelled/Rescheduled ignored).
     * Example: 2027-02-28 -> 2027-03-28.
     */
    public function recalculateExpiryFromSessions(): void
    {
        $latestCompleted = $this->sessions()
            ->where('status', 'completed')
            ->orderByDesc('session_date')
            ->first();

        if (! $latestCompleted) {
            return;
        }

        $expiry = Carbon::createFromFormat('Y-m-d', $latestCompleted->session_date->toDateString(), 'Asia/Makassar')
            ->endOfDay()
            ->addMonthNoOverflow()
            ->utc();

        $this->update([
            'access_expires_at' => $expiry,
        ]);
    }

    public function hasValidAccess(): bool
    {
        $now = now();

        if ($this->manual_extension_until && $this->manual_extension_until->greaterThanOrEqualTo($now)) {
            return true;
        }

        if ($this->status === 'active') {
            return $this->access_expires_at === null || $this->access_expires_at->greaterThanOrEqualTo($now);
        }

        if ($this->status === 'completed' && $this->access_expires_at) {
            return $this->access_expires_at->greaterThanOrEqualTo($now);
        }

        return false;
    }
}
