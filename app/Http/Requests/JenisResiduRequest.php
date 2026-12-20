<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class JenisResiduRequest extends BaseFormRequest
{
    public const CARA_PENANGANAN_OPTIONS = ['TPA', 'insinerasi', 'lainnya'];

    protected array $requiredLabels = [
        'nama'         => 'Nama jenis residu',
        'alasan'       => 'Alasan',
        'biaya_per_kg' => 'Biaya per kg',
    ];

    protected array $numericMessage = ['biaya_per_kg', 'Biaya per kg', 'Biaya per kg tidak boleh negatif.'];

    protected array $customMessages = [
        'nama.unique'              => 'Nama jenis residu sudah ada.',
        'cara_penanganan.required' => 'Cara penanganan wajib dipilih.',
        'cara_penanganan.in'       => 'Cara penanganan tidak valid.',
    ];

    public function rules(): array
    {
        $id = $this->route('jenis_residu');

        return [
            'nama'            => ['required', 'string', 'max:255', Rule::unique('jenis_residu', 'nama')->ignore($id)],
            'alasan'          => ['required', 'string'],
            'cara_penanganan' => ['required', Rule::in(self::CARA_PENANGANAN_OPTIONS)],
            'biaya_per_kg'    => ['required', 'numeric', 'min:0'],
        ];
    }
}
