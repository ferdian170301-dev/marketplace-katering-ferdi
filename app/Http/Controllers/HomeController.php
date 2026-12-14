<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Merchant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredMerchants = Merchant::query()
            ->where('is_active', true)
            ->withCount(['menus' => fn ($q) => $q->where('is_available', true)])
            ->with(['menus' => fn ($q) => $q->where('is_available', true)->latest()->take(2)])
            ->latest()
            ->take(6)
            ->get();

        $featuredMenus = Menu::query()
            ->where('is_available', true)
            ->whereHas('merchant', fn ($q) => $q->where('is_active', true))
            ->with('merchant')
            ->latest()
            ->take(6)
            ->get();

        $cities = Merchant::query()
            ->where('is_active', true)
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $stats = [
            'merchants' => Merchant::where('is_active', true)->count(),
            'menus' => Menu::where('is_available', true)->count(),
            'cities' => $cities->count(),
        ];

        return view('home', [
            'featuredMerchants' => $featuredMerchants,
            'featuredMenus' => $featuredMenus,
            'cities' => $cities,
            'foodTypes' => Menu::FOOD_TYPES,
            'stats' => $stats,
        ]);
    }

    public function catalog(Request $request): View|JsonResponse
    {
        $keyword = trim((string) $request->query('q', ''));
        $city = trim((string) $request->query('lokasi', ''));
        $foodType = trim((string) $request->query('jenis_makanan', ''));
        $maxPrice = $request->integer('max_harga');

        $menus = Menu::query()
            ->where('is_available', true)
            ->whereHas('merchant', function ($q) use ($city) {
                $q->where('is_active', true);
                if ($city !== '') {
                    $q->where('city', $city);
                }
            })
            ->with('merchant')
            ->when($foodType !== '', fn ($q) => $q->where('food_type', $foodType))
            ->when($maxPrice > 0, fn ($q) => $q->where('price', '<=', $maxPrice))
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('food_type', 'like', "%{$keyword}%")
                        ->orWhereHas('merchant', fn ($m) => $m
                            ->where('company_name', 'like', "%{$keyword}%")
                            ->orWhere('city', 'like', "%{$keyword}%")
                            ->orWhere('specialty', 'like', "%{$keyword}%"));
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        if ($request->expectsJson()) {
            $isCustomer = (bool) $request->user()?->isCustomer();
            $items = $menus->getCollection()->map(function (Menu $menu) use ($isCustomer) {
                return [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'food_type' => $menu->food_type,
                    'description' => $menu->description,
                    'price' => $menu->price,
                    'formatted_price' => $menu->formatted_price,
                    'min_portion' => $menu->min_portion,
                    'photo_url' => $menu->photo_url,
                    'merchant_name' => $menu->merchant->company_name,
                    'merchant_city' => $menu->merchant->city,
                    'merchant_url' => route('merchants.show', $menu->merchant->slug),
                    'quick_view_url' => route('ajax.menus.show', $menu),
                    'order_url' => $isCustomer
                        ? route('customer.orders.create', ['merchant' => $menu->merchant->slug, 'menu_id' => $menu->id])
                        : route('merchants.show', $menu->merchant->slug),
                    'order_label' => $isCustomer ? 'Pesan Menu' : 'Lihat Katering',
                ];
            });

            return response()->json([
                'total' => $menus->total(),
                'menus' => $items,
            ]);
        }

        $merchants = Merchant::query()
            ->where('is_active', true)
            ->when($city !== '', fn ($q) => $q->where('city', $city))
            ->when($foodType !== '', fn ($q) => $q->whereHas('menus', fn ($m) => $m->where('is_available', true)->where('food_type', $foodType)))
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('company_name', 'like', "%{$keyword}%")
                        ->orWhere('specialty', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhere('city', 'like', "%{$keyword}%");
                });
            })
            ->withCount(['menus' => fn ($q) => $q->where('is_available', true)])
            ->orderBy('company_name')
            ->get();

        $cities = Merchant::query()
            ->where('is_active', true)
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        return view('catalog', [
            'menus' => $menus,
            'merchants' => $merchants,
            'cities' => $cities,
            'foodTypes' => Menu::FOOD_TYPES,
            'filters' => [
                'q' => $keyword,
                'lokasi' => $city,
                'jenis_makanan' => $foodType,
                'max_harga' => $maxPrice > 0 ? $maxPrice : '',
            ],
        ]);
    }

    public function menuQuickView(Request $request, Menu $menu): JsonResponse
    {
        abort_unless($menu->is_available && $menu->merchant?->is_active, 404);
        $menu->load('merchant');

        $isCustomer = (bool) $request->user()?->isCustomer();

        return response()->json([
            'id' => $menu->id,
            'name' => $menu->name,
            'food_type' => $menu->food_type,
            'description' => $menu->description,
            'price' => $menu->price,
            'formatted_price' => $menu->formatted_price,
            'min_portion' => $menu->min_portion,
            'photo_url' => $menu->photo_url,
            'merchant' => [
                'name' => $menu->merchant->company_name,
                'city' => $menu->merchant->city,
                'specialty' => $menu->merchant->specialty,
                'min_order_portions' => $menu->merchant->min_order_portions,
                'url' => route('merchants.show', $menu->merchant->slug),
            ],
            'order_url' => $isCustomer
                ? route('customer.orders.create', ['merchant' => $menu->merchant->slug, 'menu_id' => $menu->id])
                : route('merchants.show', $menu->merchant->slug),
            'order_label' => $isCustomer ? 'Lanjut Pesan Menu Ini' : 'Buka Profil Katering',
        ]);
    }

    public function merchantDetail(string $slug): View
    {
        $merchant = Merchant::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with(['menus' => fn ($q) => $q->where('is_available', true)->orderBy('food_type')->orderBy('name')])
            ->firstOrFail();

        return view('merchant-detail', [
            'merchant' => $merchant,
        ]);
    }
}
