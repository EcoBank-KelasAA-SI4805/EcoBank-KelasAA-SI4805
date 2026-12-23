<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;

trait ReadsFilters
{
    /**
     * Ambil beberapa input teks (sudah di-trim) sesuai urutan kunci.
     *
     * @return array<int, string>
     */
    protected function filterTeks(Request $request, string ...$keys): array
    {
        return array_map(fn (string $key) => $request->string($key)->trim()->toString(), $keys);
    }
}
