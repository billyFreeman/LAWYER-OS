<?php

namespace Database\Seeders;

use App\Models\Court;
use Illuminate\Database\Seeder;

class MoroccanCourtsSeeder extends Seeder
{
    public function run(): void
    {
        $courts = [
            // Courts of Appeal (محاكم الاستئناف)
            ['name' => 'محكمة الاستئناف بالدار البيضاء', 'type' => 'appeal', 'city' => 'Casablanca', 'jurisdiction' => 'Casablanca-Settat'],
            ['name' => 'محكمة الاستئناف بالرباط', 'type' => 'appeal', 'city' => 'Rabat', 'jurisdiction' => 'Rabat-Salé-Kénitra'],
            ['name' => 'محكمة الاستئناف بطنجة', 'type' => 'appeal', 'city' => 'Tangier', 'jurisdiction' => 'Tanger-Tétouan-Al Hoceïma'],
            ['name' => 'محكمة الاستئناف بمراكش', 'type' => 'appeal', 'city' => 'Marrakech', 'jurisdiction' => 'Marrakech-Safi'],
            ['name' => 'محكمة الاستئناف بفاس', 'type' => 'appeal', 'city' => 'Fes', 'jurisdiction' => 'Fès-Meknès'],
            ['name' => 'محكمة الاستئناف بأكادير', 'type' => 'appeal', 'city' => 'Agadir', 'jurisdiction' => 'Souss-Massa'],
            ['name' => 'محكمة الاستئناف بتطوان', 'type' => 'appeal', 'city' => 'Tetouan', 'jurisdiction' => 'Tanger-Tétouan-Al Hoceïma'],
            ['name' => 'محكمة الاستئناف بوجدة', 'type' => 'appeal', 'city' => 'Oujda', 'jurisdiction' => 'Oriental'],
            
            // Courts of First Instance (المحاكم الابتدائية)
            ['name' => 'المحكمة الابتدائية بالدار البيضاء', 'type' => 'primary', 'city' => 'Casablanca', 'jurisdiction' => 'Casablanca-Settat'],
            ['name' => 'المحكمة الابتدائية بالرباط', 'type' => 'primary', 'city' => 'Rabat', 'jurisdiction' => 'Rabat-Salé-Kénitra'],
            ['name' => 'المحكمة الابتدائية بطنجة', 'type' => 'primary', 'city' => 'Tangier', 'jurisdiction' => 'Tanger-Tétouan-Al Hoceïma'],
            ['name' => 'المحكمة الابتدائية بتطوان', 'type' => 'primary', 'city' => 'Tetouan', 'jurisdiction' => 'Tanger-Tétouan-Al Hoceïma'],
            ['name' => 'المحكمة الابتدائية بمراكش', 'type' => 'primary', 'city' => 'Marrakech', 'jurisdiction' => 'Marrakech-Safi'],
            ['name' => 'المحكمة الابتدائية بفاس', 'type' => 'primary', 'city' => 'Fes', 'jurisdiction' => 'Fès-Meknès'],
            ['name' => 'المحكمة الابتدائية بأكادير', 'type' => 'primary', 'city' => 'Agadir', 'jurisdiction' => 'Souss-Massa'],
            ['name' => 'المحكمة الابتدائية بتمارة', 'type' => 'primary', 'city' => 'Temara', 'jurisdiction' => 'Rabat-Salé-Kénitra'],
            ['name' => 'المحكمة الابتدائية بسلا', 'type' => 'primary', 'city' => 'Sale', 'jurisdiction' => 'Rabat-Salé-Kénitra'],
            ['name' => 'المحكمة الابتدائية بالقنيطرة', 'type' => 'primary', 'city' => 'Kenitra', 'jurisdiction' => 'Rabat-Salé-Kénitra'],
            ['name' => 'المحكمة الابتدائية بالمحمدية', 'type' => 'primary', 'city' => 'Mohammedia', 'jurisdiction' => 'Casablanca-Settat'],
            
            // Commercial Courts (المحاكم التجارية)
            ['name' => 'المحكمة التجارية بالدار البيضاء', 'type' => 'commercial', 'city' => 'Casablanca', 'jurisdiction' => 'Casablanca-Settat'],
            ['name' => 'المحكمة التجارية بالرباط', 'type' => 'commercial', 'city' => 'Rabat', 'jurisdiction' => 'Rabat-Salé-Kénitra'],
            ['name' => 'المحكمة التجارية بطنجة', 'type' => 'commercial', 'city' => 'Tangier', 'jurisdiction' => 'Tanger-Tétouan-Al Hoceïma'],
            ['name' => 'المحكمة التجارية بفاس', 'type' => 'commercial', 'city' => 'Fes', 'jurisdiction' => 'Fès-Meknès'],
            ['name' => 'المحكمة التجارية بمراكش', 'type' => 'commercial', 'city' => 'Marrakech', 'jurisdiction' => 'Marrakech-Safi'],
            ['name' => 'المحكمة التجارية بأكادير', 'type' => 'commercial', 'city' => 'Agadir', 'jurisdiction' => 'Souss-Massa'],
            
            // Administrative Courts (المحاكم الإدارية)
            ['name' => 'المحكمة الإدارية بالرباط', 'type' => 'administrative', 'city' => 'Rabat', 'jurisdiction' => 'Rabat-Salé-Kénitra'],
            ['name' => 'المحكمة الإدارية بالدار البيضاء', 'type' => 'administrative', 'city' => 'Casablanca', 'jurisdiction' => 'Casablanca-Settat'],
            ['name' => 'المحكمة الإدارية بفاس', 'type' => 'administrative', 'city' => 'Fes', 'jurisdiction' => 'Fès-Meknès'],
            ['name' => 'المحكمة الإدارية بمراكش', 'type' => 'administrative', 'city' => 'Marrakech', 'jurisdiction' => 'Marrakech-Safi'],
            ['name' => 'المحكمة الإدارية بأكادير', 'type' => 'administrative', 'city' => 'Agadir', 'jurisdiction' => 'Souss-Massa'],
            ['name' => 'المحكمة الإدارية بوجدة', 'type' => 'administrative', 'city' => 'Oujda', 'jurisdiction' => 'Oriental'],
        ];

        foreach ($courts as $court) {
            Court::updateOrCreate(
                ['name' => $court['name']],
                [
                    'type' => $court['type'],
                    'city' => $court['city'],
                    'jurisdiction' => $court['jurisdiction'],
                    'tenant_id' => null, // Global shared courts
                ]
            );
        }
    }
}
