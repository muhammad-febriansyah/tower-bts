<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LumpsumItem;
use App\Models\ShoppingListItem;
use PhpOffice\PhpSpreadsheet\IOFactory;

class LumpsumShoppingListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->importLumpsum();
        $this->importShoppingList();
    }

    private function importLumpsum()
    {
        $this->command->info('Importing Lumpsum Items...');

        $filePath = '/Applications/laravel/tower-bts/Database Lumpsump.xlsx';

        if (!file_exists($filePath)) {
            $this->command->error("File not found: $filePath");
            return;
        }

        $spreadsheet = IOFactory::load($filePath);

        // Read from Sheet2 (index 1)
        $worksheet = $spreadsheet->getSheet(1);

        // Clear existing data (use delete instead of truncate to avoid FK constraint issues)
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        LumpsumItem::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Start from row 3 (row 2 is header, data starts at row 3)
        $rowNumber = 3;
        $importedCount = 0;

        while (true) {
            $description = $worksheet->getCell("C{$rowNumber}")->getCalculatedValue();

            // Stop if description is empty or it's "Total" row
            if (empty($description) || strtolower(trim($description)) === 'total') {
                break;
            }

            $regional = $worksheet->getCell("D{$rowNumber}")->getCalculatedValue();
            $nilaiPerBulan = $worksheet->getCell("E{$rowNumber}")->getCalculatedValue() ?? 0;
            $nilaiPerTahun = $worksheet->getCell("F{$rowNumber}")->getCalculatedValue() ?? 0;

            // Clean numeric values (remove dots for thousands separator)
            $nilaiPerBulan = is_numeric($nilaiPerBulan) ? $nilaiPerBulan : (float)str_replace(['.', ','], ['', '.'], $nilaiPerBulan);
            $nilaiPerTahun = is_numeric($nilaiPerTahun) ? $nilaiPerTahun : (float)str_replace(['.', ','], ['', '.'], $nilaiPerTahun);

            LumpsumItem::create([
                'description' => $description,
                'regional' => $regional,
                'nilai_per_bulan' => $nilaiPerBulan,
                'nilai_per_tahun' => $nilaiPerTahun,
                'is_active' => true,
            ]);

            $importedCount++;
            $rowNumber++;
        }

        $this->command->info("Imported {$importedCount} lumpsum items.");
    }

    private function importShoppingList()
    {
        $this->command->info('Importing Shopping List Items...');

        $filePath = '/Applications/laravel/tower-bts/Database Shoppinglist Maintenance.xlsx';

        if (!file_exists($filePath)) {
            $this->command->error("File not found: $filePath");
            return;
        }

        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();

        // Clear existing data (use delete instead of truncate to avoid FK constraint issues)
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        ShoppingListItem::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Start from row 7 (skip header rows)
        $rowNumber = 7;
        $importedCount = 0;

        while (true) {
            $kodeCor = $worksheet->getCell("B{$rowNumber}")->getCalculatedValue();

            // Stop if kode COR is empty
            if (empty($kodeCor)) {
                break;
            }

            $deskripsi = $worksheet->getCell("C{$rowNumber}")->getCalculatedValue();
            $satuan = $worksheet->getCell("D{$rowNumber}")->getCalculatedValue();

            // Region 1: MALUKU & MALUKU UTARA (columns E, F, G)
            $hargaMaterialMaluku = $worksheet->getCell("E{$rowNumber}")->getCalculatedValue() ?? 0;
            $hargaJasaMaluku = $worksheet->getCell("F{$rowNumber}")->getCalculatedValue() ?? 0;
            $hargaTotalMaluku = $worksheet->getCell("G{$rowNumber}")->getCalculatedValue() ?? 0;

            // Region 2: SULUT - GORONTALO (columns H, I, J)
            $hargaMaterialSulut = $worksheet->getCell("H{$rowNumber}")->getCalculatedValue() ?? 0;
            $hargaJasaSulut = $worksheet->getCell("I{$rowNumber}")->getCalculatedValue() ?? 0;
            $hargaTotalSulut = $worksheet->getCell("J{$rowNumber}")->getCalculatedValue() ?? 0;

            // Insert for Maluku region
            if ($hargaTotalMaluku > 0) {
                ShoppingListItem::create([
                    'kode_cor' => $kodeCor . '-MALUKU',
                    'deskripsi_pekerjaan' => $deskripsi,
                    'satuan' => $satuan,
                    'regional' => 'MALUKU & MALUKU UTARA',
                    'harga_material' => $hargaMaterialMaluku,
                    'harga_jasa' => $hargaJasaMaluku,
                    'harga_total' => $hargaTotalMaluku,
                    'is_active' => true,
                ]);
                $importedCount++;
            }

            // Insert for Sulut region
            if ($hargaTotalSulut > 0) {
                ShoppingListItem::create([
                    'kode_cor' => $kodeCor . '-SULUT',
                    'deskripsi_pekerjaan' => $deskripsi,
                    'satuan' => $satuan,
                    'regional' => 'SULUT - GORONTALO',
                    'harga_material' => $hargaMaterialSulut,
                    'harga_jasa' => $hargaJasaSulut,
                    'harga_total' => $hargaTotalSulut,
                    'is_active' => true,
                ]);
                $importedCount++;
            }

            $rowNumber++;
        }

        $this->command->info("Imported {$importedCount} shopping list items.");
    }
}
