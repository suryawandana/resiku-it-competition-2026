<?php

namespace App\Http\Controllers\User;

use App\Enums\DepositStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepositRequest;
use App\Models\WasteCategory;
use App\Models\WasteDeposit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $deposits = $user->wasteDeposits()
            ->with('wasteCategory')
            ->latest()
            ->paginate(8);

        $approvedWeight = (float) $user->wasteDeposits()
            ->where('status', DepositStatus::Approved)
            ->sum('weight');

        $approvedPoints = (int) $user->wasteDeposits()
            ->where('status', DepositStatus::Approved)
            ->sum('points_awarded');

        return view('user.deposits.index', [
            'deposits' => $deposits,
            'approvedWeight' => $approvedWeight,
            'approvedPoints' => $approvedPoints,
        ]);
    }

    public function create(): View
    {
        $categories = WasteCategory::query()->orderBy('name')->get();

        return view('user.deposits.create', [
            'categories' => $categories,
        ]);
    }

    public function store(StoreDepositRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $request->user()->wasteDeposits()->create([
            'waste_category_id' => $validated['waste_category_id'],
            'weight' => $validated['weight'],
            'notes' => $validated['notes'] ?? null,
            'status' => DepositStatus::Pending,
        ]);

        return redirect()->route('deposits.index')
            ->with('success', 'Pengajuan setor sampah berhasil dikirim. Silakan bawa sampah Anda ke bank sampah untuk diverifikasi admin.');
    }

    public function show(Request $request, WasteDeposit $deposit): View
    {
        abort_unless($deposit->user_id === $request->user()->id, 403);

        $deposit->load(['wasteCategory', 'reviewer']);

        return view('user.deposits.show', [
            'deposit' => $deposit,
        ]);
    }
}
