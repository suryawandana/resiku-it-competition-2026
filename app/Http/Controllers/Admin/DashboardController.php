<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DepositStatus;
use App\Enums\EventRegistrationStatus;
use App\Enums\PurchaseStatus;
use App\Enums\RedemptionStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\PointTransaction;
use App\Models\Purchase;
use App\Models\Redemption;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::query()->where('role', Role::User)->count();

        $totalWasteKg = (float) WasteDeposit::query()
            ->where('status', DepositStatus::Approved)
            ->sum('weight');

        $pendingDeposits = WasteDeposit::query()
            ->where('status', DepositStatus::Pending)
            ->count();

        $pendingRedemptions = Redemption::query()
            ->where('status', RedemptionStatus::Pending)
            ->count();

        $pendingPurchases = Purchase::query()
            ->where('status', PurchaseStatus::Pending)
            ->count();

        $activeEvents = Event::query()
            ->upcoming()
            ->count();

        $totalPointsDistributed = (int) PointTransaction::query()
            ->where('amount', '>', 0)
            ->sum('amount');

        $latestPendingDeposits = WasteDeposit::query()
            ->where('status', DepositStatus::Pending)
            ->with(['user', 'wasteCategory'])
            ->latest()
            ->limit(5)
            ->get();

        $latestPendingRedemptions = Redemption::query()
            ->where('status', RedemptionStatus::Pending)
            ->with(['user', 'reward'])
            ->latest()
            ->limit(5)
            ->get();

        $latestPendingPurchases = Purchase::query()
            ->where('status', PurchaseStatus::Pending)
            ->with(['user', 'reward'])
            ->latest()
            ->limit(5)
            ->get();

        $upcomingEvents = Event::query()
            ->upcoming()
            ->withCount(['registrations as active_registrations_count' => function ($query): void {
                $query->whereIn('status', [
                    EventRegistrationStatus::Registered,
                    EventRegistrationStatus::Attended,
                ]);
            }])
            ->orderBy('starts_at')
            ->limit(4)
            ->get();

        $categoryBreakdown = WasteCategory::query()
            ->withSum(['wasteDeposits as approved_weight' => function ($query): void {
                $query->where('status', DepositStatus::Approved);
            }], 'weight')
            ->orderByDesc('approved_weight')
            ->limit(5)
            ->get();

        $maxCategoryWeight = max((float) $categoryBreakdown->max('approved_weight'), 1);

        return view('admin.dashboard', [
            'stats' => [
                'users' => $totalUsers,
                'waste_kg' => $totalWasteKg,
                'pending_deposits' => $pendingDeposits,
                'pending_redemptions' => $pendingRedemptions,
                'pending_purchases' => $pendingPurchases,
                'active_events' => $activeEvents,
                'points_distributed' => $totalPointsDistributed,
            ],
            'latestPendingDeposits' => $latestPendingDeposits,
            'latestPendingRedemptions' => $latestPendingRedemptions,
            'latestPendingPurchases' => $latestPendingPurchases,
            'upcomingEvents' => $upcomingEvents,
            'categoryBreakdown' => $categoryBreakdown,
            'maxCategoryWeight' => $maxCategoryWeight,
        ]);
    }
}
