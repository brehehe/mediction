<?php

namespace App\Traits\Console;

use App\Models\Company\Company;

trait ReadsImportCsv
{
    /**
     * Resolve an absolute or base-relative CSV file path.
     */
    protected function resolvePath(string $path): string
    {
        if (str_starts_with($path, '/')) {
            return $path;
        }

        return base_path($path);
    }

    /**
     * Resolve the target company by UUID, falling back to the main or first company.
     */
    protected function resolveCompany(?string $companyId): ?Company
    {
        if ($companyId) {
            return Company::find($companyId);
        }

        return Company::where('is_main', true)->first() ?? Company::first();
    }

    /**
     * Read CSV rows keyed by normalized lowercase header names.
     *
     * @return array<int, array<string, string>>|null
     */
    protected function readCsvRows(string $filePath): ?array
    {
        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            return null;
        }

        try {
            $rawHeaders = fgetcsv($handle);
            if ($rawHeaders === false) {
                return null;
            }

            $headers = array_map(function ($header, $idx): string {
                $clean = (string) $header;
                if ($idx === 0) {
                    $clean = preg_replace('/^\xEF\xBB\xBF/', '', $clean) ?? $clean;
                }

                return mb_strtolower(trim($clean));
            }, $rawHeaders, array_keys($rawHeaders));

            $rows = [];
            $headerCount = count($headers);

            while (($values = fgetcsv($handle)) !== false) {
                if ($values === [null] || $values === []) {
                    continue;
                }

                $padded = array_pad(array_slice($values, 0, $headerCount), $headerCount, '');
                $rows[] = array_combine($headers, $padded);
            }

            return $rows;
        } finally {
            fclose($handle);
        }
    }
}
