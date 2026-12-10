<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RewardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_reward' => ['required', 'string', 'max:100'],
            'poin_harga'  => ['required', 'integer', 'min:1'],
            'stok'        => ['required', 'integer', 'min:0'],
            'deskripsi'   => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_reward.required' => 'Nama reward wajib diisi.',
            'nama_reward.max'      => 'Nama reward maksimal 100 karakter.',
            'poin_harga.required'  => 'Poin yang dibutuhkan wajib diisi.',
            'poin_harga.integer'   => 'Poin yang dibutuhkan harus berupa angka bulat.',
            'poin_harga.min'       => 'Poin yang dibutuhkan minimal 1 poin.',
            'stok.required'        => 'Jumlah stok wajib diisi.',
            'stok.integer'         => 'Jumlah stok harus berupa angka bulat.',
            'stok.min'             => 'Jumlah stok tidak boleh kurang dari 0.',
            'deskripsi.max'        => 'Deskripsi maksimal 500 karakter.',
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
