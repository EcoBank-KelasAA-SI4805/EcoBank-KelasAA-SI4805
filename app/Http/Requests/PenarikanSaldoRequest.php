<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenarikanSaldoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isAdminRoute = $this->routeIs('admin.penarikan-saldo.*');

        return [
            'nasabah_id'          => $isAdminRoute ? ['required', 'exists:nasabah,id'] : ['nullable'],
            'metode_penarikan_id' => ['required', 'exists:metode_penarikans,id'],
            'jumlah'              => ['required', 'numeric', 'min:1'],
            'catatan'             => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'nasabah_id.required'          => 'Nasabah wajib dipilih.',
            'nasabah_id.exists'            => 'Data nasabah tidak ditemukan.',
            'metode_penarikan_id.required' => 'Metode penarikan wajib dipilih.',
            'metode_penarikan_id.exists'   => 'Metode penarikan tidak valid.',
            'jumlah.required'              => 'Nominal penarikan wajib diisi.',
            'jumlah.numeric'               => 'Nominal penarikan harus berupa angka.',
            'jumlah.min'                   => 'Nominal penarikan minimal Rp 1.',
            'catatan.max'                  => 'Catatan maksimal 500 karakter.',
        ];
    }
}