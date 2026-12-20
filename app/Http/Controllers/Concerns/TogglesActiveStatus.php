<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

trait TogglesActiveStatus
{
    protected function toggleModelStatus(Model $model, string $label, string $nameField): string
    {
        $model->update(['status_aktif' => !$model->status_aktif]);
        $status = $model->status_aktif ? 'Aktif' : 'Nonaktif';

        return "Status {$label} \"{$model->{$nameField}}\" diubah menjadi {$status}.";
    }

    protected function validateWithTrim(Request $request, array $rules, array $messages, string $nameField): array
    {
        $validated = $request->validate($rules, $messages);
        $validated[$nameField] = trim($validated[$nameField]);
        $validated['deskripsi'] = isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null;

        return $validated;
    }
}
