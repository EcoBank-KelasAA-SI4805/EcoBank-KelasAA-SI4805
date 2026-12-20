<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Helper untuk menyusun pesan validasi umum agar tidak berulang.
     */
    protected function requiredMessages(array $labels): array
    {
        $messages = [];
        foreach ($labels as $field => $label) {
            $messages["{$field}.required"] = "{$label} wajib diisi.";
        }

        return $messages;
    }

    /**
     * Helper untuk pesan validasi field angka agar tidak berulang.
     */
    protected function numericMessages(string $field, string $label, string $minMessage): array
    {
        return [
            "{$field}.numeric" => "{$label} harus berupa angka.",
            "{$field}.min"     => $minMessage,
        ];
    }
}
