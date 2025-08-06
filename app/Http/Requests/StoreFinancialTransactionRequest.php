<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreFinancialTransactionRequest extends FormRequest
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
            'transaction_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string',
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:255',
            'reference_number' => 'nullable|string|max:255',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
            'amount.required' => 'Jumlah wajib diisi.',
            'amount.min' => 'Jumlah tidak boleh negatif.',
            'description.required' => 'Keterangan wajib diisi.',
            'type.required' => 'Jenis transaksi wajib dipilih.',
            'category.required' => 'Kategori wajib diisi.',
        ];
    }
}