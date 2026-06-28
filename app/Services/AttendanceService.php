<?php

namespace App\Services;

use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceService
{
    /**
     * Check in a user for the day.
     */
    public function checkIn(User $user, string $method = 'manual', ?float $lat = null, ?float $lon = null): Attendance
    {
        $today = Carbon::today()->toDateString();

        // Check if already checked in today
        $existing = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if ($existing) {
            return $existing;
        }

        $now = Carbon::now();
        $startTime = Carbon::createFromFormat('H:i A', '09:00 AM'); // example late threshold
        $status = $now->greaterThan($startTime) ? 'late' : 'present';

        return Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'check_in' => $now->toTimeString(),
            'check_in_method' => $method,
            'latitude' => $lat,
            'longitude' => $lon,
            'status' => $status,
        ]);
    }

    /**
     * Check out a user.
     */
    public function checkOut(User $user): ?Attendance
    {
        $today = Carbon::today()->toDateString();

        $attendance = Attendance::where('user_id', $user->id)
            ->where('date', $today)
            ->first();

        if ($attendance && !$attendance->check_out) {
            $attendance->update([
                'check_out' => Carbon::now()->toTimeString(),
            ]);
        }

        return $attendance;
    }
}
