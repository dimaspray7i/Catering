<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PromotionRequest;
use App\Models\Promotion;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function __construct(private ImageService $images) {}

    public function index(): View
    {
        return view('admin.promotions.index', ['promotions' => Promotion::ordered()->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.promotions.form', ['promotion' => new Promotion(['is_active' => true])]);
    }

    public function store(PromotionRequest $request): RedirectResponse
    {
        $this->save($request, new Promotion);

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promotion $promotion): View
    {
        return view('admin.promotions.form', ['promotion' => $promotion]);
    }

    public function update(PromotionRequest $request, Promotion $promotion): RedirectResponse
    {
        $this->save($request, $promotion);

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $this->images->delete($promotion->image);
        $promotion->delete();

        return back()->with('success', 'Promo berhasil dihapus.');
    }

    private function save(PromotionRequest $request, Promotion $promotion): void
    {
        $data = $request->safe()->except('image');
        $data['image'] = $this->images->fromRequest($request, 'image', $promotion->image, 'promotions', 1600);

        $promotion->fill($data)->save();
    }
}
