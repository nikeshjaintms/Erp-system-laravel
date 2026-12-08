<?php

namespace App\Http\Requests\Billing;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBillingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return (new StoreBillingRequest)->rules();
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return (new StoreBillingRequest)->attributes();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StoreBillingRequest)->messages();
    }
}
