<?php

namespace App\Http\Requests\Quotation;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateQuotationRequest extends StoreQuotationRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $quotationId = $this->route('quotation')?->id ?? $this->route('quotation');
        $rules['quotation_no'] = ['required', 'string', 'max:100', Rule::unique('quotations', 'quotation_no')->ignore($quotationId)];

        return $rules;
    }
}
