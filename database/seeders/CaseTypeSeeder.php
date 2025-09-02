<?php

namespace Database\Seeders;

use App\Models\CaseType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CaseTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing case types
        CaseType::truncate();
        
        // Get first admin user or create one if doesn't exist
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::factory()->create([
                'name' => 'Administrator',
                'email' => 'admin@bkk.com',
                'role' => 'admin',
            ]);
        }

        $caseTypes = [
            [
                'code' => 'PERDATA',
                'name' => 'Perdata',
                'description' => 'Semua kasus hukum perdata dan umum.',
                'sort_order' => 1,
            ],
            [
                'code' => 'PIDANA',
                'name' => 'Pidana',
                'description' => 'Kasus hukum pidana dan tindak pidana.',
                'sort_order' => 2,
            ],
            [
                'code' => 'LELANG',
                'name' => 'Lelang',
                'description' => 'Sengketa terkait lelang dan eksekusi.',
                'sort_order' => 3,
            ],
            [
                'code' => 'AYDA',
                'name' => 'Ayda',
                'description' => 'Sengketa kategori Ayda.',
                'sort_order' => 4,
            ],
            [
                'code' => 'MOU',
                'name' => 'MOU',
                'description' => 'Memorandum of Understanding (MOU) dan perjanjian kerjasama.',
                'sort_order' => 5,
            ],
            [
                'code' => 'KONTRAK',
                'name' => 'Kontrak',
                'description' => 'Kontrak dan perjanjian bisnis.',
                'sort_order' => 6,
            ],
            [
                'code' => 'LAINNYA',
                'name' => 'Lainnya',
                'description' => 'Sengketa lainnya yang tidak termasuk kategori di atas.',
                'sort_order' => 7,
            ],
        ];

        foreach ($caseTypes as $caseTypeData) {
            CaseType::create([
                'code' => $caseTypeData['code'],
                'name' => $caseTypeData['name'],
                'description' => $caseTypeData['description'],
                'sort_order' => $caseTypeData['sort_order'],
                'is_active' => true,
                'created_by' => $admin->id,
            ]);
        }
    }
}
