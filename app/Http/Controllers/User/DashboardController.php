<?php

namespace App\Http\Controllers\User;

use App\Enums\DepositStatus;
use App\Enums\EventRegistrationStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalWeight = (float) $user->wasteDeposits()
            ->where('status', DepositStatus::Approved)
            ->sum('weight');

        $pendingDeposits = $user->wasteDeposits()
            ->where('status', DepositStatus::Pending)
            ->count();

        $upcomingRegistrations = $user->eventRegistrations()
            ->where('status', EventRegistrationStatus::Registered)
            ->whereHas('event', fn ($query) => $query->where('starts_at', '>=', now()))
            ->count();

        $recentTransactions = $user->pointTransactions()
            ->latest()
            ->limit(5)
            ->get();

        $recentDeposits = $user->wasteDeposits()
            ->with('wasteCategory')
            ->latest()
            ->limit(3)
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
            ->limit(3)
            ->get();

        $myRegistrations = $user->eventRegistrations()
            ->whereIn('event_id', $upcomingEvents->pluck('id'))
            ->get()
            ->keyBy('event_id');

        $leaderboard = User::query()
            ->where('role', Role::User)
            ->orderByDesc('points')
            ->limit(5)
            ->get();

        $affordableRewards = Reward::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->where('points_cost', '<=', $user->points)
            ->count();

        return view('user.dashboard', [
            'user' => $user,
            'totalWeight' => $totalWeight,
            'pendingDeposits' => $pendingDeposits,
            'upcomingRegistrations' => $upcomingRegistrations,
            'recentTransactions' => $recentTransactions,
            'recentDeposits' => $recentDeposits,
            'upcomingEvents' => $upcomingEvents,
            'myRegistrations' => $myRegistrations,
            'leaderboard' => $leaderboard,
            'affordableRewards' => $affordableRewards,
        ]);
    }
}
