<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCorrespondenceLetterRequest extends FormRequest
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
            'letter_type' => 'required|in:domicile,event_permit,introduction',
            'resident_id' => 'required|exists:residents,id',
            'recipient' => 'nullable|string|max:255',
            'purpose' => 'required|string',
            'issue_date' => 'required|date',
            'valid_until' => 'nullable|date|after:issue_date',
            'additional_data' => 'nullable|array',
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
            'letter_type.required' => 'Jenis surat wajib dipilih.',
            'resident_id.required' => 'Warga wajib dipilih.',
            'resident_id.exists' => 'Data warga tidak ditemukan.',
            'purpose.required' => 'Tujuan surat wajib diisi.',
            'issue_date.required' => 'Tanggal terbit wajib diisi.',
            'valid_until.after' => 'Tanggal berlaku harus setelah tanggal terbit.',
        ];
    }
}