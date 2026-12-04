<?php

namespace App\Http\Requests\Admin;

use App\Models\DeliveryPolicy;
use App\Services\SettingService;
use App\Support\Text;
use Illuminate\Validation\Rule;

class DeliveryPolicyRequest extends AdminRequest
{
    protected array $booleans = ['is_confirmed', 'is_active'];

    public function rules(): array
    {
        $settings = app(SettingService::class);

        return [
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'package_ids' => ['nullable', 'array'],
            'package_ids.*' => ['integer', Rule::exists('packages', 'id')->whereNull('deleted_at')],
            // Purchase types and meal options come from Konten Website > Pengiriman & Ongkir.
            'purchase_types' => ['nullable', 'array'],
            'purchase_types.*' => ['string', Rule::in(Text::lines($settings->get('order_duration_options')))],
            'meal_options' => ['nullable', 'array'],
            'meal_options.*' => ['string', Rule::in(Text::lines($settings->get('order_meal_options')))],
            'distance_condition' => ['nullable', Rule::in(array_keys(DeliveryPolicy::DISTANCE_CONDITIONS)), 'required_with:distance_km'],
            'distance_km' => ['nullable', 'numeric', 'min:0', 'max:999', 'required_with:distance_condition'],
            'fee_type' => ['required', Rule::in(array_keys(DeliveryPolicy::FEE_TYPES))],
            'fee_amount' => ['nullable', 'integer', 'min:0', 'max:10000000', 'required_if:fee_type,fixed'],
            'fee_unit' => ['nullable', 'string', 'max:30'],
            'min_packages' => ['nullable', 'integer', 'min:1', 'max:999'],
            'is_confirmed' => ['boolean'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }

    public function attributes(): array
    {
        return parent::attributes() + [
            'name' => 'nama kebijakan', 'package_ids' => 'paket', 'purchase_types.*' => 'jenis pembelian',
            'meal_options.*' => 'pilihan jumlah meal', 'distance_condition' => 'kondisi jarak', 'distance_km' => 'batas jarak',
            'fee_type' => 'jenis ongkir', 'fee_amount' => 'nominal ongkir', 'fee_unit' => 'satuan ongkir',
            'min_packages' => 'minimum jumlah paket', 'admin_note' => 'catatan internal',
        ];
    }

    public function messages(): array
    {
        return parent::messages() + ['fee_amount.required_if' => 'Nominal ongkir wajib diisi untuk jenis biaya tetap.'];
    }
}
