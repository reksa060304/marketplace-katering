<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $menus = $request->user()->merchant->menus()->latest()->paginate(10);

        return view('merchant.menus.index', compact('menus'));
    }

    public function create(): View
    {
        return view('merchant.menus.create', ['menu' => new Menu()]);
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['photo'] = $request->file('photo')->store('menus', 'public');

        try {
            $request->user()->merchant->menus()->create($data);
        } catch (Throwable $e) {
            // File yang sudah terlanjur terupload dibersihkan
            Storage::disk('public')->delete($data['photo']);
            report($e);

            return back()->withInput()->with('error', 'Menu gagal disimpan.');
        }

        return redirect()->route('merchant.menus.index')->with('success', 'Menu ditambahkan.');
    }

    public function edit(Request $request, Menu $menu): View
    {
        $this->ensureOwner($request, $menu);

        return view('merchant.menus.edit', compact('menu'));
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $this->ensureOwner($request, $menu);

        $data = $request->validated();
        unset($data['photo']);
        $oldPhoto = $menu->photo;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('menus', 'public');
        }

        try {
            $menu->update($data);
        } catch (Throwable $e) {
            if (isset($data['photo'])) {
                Storage::disk('public')->delete($data['photo']);
            }
            report($e);

            return back()->withInput()->with('error', 'Menu gagal diperbarui.');
        }

        // Foto lama dihapus hanya setelah data baru berhasil tersimpan
        if (isset($data['photo']) && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route('merchant.menus.index')->with('success', 'Menu diperbarui.');
    }

    public function destroy(Request $request, Menu $menu): RedirectResponse
    {
        $this->ensureOwner($request, $menu);
        $menu->delete(); // soft delete

        return redirect()->route('merchant.menus.index')->with('success', 'Menu dihapus.');
    }

    // Mencegah merchant mengubah menu milik merchant lain lewat URL (IDOR)
    private function ensureOwner(Request $request, Menu $menu): void
    {
        abort_unless((int) $menu->merchant_id === $request->user()->merchant->id, 403);
    }
}
