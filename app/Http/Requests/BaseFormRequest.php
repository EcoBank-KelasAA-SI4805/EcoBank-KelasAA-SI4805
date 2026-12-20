<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseFormRequest extends FormRequest
{
    /**
     * Label field yang wajib diisi (field => label).
     */
    protected array $requiredLabels = [];

    /**
     * Pesan validasi angka: [field, label, pesan_min] atau array kosong.
     */
    protected array $numericMessage = [];

    /**
     * Pesan validasi tambahan khusus subclass.
     */
    protected array $customMessages = [];

    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        $messages = [];
        foreach ($this->requiredLabels as $field => $label) {
            $messages["{$field}.required"] = "{$label} wajib diisi.";
        }

        if (count($this->numericMessage) === 3) {
            [$field, $label, $minMsg] = $this->numericMessage;
            $messages["{$field}.numeric"] = "{$label} harus berupa angka.";
            $messages["{$field}.min"] = $minMsg;
        }

        return array_merge($messages, $this->customMessages);
    }
}
