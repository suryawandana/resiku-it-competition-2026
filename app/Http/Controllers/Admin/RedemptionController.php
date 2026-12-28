<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PointTransactionType;
use App\Enums\RedemptionStatus;
use App\Http\Controllers\Controller;
use App\Models\Redemption;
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
        $status = $request->query('status');

        $redemptions = Redemption::query()
            ->with(['user', 'reward', 'processor'])
            ->when(
                RedemptionStatus::tryFrom((string) $status),
                fn ($query, RedemptionStatus $redemptionStatus) => $query->where('status', $redemptionStatus),
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Redemption::query()->count(),
            'pending' => Redemption::query()->where('status', RedemptionStatus::Pending)->count(),
            'approved' => Redemption::query()->where('status', RedemptionStatus::Approved)->count(),
            'rejected' => Redemption::query()->where('status', RedemptionStatus::Rejected)->count(),
        ];

        return view('admin.redemptions.index', [
            'redemptions' => $redemptions,
            'counts' => $counts,
            'currentStatus' => $status,
        ]);
    }

    public function approve(Request $request, Redemption $redemption): RedirectResponse
    {
        DB::transaction(function () use ($redemption, $request): void {
            $lockedRedemption = Redemption::query()
                ->whereKey($redemption->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRedemption->status !== RedemptionStatus::Pending) {
                return;
            }

            $reward = Reward::query()->whereKey($lockedRedemption->reward_id)->lockForUpdate()->firstOrFail();

            if ($reward->stock < $lockedRedemption->quantity) {
                throw ValidationException::withMessages([
                    'redemption' => 'Stok hadiah '.$reward->name.' tidak mencukupi untuk menyetujui penukaran ini. Sisa stok: '.$reward->stock.'.',
                ]);
            }

            $reward->decrement('stock', $lockedRedemption->quantity);

            $lockedRedemption->update([
                'status' => RedemptionStatus::Approved,
                'processed_by' => $request->user()->id,
                'processed_at' => now(),
            ]);
        });

        if ($redemption->fresh()->status !== RedemptionStatus::Approved) {
            return redirect()->route('admin.redemptions.index')
                ->with('error', 'Penukaran ini sudah diproses sebelumnya.');
        }

        return redirect()->route('admin.redemptions.index')
            ->with('success', 'Penukaran disetujui. Stok hadiah telah dikurangi.');
    }

    public function reject(Request $request, Redemption $redemption, PointService $pointService): RedirectResponse
    {
        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ], [], [
            'admin_notes' => 'catatan admin',
        ]);

        DB::transaction(function () use ($redemption, $validated, $request, $pointService): void {
            $lockedRedemption = Redemption::query()
                ->with(['user', 'reward', 'processor'])
                ->whereKey($redemption->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedRedemption->status !== RedemptionStatus::Pending) {
                return;
            }

            $lockedRedemption->update([
                'status' => RedemptionStatus::Rejected,
                'admin_notes' => $validated['admin_notes'] ?? null,
                'processed_by' => $request->user()->id,
                'processed_at' => now(),
            ]);

            $pointService->credit(
                $lockedRedemption->user,
                $lockedRedemption->total_points,
                PointTransactionType::Refund,
                'Pengembalian poin: penukaran '.$lockedRedemption->reward->name.' ditolak',
                $lockedRedemption,
            );
        });

        if ($redemption->fresh()->status !== RedemptionStatus::Rejected) {
            return redirect()->route('admin.redemptions.index')
                ->with('error', 'Penukaran ini sudah diproses sebelumnya.');
        }

        return redirect()->route('admin.redemptions.index')
            ->with('success', 'Penukaran ditolak. Poin pengguna telah dikembalikan.');
    }
}
