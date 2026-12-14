<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password tidak sesuai.']);
        }

        $request->session()->regenerate();

        return $this->redirectByRole($request->user());
    }

    public function showRegisterMerchant(): View
    {
        return view('auth.register-merchant');
    }

    public function registerMerchant(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'company_name' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'specialty' => ['required', 'string', 'max:100'],
            'min_order_portions' => ['required', 'integer', 'min:1', 'max:500'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        try {
            $user = DB::transaction(function () use ($validated) {
                $user = User::create([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'merchant',
                    'phone' => $validated['contact_phone'],
                ]);

                $baseSlug = Str::slug($validated['company_name']) ?: 'katering';
                $slug = $baseSlug;
                $counter = 1;
                while (Merchant::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                Merchant::create([
                    'user_id' => $user->id,
                    'company_name' => $validated['company_name'],
                    'slug' => $slug,
                    'city' => $validated['city'],
                    'address' => $validated['address'],
                    'contact_phone' => $validated['contact_phone'],
                    'contact_email' => $validated['email'],
                    'specialty' => $validated['specialty'],
                    'description' => $validated['description'] ?? null,
                    'min_order_portions' => $validated['min_order_portions'],
                    'is_active' => true,
                ]);

                return $user;
            });

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('merchant.dashboard')
                ->with('success', 'Registrasi katering berhasil! Silakan mulai tambahkan menu makan siang Anda.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Terjadi kendala saat menyimpan data pendaftaran. Silakan coba lagi.');
        }
    }

    public function showRegisterCustomer(): View
    {
        return view('auth.register-customer');
    }

    public function registerCustomer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'office_name' => ['required', 'string', 'max:150'],
            'pic_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:500'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'employee_count' => ['nullable', 'integer', 'min:1', 'max:50000'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        try {
            $user = DB::transaction(function () use ($validated) {
                $user = User::create([
                    'name' => $validated['pic_name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'customer',
                    'phone' => $validated['contact_phone'],
                ]);

                Customer::create([
                    'user_id' => $user->id,
                    'office_name' => $validated['office_name'],
                    'pic_name' => $validated['pic_name'],
                    'city' => $validated['city'],
                    'address' => $validated['address'],
                    'contact_phone' => $validated['contact_phone'],
                    'employee_count' => $validated['employee_count'] ?? null,
                ]);

                return $user;
            });

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('customer.dashboard')
                ->with('success', 'Selamat datang! Akun kantor Anda siap digunakan untuk memesan katering.');
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Terjadi kendala saat menyimpan pendaftaran kantor. Silakan coba lagi.');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function redirectByRole(User $user): RedirectResponse
    {
        if ($user->isMerchant()) {
            return redirect()->intended(route('merchant.dashboard'));
        }

        return redirect()->intended(route('customer.dashboard'));
    }
}
