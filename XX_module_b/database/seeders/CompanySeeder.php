<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $path = base_path('companies.csv');
        if (!file_exists($path)) {
            return;
        }

        $csvFile = fopen($path, 'r');
        fgetcsv($csvFile);

        while (($data = fgetcsv($csvFile)) !== false) {
            if (count($data) < 10) {
                continue;
            }

            Company::firstOrCreate(
                ['name' => $data[0]],
                [
                    'address' => $data[1],
                    'telephone' => $data[2],
                    'email' => $data[3],
                    'owner_name' => $data[4],
                    'owner_mobile' => $data[5],
                    'owner_email' => $data[6],
                    'contact_name' => $data[7],
                    'contact_mobile' => $data[8],
                    'contact_email' => $data[9],
                    'is_deactivated' => false,
                ]
            );
        }

        fclose($csvFile);
    }
}
