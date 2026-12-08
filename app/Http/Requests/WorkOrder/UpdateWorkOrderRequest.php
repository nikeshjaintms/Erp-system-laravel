<?php

namespace App\Http\Requests\WorkOrder;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-operations') ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = (new StoreWorkOrderRequest)->rules();

        $workOrderId = $this->route('work_order')?->id ?? $this->route('work_order');
        $rules['work_order_no'] = ['required', 'string', 'max:100', Rule::unique('work_orders', 'work_order_no')->ignore($workOrderId)];

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return (new StoreWorkOrderRequest)->attributes();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return (new StoreWorkOrderRequest)->messages();
    }
}
