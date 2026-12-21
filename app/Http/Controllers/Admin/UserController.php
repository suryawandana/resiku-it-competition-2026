<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->where('role', Role::User)
            ->withCount(['wasteDeposits', 'redemptions', 'eventRegistrations'])
            ->withSum(['wasteDeposits as approved_weight' => function ($query): void {
                $query->where('status', 'approved');
            }], 'weight')
            ->orderByDesc('points')
            ->paginate(10);

        return view('admin.users.index', [
            'users' => $users,
        ]);
    }
}
