<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class PaymentRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'api_token' => ['required', 'integer', 'exists:users,api_token'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'method' => ['required', 'string', 'in:' . implode(',', PaymentMethod::values())],
        ];
    }

    public function messages(): array
    {
        return [
            'api_token.exists' => 'User with the provided api_token not found.',
            'api_token.required' => 'API token is required.',
            'amount.required' => 'Amount is required.',
            'amount.min' => 'Amount is required.',
            'method.required' => 'Amount is required.',
            'method.in' => 'Invalid payment method.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422));
    }
}
