<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;

trait TogglesActiveStatus
{
    protected function toggleModelStatus(Model $model, string $label, string $nameField): string
    {
        $model->update(['status_aktif' => !$model->status_aktif]);
        $status = $model->status_aktif ? 'Aktif' : 'Nonaktif';

        return "Status {$label} \"{$model->{$nameField}}\" diubah menjadi {$status}.";
    }
}
