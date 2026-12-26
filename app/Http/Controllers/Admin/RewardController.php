<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RewardRequest;
use App\Models\Reward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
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
                'price' => 25000,
                'is_active' => true,
            ]),
        ]);
    }

    public function store(RewardRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['image'] = $request->file('image')->store('rewards', 'uploads');

        Reward::create($validated);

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
        $validated = $request->validated();
        unset($validated['image']);

        if ($request->hasFile('image')) {
            if ($reward->image) {
                Storage::disk('uploads')->delete($reward->image);
            }

            $validated['image'] = $request->file('image')->store('rewards', 'uploads');
        }

        $reward->update($validated);

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Hadiah berhasil diperbarui.');
    }

    public function destroy(Reward $reward): RedirectResponse
    {
        if ($reward->redemptions()->exists() || $reward->purchases()->exists()) {
            return redirect()->route('admin.rewards.index')
                ->with('error', 'Hadiah tidak dapat dihapus karena sudah memiliki riwayat penukaran atau pembelian. Nonaktifkan saja hadiah ini.');
        }

        if ($reward->image) {
            Storage::disk('uploads')->delete($reward->image);
        }

        $reward->delete();

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Hadiah berhasil dihapus.');
    }
}
