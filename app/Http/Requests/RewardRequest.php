<?php

namespace App\Http\Requests;

class RewardRequest extends BaseFormRequest
{
    protected array $requiredLabels = [
        'nama_reward' => 'Nama reward',
        'poin_harga'  => 'Poin yang dibutuhkan',
        'stok'        => 'Jumlah stok',
    ];

    protected array $customMessages = [
        'nama_reward.max'    => 'Nama reward maksimal 100 karakter.',
        'poin_harga.integer' => 'Poin yang dibutuhkan harus berupa angka bulat.',
        'poin_harga.min'     => 'Poin yang dibutuhkan minimal 1 poin.',
        'stok.integer'       => 'Jumlah stok harus berupa angka bulat.',
        'stok.min'           => 'Jumlah stok tidak boleh kurang dari 0.',
        'deskripsi.max'      => 'Deskripsi maksimal 500 karakter.',
    ];

    public function rules(): array
    {
        return [
            'nama_reward' => ['required', 'string', 'max:100'],
            'poin_harga'  => ['required', 'integer', 'min:1'],
            'stok'        => ['required', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string', 'max:500'],
        ];
    }

    public function payload(): array
    {
        $validated = $this->validated();
        $validated['nama_reward'] = trim($validated['nama_reward']);
        $validated['deskripsi'] = isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null;

        return $validated;
    }
}