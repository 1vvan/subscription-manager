<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Http\Resources\SubscriptionResource;
use App\Models\Subscription;
use App\Services\BillingCalculator;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SubscriptionController extends Controller
{
    public function __construct(private BillingCalculator $calculator) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = $request->user()->subscriptions()->with('category');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $subscriptions = $query->orderBy('next_billing_date')->get();
        $this->advanceDatesIfNeeded($subscriptions, $request->user()->timezone);

        return SubscriptionResource::collection($subscriptions);
    }

    public function store(StoreSubscriptionRequest $request): SubscriptionResource
    {
        $sub = $request->user()->subscriptions()->create($request->validated());
        $sub->load('category');
        return new SubscriptionResource($sub);
    }

    public function show(Request $request, Subscription $subscription): SubscriptionResource
    {
        $this->authorize('view', $subscription);
        $subscription->load('category');
        $this->advanceSingleDate($subscription, $request->user()->timezone);
        return new SubscriptionResource($subscription);
    }

    public function update(UpdateSubscriptionRequest $request, Subscription $subscription): SubscriptionResource
    {
        $this->authorize('update', $subscription);
        $subscription->update($request->validated());
        $subscription->load('category');
        return new SubscriptionResource($subscription);
    }

    public function destroy(Request $request, Subscription $subscription): JsonResponse
    {
        $this->authorize('delete', $subscription);
        $subscription->delete();
        return response()->json(null, 204);
    }

    public function cancel(Request $request, Subscription $subscription): SubscriptionResource
    {
        $this->authorize('update', $subscription);
        $subscription->update([
            'status'       => 'cancelled',
            'cancelled_at' => Carbon::today()->toDateString(),
        ]);
        $subscription->load('category');
        return new SubscriptionResource($subscription);
    }

    private function advanceDatesIfNeeded($subscriptions, string $timezone): void
    {
        $today = Carbon::now($timezone)->startOfDay();
        foreach ($subscriptions as $sub) {
            if ($sub->status === 'active' && $sub->next_billing_date->lt($today)) {
                $newDate = $this->calculator->advanceDate($sub->next_billing_date, $sub->billing_period);
                $sub->next_billing_date = $newDate;
                $sub->save();
            }
        }
    }

    private function advanceSingleDate(Subscription $sub, string $timezone): void
    {
        if ($sub->status !== 'active') return;
        $today = Carbon::now($timezone)->startOfDay();
        if ($sub->next_billing_date->lt($today)) {
            $newDate = $this->calculator->advanceDate($sub->next_billing_date, $sub->billing_period);
            $sub->next_billing_date = $newDate;
            $sub->save();
        }
    }
}
