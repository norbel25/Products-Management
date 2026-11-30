<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Company;
use App\Models\Product;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $company = Company::firstOrCreate(
            ['name' => 'Euro Expo'],
            [
                'address' => "Boulevard de l'Europe, 69680 Chassieu, France",
                'telephone' => '+33 1 41 56 78 00',
                'email' => 'mail.customerservice.hdq@example.com',
                'owner_name' => 'Benjamin Smith',
                'owner_mobile' => '+33 6 12 34 56 78',
                'owner_email' => 'b.smith@example.com',
                'contact_name' => 'Marie Dubois',
                'contact_mobile' => '+33 6 98 76 54 32',
                'contact_email' => 'm.dubois@example.com',
                'is_deactivated' => false,
            ]
        );

        Product::updateOrCreate(
            ['gtin' => '03000123456789'],
            [
                'company_id' => $company->id,
                'name_en' => 'Organic Apple Juice',
                'name_fr' => 'Jus de pomme biologique',
                'description_en' => "Our organic apple juice is pressed from 100% fresh organic apples, with no added sugars or preservatives. Rich in vitamin C and antioxidants, it's an ideal choice for your daily healthy diet.",
                'description_fr' => "Notre jus de pomme biologique est pressé à partir de 100% de pommes biologiques fraîches, sans sucre ajouté ni conservateurs. Riche en vitamine C et en antioxydants, c'est le choix idéal pour votre alimentation quotidienne saine.",
                'brand' => 'Green Orchard',
                'country_of_origin' => 'France',
                'gross_weight' => 1.1,
                'net_content_weight' => 1.0,
                'weight_unit' => 'L',
                'is_hidden' => false,
            ]
        );

        $this->call([
            CompanySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
