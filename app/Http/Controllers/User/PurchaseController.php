<?php

namespace App\Http\Controllers\User;

use App\Enums\PurchaseStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseRequest;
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
        $purchases = $request->user()->purchases()
            ->with(['reward', 'processor'])
            ->latest()
            ->paginate(8);

        $totalSpent = (int) $request->user()->purchases()
            ->where('status', PurchaseStatus::Paid)
            ->sum('total_price');

        $pendingCount = $request->user()->purchases()
            ->where('status', PurchaseStatus::Pending)
            ->count();

        return view('user.purchases.index', [
            'purchases' => $purchases,
            'totalSpent' => $totalSpent,
            'pendingCount' => $pendingCount,
        ]);
    }

    public function show(Request $request, Purchase $purchase): View
    {
        abort_unless($purchase->user_id === $request->user()->id, 403);

        $purchase->load(['reward', 'processor']);

        return view('user.purchases.show', [
            'purchase' => $purchase,
        ]);
    }

    public function store(StorePurchaseRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $purchase = DB::transaction(function () use ($validated, $user): Purchase {
            $reward = Reward::query()
                ->whereKey($validated['reward_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (! $reward->is_active) {
                throw ValidationException::withMessages([
                    'reward_id' => 'Produk ini sedang tidak tersedia.',
                ]);
            }

            $quantity = (int) $validated['quantity'];

            if ($reward->stock < $quantity) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok produk tidak mencukupi. Sisa stok: '.$reward->stock.'.',
                ]);
            }

            return $user->purchases()->create([
                'reward_id' => $reward->id,
                'quantity' => $quantity,
                'total_price' => $reward->price * $quantity,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
                'status' => PurchaseStatus::Pending,
            ]);
        });

        return redirect()->route('purchases.show', $purchase)
            ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran sesuai instruksi.');
    }
}
