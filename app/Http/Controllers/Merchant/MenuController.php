<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    private function getProfileOrRedirect()
    {
        return auth()->user()->merchantProfile;
    }

    public function index()
    {
        $profile = $this->getProfileOrRedirect();
        if (! $profile) {
            return redirect()->route('merchant.profile.edit')
                ->with('error', 'Lengkapi profil katering terlebih dahulu sebelum mengelola menu.');
        }

        $menus = $profile->menus()->latest()->get();
        return view('merchant.menus.index', compact('menus'));
    }

    public function create()
    {
        if (! $this->getProfileOrRedirect()) {
            return redirect()->route('merchant.profile.edit')
                ->with('error', 'Lengkapi profil katering terlebih dahulu.');
        }

        return view('merchant.menus.create');
    }

    public function store(Request $request)
    {
        $profile = $this->getProfileOrRedirect();
        if (! $profile) {
            return redirect()->route('merchant.profile.edit')
                ->with('error', 'Lengkapi profil katering terlebih dahulu.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('menus', 'public');
        }

        $profile->menus()->create($validated);

        return redirect()->route('merchant.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $this->authorizeOwner($menu);
        return view('merchant.menus.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $this->authorizeOwner($menu);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($menu->photo) {
                Storage::disk('public')->delete($menu->photo);
            }
            $validated['photo'] = $request->file('photo')->store('menus', 'public');
        }

        $menu->update($validated);

        return redirect()->route('merchant.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $this->authorizeOwner($menu);

        if ($menu->photo) {
            Storage::disk('public')->delete($menu->photo);
        }

        $menu->delete();

        return redirect()->route('merchant.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    private function authorizeOwner(Menu $menu): void
    {
        $profile = $this->getProfileOrRedirect();
        if (! $profile || $menu->merchant_profile_id !== $profile->id) {
            abort(403, 'Anda tidak berhak mengubah menu ini.');
        }
    }
}