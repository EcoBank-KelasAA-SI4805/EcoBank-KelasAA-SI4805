<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class JenisResiduRequest extends BaseFormRequest
{
    public function rules(): array
    {
        $id = $this->route('jenis_residu');

        return [
            'nama'            => ['required', 'string', 'max:255', Rule::unique('jenis_residu', 'nama')->ignore($id)],
            'alasan'          => ['required', 'string'],
            'cara_penanganan' => ['required', Rule::in(['TPA', 'insinerasi', 'lainnya'])],
            'biaya_per_kg'    => ['required', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return array_merge($this->requiredMessages([
            'nama'         => 'Nama jenis residu',
            'alasan'       => 'Alasan',
            'biaya_per_kg' => 'Biaya per kg',
        ]), [
            'nama.unique'              => 'Nama jenis residu sudah ada.',
            'cara_penanganan.required' => 'Cara penanganan wajib dipilih.',
            'cara_penanganan.in'       => 'Cara penanganan tidak valid.',
            'biaya_per_kg.numeric'     => 'Biaya per kg harus berupa angka.',
            'biaya_per_kg.min'         => 'Biaya per kg tidak boleh negatif.',
        ]);
    }
}
