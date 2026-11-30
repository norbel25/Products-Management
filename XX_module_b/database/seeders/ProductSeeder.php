<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path('products.csv');
        if (!file_exists($path)) {
            return;
        }

        $companyIds = Company::where('name', '!=', 'Euro Expo')
            ->orderBy('id')
            ->pluck('id')
            ->all();

        if (empty($companyIds)) {
            $companyIds = Company::orderBy('id')->pluck('id')->all();
        }

        if (empty($companyIds)) {
            return;
        }

        $csvFile = fopen($path, 'r');
        fgetcsv($csvFile);

        $rowIndex = 0;
        while (($data = fgetcsv($csvFile)) !== false) {
            if (count($data) < 10) {
                continue;
            }

            $companyId = $companyIds[$rowIndex % count($companyIds)];
            $rowIndex++;

            Product::updateOrCreate(
                ['gtin' => $data[0]],
                [
                    'company_id' => $companyId,
                    'name_en' => $data[1],
                    'description_en' => $data[2],
                    'description_fr' => $data[3],
                    'name_fr' => $data[4],
                    'brand' => $data[5],
                    'country_of_origin' => $data[6],
                    'gross_weight' => (float) $data[7],
                    'net_content_weight' => (float) $data[8],
                    'weight_unit' => $data[9],
                    'is_hidden' => false,
                ]
            );
        }

        fclose($csvFile);
    }
}
