<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRepairLogRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->isAdmin(); }

    public function rules(): array
    {
        return [
            'vendor_name'            => ['required', 'string', 'max:150'],
            'service_date'           => ['required', 'date', 'before_or_equal:today'],
            'actual_cost'            => ['required', 'numeric', 'min:0'],
            'invoice'                => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'mechanic_notes'         => ['nullable', 'string'],
            'odometer_after_service' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
