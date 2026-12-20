<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class ResiduRequest extends BaseFormRequest
{
    public function rules(): array
    {
        return [
            'tanggal'         => ['required', 'date'],
            'id_jenis_residu' => ['required', 'exists:jenis_residu,id'],
            'berat_kg'        => ['required', 'numeric', 'min:0.01'],
            'asal'            => ['required', 'string', 'max:255'],
            'status'          => ['sometimes', Rule::in(['ditampung', 'diangkut', 'dibuang'])],
        ];
    }

    public function messages(): array
    {
        return array_merge(
            $this->requiredMessages(['tanggal' => 'Tanggal', 'berat_kg' => 'Berat (kg)', 'asal' => 'Asal']),
            $this->numericMessages('berat_kg', 'Berat', 'Berat harus lebih dari 0.'),
            [
                'tanggal.date'             => 'Format tanggal tidak valid.',
                'id_jenis_residu.required' => 'Jenis residu wajib dipilih.',
                'id_jenis_residu.exists'   => 'Jenis residu tidak ditemukan.',
                'status.in'                => 'Status tidak valid.',
            ]
        );
    }
}
