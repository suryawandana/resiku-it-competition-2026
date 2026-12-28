<?php

namespace App\Http\Controllers\User;

use App\Enums\PointTransactionType;
use App\Enums\RedemptionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRedemptionRequest;
use App\Models\Reward;
use App\Services\PointService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RedemptionController extends Controller
{
    public function index(Request $request): View
    {
        $redemptions = $request->user()->redemptions()
            ->with(['reward', 'processor'])
            ->latest()
            ->paginate(8);

        return view('user.redemptions.index', [
            'redemptions' => $redemptions,
        ]);
    }

    public function store(StoreRedemptionRequest $request, PointService $pointService): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        DB::transaction(function () use ($validated, $user, $pointService): void {
            $reward = Reward::query()
                ->whereKey($validated['reward_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (! $reward->is_active) {
                throw ValidationException::withMessages([
                    'reward_id' => 'Hadiah ini sedang tidak tersedia.',
                ]);
            }

            $quantity = (int) $validated['quantity'];

            if ($reward->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok hadiah tidak mencukupi. Sisa stok: '.$reward->stock.'.',
                ]);
            }

            $totalPoints = $reward->points_cost * $quantity;

            $redemption = $user->redemptions()->create([
                'reward_id' => $reward->id,
                'quantity' => $quantity,
                'total_points' => $totalPoints,
                'notes' => $validated['notes'] ?? null,
                'status' => RedemptionStatus::Pending,
            ]);

            $pointService->debit(
                $user,
                $totalPoints,
                PointTransactionType::Redemption,
                'Penukaran '.$quantity.'x '.$reward->name,
                $redemption,
            );
        });

        return redirect()->route('redemptions.index')
            ->with('success', 'Permintaan penukaran berhasil dibuat. Poin telah dipotong dan akan diproses oleh admin.');
    }
}
