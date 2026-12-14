<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $merchant = $request->user()->merchant()->firstOrFail();

        return view('merchant.profile', [
            'merchant' => $merchant,
            'specialties' => Menu::FOOD_TYPES,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $merchant = $user->merchant()->firstOrFail();

        $validated = $request->validate([
            'pic_name' => ['required', 'string', 'max:120'],
            'company_name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'specialty' => ['required', 'string', 'max:100'],
            'min_order_portions' => ['required', 'integer', 'min:1', 'max:500'],
            'description' => ['nullable', 'string', 'max:1500'],
        ]);

        try {
            DB::transaction(function () use ($user, $merchant, $validated, $request) {
                $user->update([
                    'name' => $validated['pic_name'],
                    'phone' => $validated['contact_phone'],
                ]);

                $merchant->update([
                    'company_name' => $validated['company_name'],
                    'city' => $validated['city'],
                    'address' => $validated['address'],
                    'contact_phone' => $validated['contact_phone'],
                    'contact_email' => $validated['contact_email'] ?? $user->email,
                    'specialty' => $validated['specialty'],
                    'min_order_portions' => $validated['min_order_portions'],
                    'description' => $validated['description'] ?? null,
                    'is_active' => $request->boolean('is_active'),
                ]);
            });

            return redirect()->route('merchant.profile.edit')
                ->with('success', 'Profil perusahaan katering berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal memperbarui profil. Silakan coba kembali.');
        }
    }
}
