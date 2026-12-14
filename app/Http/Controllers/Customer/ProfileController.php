<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $customer = $request->user()->customer()->firstOrFail();

        return view('customer.profile', [
            'customer' => $customer,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $customer = $user->customer()->firstOrFail();

        $validated = $request->validate([
            'office_name' => ['required', 'string', 'max:150'],
            'pic_name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'employee_count' => ['nullable', 'integer', 'min:1', 'max:50000'],
        ]);

        try {
            DB::transaction(function () use ($user, $customer, $validated) {
                $user->update([
                    'name' => $validated['pic_name'],
                    'phone' => $validated['contact_phone'],
                ]);

                $customer->update([
                    'office_name' => $validated['office_name'],
                    'pic_name' => $validated['pic_name'],
                    'city' => $validated['city'],
                    'address' => $validated['address'],
                    'contact_phone' => $validated['contact_phone'],
                    'employee_count' => $validated['employee_count'] ?? null,
                ]);
            });

            return redirect()->route('customer.profile.edit')
                ->with('success', 'Profil kantor berhasil diperbarui.');
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'Gagal memperbarui profil kantor.');
        }
    }
}
