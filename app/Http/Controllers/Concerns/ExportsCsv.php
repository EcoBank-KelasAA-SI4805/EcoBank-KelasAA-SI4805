<?php

namespace App\Http\Controllers\Concerns;

use Symfony\Component\HttpFoundation\StreamedResponse;

trait ExportsCsv
{
    /**
     * Stream koleksi model (yang memiliki method toCsvRow) sebagai file CSV UTF-8 BOM.
     */
    protected function streamCsvDownload(string $prefix, array $headers, iterable $items): StreamedResponse
    {
        $filename = $prefix . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($headers, $items) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($handle, $headers);

            $no = 1;
            foreach ($items as $item) {
                fputcsv($handle, $item->toCsvRow($no++));
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
