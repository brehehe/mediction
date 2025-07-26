<?php

namespace Database\Seeders\CodeSystem\Observation;

use App\Models\Master\CodeSystem\Observation\MasterObservationCode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use League\Csv\Reader;
use Carbon\Carbon;

class CodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = database_path('seeders/csvs/tableConvert.com_ixsmxz.csv');

        if (!File::exists($file)) {
            $this->command->error("File $file tidak ditemukan.");
            return;
        }

        $this->command->info("Memulai seeding data observation codes...");
        $startTime = microtime(true);

        // Method 1: Menggunakan bulk insert dengan chunking (TERCEPAT)
        $this->bulkInsertWithChunking($file);

        // Method 2: Alternative menggunakan League CSV (untuk file besar)
        // $this->bulkInsertWithLeagueCsv($file);

        // Method 3: Alternative menggunakan raw SQL LOAD DATA (MySQL only)
        // $this->loadDataInfile($file);

        $endTime = microtime(true);
        $executionTime = round($endTime - $startTime, 2);
        $this->command->info("Seeding selesai dalam {$executionTime} detik.");
    }

    /**
     * Method 1: Bulk insert dengan chunking
     * Performa: Sangat cepat untuk 1 juta data (2-5 menit)
     */
    private function bulkInsertWithChunking($file)
    {
        $this->command->info("Menggunakan bulk insert dengan chunking...");

        // Disable model events dan timestamps untuk performa maksimal
        MasterObservationCode::unguard();

        // Nonaktifkan foreign key checks sementara
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate table untuk fresh data
        MasterObservationCode::truncate();

        $chunkSize = 1000; // Sesuaikan dengan memory server
        $totalRows = 0;
        $dataChunk = [];

        // Baca file line by line untuk efisiensi memory
        $handle = fopen($file, 'r');
        $header = array_map('trim', str_getcsv(fgets($handle))); // Read header

        while (($row = fgets($handle)) !== false) {
            $data = array_combine($header, str_getcsv($row));

            $dataChunk[] = [
                'code' => $data['LOINC_NUM'] ?? '',
                'display' => $data['LONG_COMMON_NAME'] ?? '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            if (count($dataChunk) >= $chunkSize) {
                DB::table('master_observation_codes')->insert($dataChunk);
                $totalRows += count($dataChunk);
                $this->command->info("Processed {$totalRows} rows...");
                $dataChunk = [];
            }
        }

        // Insert remaining data
        if (!empty($dataChunk)) {
            DB::table('master_observation_codes')->insert($dataChunk);
            $totalRows += count($dataChunk);
        }

        fclose($handle);

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        MasterObservationCode::reguard();

        $this->command->info("Total {$totalRows} rows berhasil diimport.");
    }

    /**
     * Method 2: Menggunakan League CSV untuk file yang sangat besar
     * Performa: Baik untuk file besar dengan kontrol memory yang lebih baik
     */
    private function bulkInsertWithLeagueCsv($file)
    {
        $this->command->info("Menggunakan League CSV reader...");

        // Install dulu: composer require league/csv
        $csv = Reader::createFromPath($file, 'r');
        $csv->setHeaderOffset(0);

        MasterObservationCode::unguard();
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        MasterObservationCode::truncate();

        $chunkSize = 1000;
        $dataChunk = [];
        $totalRows = 0;

        foreach ($csv as $record) {
            $dataChunk[] = [
                'code' => $record['LOINC_NUM'] ?? '',
                'display' => $record['LONG_COMMON_NAME'] ?? '',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            if (count($dataChunk) >= $chunkSize) {
                DB::table('master_observation_codes')->insert($dataChunk);
                $totalRows += count($dataChunk);
                $this->command->info("Processed {$totalRows} rows...");
                $dataChunk = [];
            }
        }

        // Insert remaining data
        if (!empty($dataChunk)) {
            DB::table('master_observation_codes')->insert($dataChunk);
            $totalRows += count($dataChunk);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        MasterObservationCode::reguard();

        $this->command->info("Total {$totalRows} rows berhasil diimport.");
    }

    /**
     * Method 3: LOAD DATA INFILE (MySQL only - TERCEPAT)
     * Performa: Sangat sangat cepat (< 1 menit untuk 1 juta data)
     * Catatan: Memerlukan privilege LOAD DATA dan file harus accessible oleh MySQL server
     */
    private function loadDataInfile($file)
    {
        $this->command->info("Menggunakan LOAD DATA INFILE...");

        // Pastikan file dapat diakses oleh MySQL server
        $tableName = (new MasterObservationCode())->getTable();

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        MasterObservationCode::truncate();

        // Perhatikan: path harus accessible oleh MySQL server
        $sql = "
            LOAD DATA INFILE '{$file}'
            INTO TABLE {$tableName}
            FIELDS TERMINATED BY ','
            OPTIONALLY ENCLOSED BY '\"'
            LINES TERMINATED BY '\n'
            IGNORE 1 LINES
            (code, display)
            SET created_at = NOW(), updated_at = NOW()
        ";

        try {
            DB::statement($sql);
            $count = DB::table($tableName)->count();
            $this->command->info("Berhasil import {$count} rows dengan LOAD DATA INFILE.");
        } catch (\Exception $e) {
            $this->command->error("LOAD DATA INFILE gagal: " . $e->getMessage());
            $this->command->info("Fallback ke bulk insert...");
            $this->bulkInsertWithChunking($file);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Method 4: Parallel processing dengan Queue Jobs
     * Untuk data yang sangat besar, bisa dipecah menjadi jobs
     */
    private function processWithJobs($file)
    {
        $this->command->info("Processing dengan queue jobs...");

        // Bagi file menjadi beberapa chunk
        $chunkSize = 10000;
        $fileChunks = $this->splitFileIntoChunks($file, $chunkSize);

        foreach ($fileChunks as $chunk) {
            // Dispatch job untuk setiap chunk
            // ProcessObservationCodeChunk::dispatch($chunk);
        }
    }

    /**
     * Split file besar menjadi chunks yang lebih kecil
     */
    private function splitFileIntoChunks($file, $chunkSize)
    {
        $chunks = [];
        $handle = fopen($file, 'r');
        $header = fgets($handle); // Skip header

        $chunkData = [$header]; // Include header in each chunk
        $lineCount = 0;
        $chunkIndex = 0;

        while (($line = fgets($handle)) !== false) {
            $chunkData[] = $line;
            $lineCount++;

            if ($lineCount >= $chunkSize) {
                $chunkFile = storage_path("app/chunks/chunk_{$chunkIndex}.csv");
                file_put_contents($chunkFile, implode('', $chunkData));
                $chunks[] = $chunkFile;

                $chunkData = [$header]; // Reset with header
                $lineCount = 0;
                $chunkIndex++;
            }
        }

        // Save remaining data
        if ($lineCount > 0) {
            $chunkFile = storage_path("app/chunks/chunk_{$chunkIndex}.csv");
            file_put_contents($chunkFile, implode('', $chunkData));
            $chunks[] = $chunkFile;
        }

        fclose($handle);
        return $chunks;
    }
}
