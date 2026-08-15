<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRepairRequestRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->isAdmin(); }

    public function rules(): array
    {
        return [
            'asset_id'       => ['required', 'exists:assets,id'],
            'priority'       => ['required', 'in:Rendah,Sedang,Tinggi'],
            'type'           => ['nullable', 'in:corrective,preventive'],
            'description'    => ['required', 'string', 'min:10'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
