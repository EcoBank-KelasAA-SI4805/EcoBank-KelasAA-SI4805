<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PesertaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_nasabah' => ['required', 'integer', Rule::exists('nasabah', 'id')->where('role', 'Nasabah')],
        ];
    }

    public function messages(): array
    {
        return [
            'id_nasabah.required' => 'Nasabah wajib dipilih.',
            'id_nasabah.exists'   => 'Nasabah tidak ditemukan.',
        ];
    }
}
