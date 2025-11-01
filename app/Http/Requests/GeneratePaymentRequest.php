<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GeneratePaymentRequest extends FormRequest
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
            'reference' => 'required|string',
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|size:3',
            'sender_account_number' => 'required|string',
            'receiver_bank_code' => 'required|string',
            'receiver_account_number' => 'required|string',
            'beneficiary_name' => 'required|string',
            'notes' => 'sometimes|array',
            'notes.*' => 'string',
            'payment_type' => 'sometimes|string',
            'charge_details' => 'sometimes|string',
        ];
    }
}
