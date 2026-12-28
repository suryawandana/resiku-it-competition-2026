<?php

namespace App\Http\Controllers;

use App\Enums\DepositStatus;
use App\Enums\EventRegistrationStatus;
use App\Enums\Role;
use App\Models\Event;
use App\Models\PointTransaction;
use App\Models\Reward;
use App\Models\User;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $totalWasteKg = (float) WasteDeposit::query()
            ->where('status', DepositStatus::Approved)
            ->sum('weight');

        $totalUsers = User::query()->where('role', Role::User)->count();

        $totalPointsEarned = (int) PointTransaction::query()
            ->where('amount', '>', 0)
            ->sum('amount');

        $totalEvents = Event::query()->where('is_active', true)->count();

        $categories = WasteCategory::query()
            ->orderByDesc('points_per_unit')
            ->get();

        $rewards = Reward::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('points_cost')
            ->limit(4)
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

        $heroTransactions = auth()->check()
            ? auth()->user()->pointTransactions()->latest()->limit(3)->get()
            : collect();

        return view('welcome', [
            'stats' => [
                'waste_kg' => $totalWasteKg,
                'users' => $totalUsers,
                'points' => $totalPointsEarned,
                'events' => $totalEvents,
            ],
            'categories' => $categories,
            'rewards' => $rewards,
            'upcomingEvents' => $upcomingEvents,
            'heroTransactions' => $heroTransactions,
        ]);
    }
}
