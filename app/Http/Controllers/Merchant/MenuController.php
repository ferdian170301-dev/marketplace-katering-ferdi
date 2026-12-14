<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $merchant = $request->user()->merchant()->firstOrFail();

        $menus = $merchant->menus()
            ->latest()
            ->paginate(9);

        return view('merchant.menus.index', [
            'merchant' => $merchant,
            'menus' => $menus,
        ]);
    }

    public function create(): View
    {
        return view('merchant.menus.form', [
            'menu' => new Menu(),
            'foodTypes' => Menu::FOOD_TYPES,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $merchant = $request->user()->merchant()->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'food_type' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1200'],
            'price' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'min_portion' => ['required', 'integer', 'min:1', 'max:500'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Foto menu wajib diunggah.',
            'photo.image' => 'File harus berupa gambar (JPG, PNG, atau WEBP).',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        try {
            $photoPath = $request->file('photo')->store('menus', 'public');

            $merchant->menus()->create([
                'name' => $validated['name'],
                'food_type' => $validated['food_type'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'min_portion' => $validated['min_portion'],
                'photo_path' => $photoPath,
                'is_available' => $request->boolean('is_available', true),
            ]);

            return redirect()->route('merchant.menus.index')
                ->with('success', 'Menu baru berhasil ditambahkan ke katalog.');
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan menu.');
        }
    }

    public function edit(Request $request, Menu $menu): View
    {
        $this->authorizeOwner($request, $menu);

        return view('merchant.menus.form', [
            'menu' => $menu,
            'foodTypes' => Menu::FOOD_TYPES,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $this->authorizeOwner($request, $menu);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'food_type' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:1200'],
            'price' => ['required', 'integer', 'min:1000', 'max:10000000'],
            'min_portion' => ['required', 'integer', 'min:1', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        try {
            $photoPath = $menu->photo_path;

            if ($request->hasFile('photo')) {
                $newPath = $request->file('photo')->store('menus', 'public');
                $this->deleteStoredPhotoIfCustom($photoPath);
                $photoPath = $newPath;
            }

            $menu->update([
                'name' => $validated['name'],
                'food_type' => $validated['food_type'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'min_portion' => $validated['min_portion'],
                'photo_path' => $photoPath,
                'is_available' => $request->boolean('is_available'),
            ]);

            return redirect()->route('merchant.menus.index')
                ->with('success', 'Perubahan menu berhasil disimpan.');
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal memperbarui menu.');
        }
    }

    public function destroy(Request $request, Menu $menu): RedirectResponse
    {
        $this->authorizeOwner($request, $menu);

        try {
            $this->deleteStoredPhotoIfCustom($menu->photo_path);
            $menu->delete();

            return redirect()->route('merchant.menus.index')
                ->with('success', 'Menu berhasil dihapus.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Menu gagal dihapus.');
        }
    }

    public function toggleAvailable(Request $request, Menu $menu): JsonResponse|RedirectResponse
    {
        $this->authorizeOwner($request, $menu);

        $menu->update([
            'is_available' => !$menu->is_available,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'is_available' => $menu->is_available,
                'label' => $menu->is_available ? 'Tersedia' : 'Nonaktif',
                'message' => $menu->is_available
                    ? 'Menu diaktifkan dan tampil di katalog.'
                    : 'Menu dinonaktifkan sementara.',
            ]);
        }

        return back()->with('success', 'Status ketersediaan menu diperbarui.');
    }

    private function authorizeOwner(Request $request, Menu $menu): void
    {
        $merchant = $request->user()->merchant()->firstOrFail();
        abort_unless($menu->merchant_id === $merchant->id, 403, 'Anda tidak berhak mengubah menu ini.');
    }

    private function deleteStoredPhotoIfCustom(?string $path): void
    {
        if ($path && !str_starts_with($path, 'images/') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
