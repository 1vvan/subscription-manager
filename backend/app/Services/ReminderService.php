<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class ReminderService
{
    public function getUpcoming(User $user): Collection
    {
        $tz = $user->timezone;
        $today = Carbon::now($tz)->startOfDay();
        $until = $today->copy()->addDays($user->reminder_days);

        return $user->subscriptions()
            ->where('status', 'active')
            ->whereBetween('next_billing_date', [$today->toDateString(), $until->toDateString()])
            ->orderBy('next_billing_date')
            ->get();
    }
}
