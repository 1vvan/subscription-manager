<?php

namespace App\Http\Controllers;

use App\Http\Resources\SubscriptionResource;
use App\Services\BillingCalculator;
use App\Services\ReminderService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private BillingCalculator $calculator,
        private ReminderService $reminderService,
    ) {}

    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        $active = $user->subscriptions()->where('status', 'active')->with('category')->get();

        $monthlyTotal = 0;
        $yearlyTotal  = 0;
        $byCategory   = [];

        foreach ($active as $sub) {
            $monthly = $this->calculator->toMonthly((float) $sub->price, $sub->billing_period);
            $yearly  = $this->calculator->toYearly((float) $sub->price, $sub->billing_period);
            $monthlyTotal += $monthly;
            $yearlyTotal  += $yearly;

            $key   = $sub->category_id ?? 'none';
            $label = $sub->category?->name ?? 'Uncategorized';
            $color = $sub->category?->color ?? '#9E9E9E';

            if (!isset($byCategory[$key])) {
                $byCategory[$key] = [
                    'category_id'   => $sub->category_id,
                    'category_name' => $label,
                    'color'         => $color,
                    'monthly_total' => 0,
                ];
            }
            $byCategory[$key]['monthly_total'] += $monthly;
        }

        $upcoming = $user->subscriptions()
            ->where('status', 'active')
            ->with('category')
            ->orderBy('next_billing_date')
            ->take(5)
            ->get();

        return response()->json([
            'monthly_total' => round($monthlyTotal, 2),
            'yearly_total'  => round($yearlyTotal, 2),
            'by_category'   => array_values($byCategory),
            'upcoming'      => SubscriptionResource::collection($upcoming),
        ]);
    }

    public function trend(Request $request): JsonResponse
    {
        $months = (int) $request->query('months', 6);
        $months = max(1, min(12, $months));
        $user   = $request->user();
        $tz     = $user->timezone;

        $active = $user->subscriptions()->where('status', 'active')->get();

        $result = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $month = Carbon::now($tz)->startOfMonth()->subMonths($i);
            $key   = $month->format('Y-m');
            $total = 0;
            foreach ($active as $sub) {
                $total += $this->calculator->toMonthly((float) $sub->price, $sub->billing_period);
            }
            $result[] = ['month' => $key, 'total' => round($total, 2)];
        }

        return response()->json($result);
    }

    public function reminders(Request $request): JsonResponse
    {
        $subs = $this->reminderService->getUpcoming($request->user());
        return response()->json(SubscriptionResource::collection($subs));
    }
}
