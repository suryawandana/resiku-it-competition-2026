<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RewardController extends Controller
{
    public function index(Request $request): View
    {
        $rewards = Reward::query()
            ->where('is_active', true)
            ->orderBy('points_cost')
            ->paginate(9);

        return view('user.rewards.index', [
            'rewards' => $rewards,
            'userPoints' => $request->user()->points,
        ]);
    }
}
