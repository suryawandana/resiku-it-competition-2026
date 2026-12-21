<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RewardRequest;
use App\Models\Reward;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RewardController extends Controller
{
    public function index(): View
    {
        $rewards = Reward::query()
            ->withCount('redemptions')
            ->orderBy('points_cost')
            ->paginate(10);

        return view('admin.rewards.index', [
            'rewards' => $rewards,
        ]);
    }

    public function create(): View
    {
        return view('admin.rewards.create', [
            'reward' => new Reward([
                'category' => 'Furnitur',
                'icon' => 'fa-solid fa-chair',
                'price' => 25000,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(RewardRequest $request): RedirectResponse
    {
        Reward::create($request->validated());

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Hadiah berhasil ditambahkan ke katalog.');
    }

    public function edit(Reward $reward): View
    {
        return view('admin.rewards.edit', [
            'reward' => $reward,
        ]);
    }

    public function update(RewardRequest $request, Reward $reward): RedirectResponse
    {
        $reward->update($request->validated());

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Hadiah berhasil diperbarui.');
    }

    public function destroy(Reward $reward): RedirectResponse
    {
        if ($reward->redemptions()->exists()) {
            return redirect()->route('admin.rewards.index')
                ->with('error', 'Hadiah tidak dapat dihapus karena sudah memiliki riwayat penukaran. Nonaktifkan saja hadiah ini.');
        }

        $reward->delete();

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Hadiah berhasil dihapus.');
    }
}
