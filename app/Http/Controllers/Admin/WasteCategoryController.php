<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\WasteCategoryRequest;
use App\Models\WasteCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WasteCategoryController extends Controller
{
    public function index(): View
    {
        $categories = WasteCategory::query()
            ->withCount('wasteDeposits')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.create', [
            'category' => new WasteCategory([
                'icon' => 'fa-solid fa-recycle',
                'unit' => 'kg',
            ]),
        ]);
    }

    public function store(WasteCategoryRequest $request): RedirectResponse
    {
        WasteCategory::create($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori sampah berhasil ditambahkan.');
    }

    public function edit(WasteCategory $category): View
    {
        return view('admin.categories.edit', [
            'category' => $category,
        ]);
    }

    public function update(WasteCategoryRequest $request, WasteCategory $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori sampah berhasil diperbarui.');
    }

    public function destroy(WasteCategory $category): RedirectResponse
    {
        if ($category->wasteDeposits()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena sudah memiliki riwayat setoran.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori sampah berhasil dihapus.');
    }
}
