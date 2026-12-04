<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PackageRequest;
use App\Models\Category;
use App\Models\Package;
use App\Services\ImageService;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(): View
    {
        return view('admin.packages.index', [
            'packages' => Package::withCount(['items', 'menus'])->ordered()->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Package(['is_published' => true, 'sort_order' => Package::max('sort_order') + 1]));
    }

    public function store(PackageRequest $request): RedirectResponse
    {
        $this->save($request, new Package);

        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    public function edit(Package $package): View
    {
        return $this->form($package->load(['items', 'menus']));
    }

    public function update(PackageRequest $request, Package $package): RedirectResponse
    {
        $this->save($request, $package);

        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('admin.packages.index')->with('success', 'Paket berhasil dihapus.');
    }

    private function form(Package $package): View
    {
        return view('admin.packages.form', [
            'package' => $package,
            'categories' => Category::with(['menus' => fn ($q) => $q->ordered()])->ordered()->get(),
            'selectedMenus' => old('menu_ids', $package->exists ? $package->menus->pluck('id')->all() : []),
        ]);
    }

    private function save(PackageRequest $request, Package $package): void
    {
        $data = $request->safe()->except(['image', 'items_text', 'menu_ids', 'proteins']);
        // Dynamic protein rows are stored one per line as "Nama | frekuensi"; empty rows are dropped.
        $data['protein_options'] = collect($request->validated('proteins') ?? [])
            ->map(fn ($row) => [trim((string) ($row['name'] ?? '')), trim((string) ($row['note'] ?? ''))])
            ->filter(fn ($row) => $row[0] !== '')
            ->map(fn ($row) => $row[1] !== '' ? "{$row[0]} | {$row[1]}" : $row[0])
            ->implode("
") ?: null;
        $data['image'] = $this->images->fromRequest($request, 'image', $package->image, 'packages');

        DB::transaction(function () use ($package, $data, $request) {
            $package->fill($data)->save();

            $package->items()->delete();
            foreach (Text::lines($request->validated('items_text')) as $i => $content) {
                $package->items()->create(['content' => mb_substr($content, 0, 255), 'sort_order' => $i]);
            }

            $package->menus()->sync($request->validated('menu_ids') ?? []);
        });
    }
}
