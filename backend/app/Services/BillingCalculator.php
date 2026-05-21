<?php

namespace App\Services;

use Carbon\Carbon;

class BillingCalculator
{
    public function toMonthly(float $price, string $period): float
    {
        return match ($period) {
            'weekly'  => $price * 4.345,
            'monthly' => $price,
            'yearly'  => $price / 12,
        };
    }

    public function toYearly(float $price, string $period): float
    {
        return match ($period) {
            'weekly'  => $price * 52.18,
            'monthly' => $price * 12,
            'yearly'  => $price,
        };
    }

    public function advanceDate(Carbon $date, string $period): Carbon
    {
        $next = $date->copy();
        while ($next->isPast()) {
            $next = match ($period) {
                'weekly'  => $next->addWeek(),
                'monthly' => $next->addMonth(),
                'yearly'  => $next->addYear(),
            };
        }
        return $next;
    }
}
