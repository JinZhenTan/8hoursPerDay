<?php

/*
 * Modules 3 and 4: Facilities, faults and booking
 * Author: Tan Jin Zhen (Member B)
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $table = 'bookings';

    protected $fillable = ['facility_id', 'student_id', 'event_id', 'booking_type', 'start_datetime', 'end_datetime', 'status', 'approved_by', 'checked_in_at', 'qr_token'];

    protected $casts = ['start_datetime' => 'datetime', 'end_datetime' => 'datetime', 'checked_in_at' => 'datetime'];

    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'approved_by');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(EquipmentLoan::class, 'booking_id');
    }
}
