<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MetodePenarikanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_metode'   => ['required', 'string', 'max:100'],
            'kategori'      => ['required', 'string', 'in:transfer,ewallet,tunai'],
            'minimal_tarik' => ['required', 'numeric', 'min:0'],
            'deskripsi'     => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_metode.required'   => 'Nama metode penarikan wajib diisi.',
            'nama_metode.max'        => 'Nama metode penarikan maksimal 100 karakter.',
            'kategori.required'      => 'Kategori jalur penarikan wajib dipilih.',
            'kategori.in'            => 'Kategori jalur harus Tunai, Transfer Bank, atau E-Wallet.',
            'minimal_tarik.required' => 'Minimal penarikan wajib diisi.',
            'minimal_tarik.numeric'  => 'Minimal penarikan harus berupa angka.',
            'minimal_tarik.min'      => 'Minimal penarikan tidak boleh kurang dari 0.',
            'deskripsi.max'          => 'Deskripsi maksimal 500 karakter.',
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
