<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PointController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $transactions = $user->pointTransactions()
            ->latest()
            ->paginate(12);

        $totalEarned = (int) $user->pointTransactions()
            ->where('amount', '>', 0)
            ->sum('amount');

        $totalSpent = (int) abs($user->pointTransactions()
            ->where('amount', '<', 0)
            ->sum('amount'));

        return view('user.points.index', [
            'transactions' => $transactions,
            'totalEarned' => $totalEarned,
            'totalSpent' => $totalSpent,
        ]);
    }
}
