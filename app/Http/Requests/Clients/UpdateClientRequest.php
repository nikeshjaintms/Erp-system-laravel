<?php

namespace App\Http\Requests\Clients;

use App\Models\clients;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('access-clients') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('gst_number')) {
            $this->merge([
                'gst_number' => strtoupper(trim((string) $this->input('gst_number'))),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var clients|string|null $client */
        $client = $this->route('client');
        $clientId = $client instanceof clients ? $client->id : $client;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email:filter', 'max:255', Rule::unique('clients', 'email')->ignore($clientId)],
            'phone' => ['required', 'digits:10'],
            'gst_number' => ['nullable', 'string', 'max:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/'],
            'permanent_address' => ['nullable', 'string', 'max:1000'],
            'site_address' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Custom validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The Client / Company Name field is required.',
            'name.max' => 'The Client / Company Name cannot exceed 255 characters.',
            'email.required' => 'The Client Email Address field is required.',
            'email.email' => 'Please provide a valid email address (e.g. client@company.com).',
            'email.unique' => 'This email address is already associated with an existing client.',
            'email.max' => 'The Email Address cannot exceed 255 characters.',
            'phone.required' => 'The Phone Number field is required.',
            'phone.digits' => 'The Phone Number must be exactly 10 digits (e.g. 9876543210).',
            'gst_number.max' => 'The GST Number must not exceed 15 characters.',
            'gst_number.regex' => 'The GST Number format is invalid (e.g. 24ABCDE1234F1Z5).',
            'permanent_address.max' => 'The Permanent Address cannot exceed 1000 characters.',
            'site_address.max' => 'The Site Address cannot exceed 1000 characters.',
        ];
    }
}
