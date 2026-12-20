<?php

namespace App\Http\Requests;

class PenarikanSaldoRequest extends BaseFormRequest
{
    protected array $requiredLabels = [
        'jumlah' => 'Nominal penarikan',
    ];

    protected array $numericMessage = ['jumlah', 'Nominal penarikan', 'Nominal penarikan minimal Rp 1.'];

    protected array $customMessages = [
        'nasabah_id.required'          => 'Nasabah wajib dipilih.',
        'nasabah_id.exists'            => 'Data nasabah tidak ditemukan.',
        'metode_penarikan_id.required' => 'Metode penarikan wajib dipilih.',
        'metode_penarikan_id.exists'   => 'Metode penarikan tidak valid.',
        'catatan.max'                  => 'Catatan maksimal 500 karakter.',
    ];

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
}
