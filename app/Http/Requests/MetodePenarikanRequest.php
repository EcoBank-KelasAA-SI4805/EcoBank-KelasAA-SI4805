<?php

namespace App\Http\Requests;

class MetodePenarikanRequest extends BaseFormRequest
{
    protected array $requiredLabels = [
        'nama_metode'   => 'Nama metode penarikan',
        'kategori'      => 'Kategori jalur penarikan',
        'minimal_tarik' => 'Minimal penarikan',
    ];

    protected array $numericMessage = [
        'minimal_tarik',
        'Minimal penarikan',
        'Minimal penarikan tidak boleh kurang dari 0.',
    ];

    protected array $customMessages = [
        'nama_metode.max' => 'Nama metode penarikan maksimal 100 karakter.',
        'kategori.in'     => 'Kategori jalur harus Tunai, Transfer Bank, atau E-Wallet.',
        'deskripsi.max'   => 'Deskripsi maksimal 500 karakter.',
    ];

    public function rules(): array
    {
        return [
            'nama_metode'   => ['required', 'string', 'max:100'],
            'kategori'      => ['required', 'string', 'in:transfer,ewallet,tunai'],
            'minimal_tarik' => ['required', 'numeric', 'min:0'],
            'deskripsi'     => ['nullable', 'string', 'max:500'],
        ];
    }

    public function payload(): array
    {
        $validated = $this->validated();
        $validated['nama_metode'] = trim($validated['nama_metode']);
        $validated['deskripsi'] = isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null;

        return $validated;
    }
}