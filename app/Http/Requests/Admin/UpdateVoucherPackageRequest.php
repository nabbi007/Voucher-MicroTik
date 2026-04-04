<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVoucherPackageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        $packageId = $this->route('package')?->id;

        return [
            'name' => ['sometimes', 'required', 'string', 'max:120', Rule::unique('voucher_packages', 'name')->ignore($packageId)],
            'duration_minutes' => ['sometimes', 'required', 'integer', 'min:1'],
            'wholesale_price' => ['sometimes', 'required', 'numeric', 'min:0.01'],
            'mikrotik_profile' => ['sometimes', 'required', 'string', 'max:120'],
            'data_cap_mb' => ['nullable', 'integer', 'min:1'],
            'download_mbps' => ['nullable', 'integer', 'min:1'],
            'upload_mbps' => ['nullable', 'integer', 'min:1'],
            'status' => ['sometimes', 'required', Rule::in(['ACTIVE', 'INACTIVE'])],
        ];
    }
}

