<?php

namespace App\Http\Requests\Concerns;

trait TrimsPayload
{
    /**
     * Data tervalidasi dengan field nama dan deskripsi yang sudah di-trim.
     */
    public function payload(): array
    {
        $validated = $this->validated();
        $validated[$this->nameField] = trim($validated[$this->nameField]);
        $validated['deskripsi'] = isset($validated['deskripsi']) ? trim($validated['deskripsi']) : null;

        return $validated;
    }
}
