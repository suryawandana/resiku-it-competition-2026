<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DepositStatus;
use App\Enums\PointTransactionType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ApproveDepositRequest;
use App\Models\WasteDeposit;
use App\Services\PointService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $deposits = WasteDeposit::query()
            ->with(['user', 'wasteCategory'])
            ->when(
                DepositStatus::tryFrom((string) $status),
                fn ($query, DepositStatus $depositStatus) => $query->where('status', $depositStatus),
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => WasteDeposit::query()->count(),
            'pending' => WasteDeposit::query()->where('status', DepositStatus::Pending)->count(),
            'approved' => WasteDeposit::query()->where('status', DepositStatus::Approved)->count(),
            'rejected' => WasteDeposit::query()->where('status', DepositStatus::Rejected)->count(),
        ];

        return view('admin.deposits.index', [
            'deposits' => $deposits,
            'counts' => $counts,
            'currentStatus' => $status,
        ]);
    }

    public function show(WasteDeposit $deposit): View
    {
        $deposit->load(['user', 'wasteCategory', 'reviewer']);

        return view('admin.deposits.show', [
            'deposit' => $deposit,
        ]);
    }

    public function approve(ApproveDepositRequest $request, WasteDeposit $deposit, PointService $pointService): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($deposit, $validated, $request, $pointService): void {
            $lockedDeposit = WasteDeposit::query()
                ->with(['user', 'wasteCategory'])
                ->whereKey($deposit->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedDeposit->status !== DepositStatus::Pending) {
                return;
            }

            $weight = (float) $validated['weight'];
            $points = (int) floor($weight * $lockedDeposit->wasteCategory->points_per_unit);

            $lockedDeposit->update([
                'weight' => $weight,
                'points_awarded' => $points,
                'status' => DepositStatus::Approved,
                'admin_notes' => $validated['admin_notes'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            if ($points > 0) {
                $pointService->credit(
                    $lockedDeposit->user,
                    $points,
                    PointTransactionType::Deposit,
                    'Setor sampah '.$lockedDeposit->wasteCategory->name.' '.$weight.' '.$lockedDeposit->wasteCategory->unit,
                    $lockedDeposit,
                );
            }
        });

        if ($deposit->fresh()->status !== DepositStatus::Approved) {
            return redirect()->route('admin.deposits.show', $deposit)
                ->with('error', 'Setoran ini sudah diproses sebelumnya.');
        }

        return redirect()->route('admin.deposits.show', $deposit)
            ->with('success', 'Setoran disetujui. Poin sebesar '.number_format($deposit->fresh()->points_awarded, 0, ',', '.').' telah ditambahkan ke akun pengguna.');
    }

    public function reject(Request $request, WasteDeposit $deposit): RedirectResponse
    {
        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ], [], [
            'admin_notes' => 'catatan admin',
        ]);

        DB::transaction(function () use ($deposit, $validated, $request): void {
            $lockedDeposit = WasteDeposit::query()->whereKey($deposit->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedDeposit->status !== DepositStatus::Pending) {
                return;
            }

            $lockedDeposit->update([
                'status' => DepositStatus::Rejected,
                'admin_notes' => $validated['admin_notes'] ?? null,
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);
        });

        if ($deposit->fresh()->status !== DepositStatus::Rejected) {
            return redirect()->route('admin.deposits.show', $deposit)
                ->with('error', 'Setoran ini sudah diproses sebelumnya.');
        }

        return redirect()->route('admin.deposits.show', $deposit)
            ->with('success', 'Setoran telah ditolak.');
    }
}
