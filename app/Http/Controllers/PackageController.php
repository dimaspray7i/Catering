<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Services\SettingService;
use App\Support\Text;
use App\Support\WhatsApp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        return view('pages.packages.index', [
            'packages' => Package::published()->with(['items', 'menus' => fn ($q) => $q->visible()])->ordered()->get(),
        ]);
    }

    public function show(Package $package): View
    {
        abort_unless($package->is_published, 404);

        $package->load(['items', 'menus' => fn ($q) => $q->visible()->with('category')]);

        return view('pages.packages.show', [
            'package' => $package,
            'otherPackages' => Package::published()->with('items')->whereKeyNot($package->id)->ordered()->get(),
        ]);
    }
    /**
     * Builds the WhatsApp message from the optional choices on the package page and redirects to it.
     * Values outside the admin-managed options are ignored instead of rejected.
     */
    public function order(Request $request, Package $package, WhatsApp $wa, SettingService $settings): RedirectResponse
    {
        abort_unless($package->is_published, 404);

        $pick = fn (string $field, string $setting) => in_array($request->query($field), Text::lines($settings->get($setting)), true) ? $request->query($field) : null;
        $quantity = filter_var($request->query('jumlah'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);
        $area = mb_substr(trim(preg_replace('/\s+/', ' ', (string) $request->query('area'))), 0, 100);

        return redirect()->away($wa->orderLink('Paket', $package->name, $package->price, $package->price_unit, [
            'Durasi' => $pick('durasi', 'order_duration_options'),
            'Jumlah meal' => $pick('meal', 'order_meal_options'),
            'Jumlah pesanan' => $quantity ? $quantity.' paket' : null,
            'Area pengiriman' => $area,
        ]));
    }
}
