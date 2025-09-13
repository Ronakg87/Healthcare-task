<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'healthcare_professional_id',
        'appointment_start_time',
        'appointment_end_time',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'appointment_start_time' => 'datetime',
        'appointment_end_time' => 'datetime',
    ];

    /**
     * Appointment status constants
     */
    const STATUS_BOOKED = 'booked';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Get the user that owns the appointment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the healthcare professional for the appointment.
     */
    public function healthcareProfessional(): BelongsTo
    {
        return $this->belongsTo(HealthcareProfessional::class);
    }

    /**
     * Scope a query to only include appointments for a specific user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include appointments for a specific healthcare professional.
     */
    public function scopeForHealthcareProfessional($query, $healthcareProfessionalId)
    {
        return $query->where('healthcare_professional_id', $healthcareProfessionalId);
    }

    /**
     * Scope a query to only include appointments with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include future appointments.
     */
    public function scopeFuture($query)
    {
        return $query->where('appointment_start_time', '>', now());
    }

    /**
     * Scope a query to only include past appointments.
     */
    public function scopePast($query)
    {
        return $query->where('appointment_start_time', '<', now());
    }

    /**
     * Check if the appointment can be cancelled (not within 24 hours).
     */
    public function canBeCancelled(): bool
    {
        // Ensure both times are in the same timezone for accurate comparison
        $appointmentTime = $this->appointment_start_time->setTimezone('Asia/Kolkata');
        $currentTime = now()->setTimezone('Asia/Kolkata');
        
        // Calculate the difference in hours (always positive)
        $hoursDiff = $currentTime->diffInHours($appointmentTime, false);
        
        return $hoursDiff >= 24;
    }

    /**
     * Check if the appointment is in the future.
     */
    public function isFuture(): bool
    {
        $appointmentTime = $this->appointment_start_time->setTimezone('Asia/Kolkata');
        $currentTime = now()->setTimezone('Asia/Kolkata');
        
        return $appointmentTime->isFuture();
    }

    /**
     * Check if the appointment is booked.
     */
    public function isBooked(): bool
    {
        return $this->status === self::STATUS_BOOKED;
    }

    /**
     * Check if the appointment is completed.
     */
    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    /**
     * Check if the appointment is cancelled.
     */
    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    /**
     * Get all available statuses.
     */
    public static function getStatuses(): array
    {
        return [
            self::STATUS_BOOKED,
            self::STATUS_COMPLETED,
            self::STATUS_CANCELLED,
        ];
    }
}
