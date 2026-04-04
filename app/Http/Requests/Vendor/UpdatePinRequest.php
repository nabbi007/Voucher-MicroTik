<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePinRequest extends FormRequest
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
        return [
            'current_pin' => ['required', 'regex:/^\d{4,6}$/'],
            'new_pin' => ['required', 'regex:/^\d{4,6}$/', 'different:current_pin'],
        ];
    }
}

