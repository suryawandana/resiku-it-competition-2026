<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PurchaseStatus;
use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Reward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $purchases = Purchase::query()
            ->with(['user', 'reward', 'processor'])
            ->when(
                PurchaseStatus::tryFrom((string) $status),
                fn ($query, PurchaseStatus $purchaseStatus) => $query->where('status', $purchaseStatus),
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Purchase::query()->count(),
            'pending' => Purchase::query()->where('status', PurchaseStatus::Pending)->count(),
            'paid' => Purchase::query()->where('status', PurchaseStatus::Paid)->count(),
            'rejected' => Purchase::query()->where('status', PurchaseStatus::Rejected)->count(),
        ];

        return view('admin.purchases.index', [
            'purchases' => $purchases,
            'counts' => $counts,
            'currentStatus' => $status,
        ]);
    }

    public function approve(Request $request, Purchase $purchase): RedirectResponse
    {
        DB::transaction(function () use ($purchase, $request): void {
            $lockedPurchase = Purchase::query()
                ->whereKey($purchase->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedPurchase->status !== PurchaseStatus::Pending) {
                return;
            }

            $reward = Reward::query()->whereKey($lockedPurchase->reward_id)->lockForUpdate()->firstOrFail();

            if ($reward->stock < $lockedPurchase->quantity) {
                throw ValidationException::withMessages([
                    'purchase' => 'Stok produk '.$reward->name.' tidak mencukupi untuk memenuhi pesanan ini. Sisa stok: '.$reward->stock.'.',
                ]);
            }

            $reward->decrement('stock', $lockedPurchase->quantity);

            $lockedPurchase->update([
                'status' => PurchaseStatus::Paid,
                'processed_by' => $request->user()->id,
                'processed_at' => now(),
            ]);
        });

        if ($purchase->fresh()->status !== PurchaseStatus::Paid) {
            return redirect()->route('admin.purchases.index')
                ->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        return redirect()->route('admin.purchases.index')
            ->with('success', 'Pembayaran dikonfirmasi. Stok produk telah dikurangi dan pesanan siap diambil.');
    }

    public function reject(Request $request, Purchase $purchase): RedirectResponse
    {
        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ], [], [
            'admin_notes' => 'catatan admin',
        ]);

        DB::transaction(function () use ($purchase, $validated, $request): void {
            $lockedPurchase = Purchase::query()->whereKey($purchase->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedPurchase->status !== PurchaseStatus::Pending) {
                return;
            }

            $lockedPurchase->update([
                'status' => PurchaseStatus::Rejected,
                'admin_notes' => $validated['admin_notes'] ?? null,
                'processed_by' => $request->user()->id,
                'processed_at' => now(),
            ]);
        });

        if ($purchase->fresh()->status !== PurchaseStatus::Rejected) {
            return redirect()->route('admin.purchases.index')
                ->with('error', 'Pesanan ini sudah diproses sebelumnya.');
        }

        return redirect()->route('admin.purchases.index')
            ->with('success', 'Pesanan ditolak.');
    }
}
