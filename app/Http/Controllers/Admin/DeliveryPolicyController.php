<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DeliveryPolicyRequest;
use App\Models\DeliveryPolicy;
use App\Models\Package;
use App\Services\SettingService;
use App\Support\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeliveryPolicyController extends Controller
{
    public function index(): View
    {
        return view('admin.delivery-policies.index', ['policies' => DeliveryPolicy::with('packages')->ordered()->get()]);
    }

    public function create(): View
    {
        return $this->form(new DeliveryPolicy(['is_active' => true, 'fee_type' => 'free', 'sort_order' => DeliveryPolicy::max('sort_order') + 1]));
    }

    public function store(DeliveryPolicyRequest $request): RedirectResponse
    {
        $this->save($request, new DeliveryPolicy);

        return redirect()->route('admin.delivery-policies.index')->with('success', 'Kebijakan ongkir berhasil ditambahkan.');
    }

    public function edit(DeliveryPolicy $deliveryPolicy): View
    {
        return $this->form($deliveryPolicy->load('packages'));
    }

    public function update(DeliveryPolicyRequest $request, DeliveryPolicy $deliveryPolicy): RedirectResponse
    {
        $this->save($request, $deliveryPolicy);

        return redirect()->route('admin.delivery-policies.index')->with('success', 'Kebijakan ongkir berhasil diperbarui.');
    }

    public function destroy(DeliveryPolicy $deliveryPolicy): RedirectResponse
    {
        $deliveryPolicy->delete();

        return back()->with('success', 'Kebijakan ongkir berhasil dihapus.');
    }

    private function form(DeliveryPolicy $policy): View
    {
        $settings = app(SettingService::class);

        return view('admin.delivery-policies.form', [
            'policy' => $policy,
            'packages' => Package::ordered()->get(['id', 'name', 'is_published']),
            'purchaseOptions' => Text::lines($settings->get('order_duration_options')),
            'mealOptions' => Text::lines($settings->get('order_meal_options')),
        ]);
    }

    private function save(DeliveryPolicyRequest $request, DeliveryPolicy $policy): void
    {
        $data = $request->safe()->except('package_ids');
        $data['purchase_types'] = array_values($data['purchase_types'] ?? []) ?: null;
        $data['meal_options'] = array_values($data['meal_options'] ?? []) ?: null;
        // An amount and unit only make sense for a fixed fee.
        if ($data['fee_type'] !== 'fixed') {
            $data['fee_amount'] = null;
            $data['fee_unit'] = null;
        }
        if (empty($data['distance_condition'])) {
            $data['distance_km'] = null;
        }

        DB::transaction(function () use ($policy, $data, $request) {
            $policy->fill($data)->save();
            $policy->packages()->sync($request->validated('package_ids') ?? []);
        });
    }
}
