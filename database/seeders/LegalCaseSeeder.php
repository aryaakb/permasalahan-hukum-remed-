<?php

namespace Database\Seeders;

use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Database\Seeder;

class LegalCaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada users untuk testing
        $admin = User::firstOrCreate(
            ['email' => 'admin@bank.com'],
            [
                'name' => 'Administrator',
                'role' => 'admin',
                'password' => bcrypt('password123')
            ]
        );

        $manager = User::firstOrCreate(
            ['email' => 'manager@bank.com'],
            [
                'name' => 'Manager Legal',
                'role' => 'manager',
                'password' => bcrypt('password123')
            ]
        );

        $user1 = User::firstOrCreate(
            ['email' => 'legal1@bank.com'],
            [
                'name' => 'Staff Legal 1',
                'role' => 'user',
                'password' => bcrypt('password123')
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'legal2@bank.com'],
            [
                'name' => 'Staff Legal 2', 
                'role' => 'user',
                'password' => bcrypt('password123')
            ]
        );

        // Buat sengketa-sengketa sample
        $this->createKasusPidana($admin, $manager, $user1, $user2);
        $this->createKasusLelang($admin, $manager, $user1, $user2);
        $this->createKasusAyda($admin, $manager, $user1, $user2);
        $this->createKasusLainnya($admin, $manager, $user1, $user2);

        $this->command->info('Sample legal cases created successfully!');
    }

    private function createKasusPidana($admin, $manager, $user1, $user2)
    {
        // Kasus Pidana dengan berbagai status
        LegalCase::factory()->pidana()->create([
            'title' => 'Kasus Pidana Penipuan - PT. Maju Bersama',
            'description' => 'Kasus penipuan dengan menggunakan dokumen palsu untuk pengajuan kredit senilai Rp 5.2 miliar. Tersangka telah dilaporkan ke kepolisian dan sedang dalam proses penyidikan.',
            'assigned_to' => $user1->id,
            'created_by' => $manager->id,
            'status' => 'sedang_diproses',
            'priority' => 'kritis',
            'estimated_resolution_days' => 45
        ]);

        LegalCase::factory()->pidana()->create([
            'title' => 'Tindak Pidana Pencucian Uang - CV. Sejahtera',
            'description' => 'Dugaan tindak pidana pencucian uang melalui transaksi mencurigakan senilai Rp 2.8 miliar. Kasus telah dilaporkan ke PPATK dan sedang dalam investigasi.',
            'assigned_to' => $user2->id,
            'created_by' => $admin->id,
            'status' => 'sedang_diproses',
            'priority' => 'kritis'
        ]);

        // Kasus Pidana yang sudah selesai
        LegalCase::factory()->pidana()->completed()->create([
            'title' => 'Penyelesaian Kasus Pemalsuan Dokumen Batch Q3-2024',
            'description' => 'Kasus pemalsuan dokumen yang telah diselesaikan melalui proses hukum. Tersangka telah divonis dan ganti rugi telah diterima.',
            'assigned_to' => $user1->id,
            'created_by' => $manager->id,
            'notes' => 'Berhasil diselesaikan dengan vonis 2 tahun penjara dan ganti rugi 78%'
        ]);
    }

    private function createKasusLelang($admin, $manager, $user1, $user2)
    {
        LegalCase::factory()->lelang()->create([
            'title' => 'Lelang Eksekusi Hak Tanggungan - Rp 500 Juta',
            'description' => 'Proses lelang eksekusi hak tanggungan atas tanah dan bangunan senilai Rp 500 juta. Sedang dalam koordinasi dengan KPKNL untuk proses lelang.',
            'assigned_to' => $user1->id,
            'created_by' => $user2->id,
            'status' => 'sedang_diproses',
            'priority' => 'tinggi'
        ]);

        LegalCase::factory()->lelang()->create([
            'title' => 'Pelelangan Aset Sitaan - Kendaraan Bermotor',
            'description' => 'Proses pelelangan kendaraan bermotor hasil sitaan dari kasus kredit macet. Perlu koordinasi dengan balai lelang untuk proses pelelangan.',
            'assigned_to' => $user2->id,
            'created_by' => $manager->id,
            'status' => 'belum_diproses',
            'priority' => 'sedang'
        ]);
    }

    private function createKasusAyda($admin, $manager, $user1, $user2)
    {
        LegalCase::factory()->create([
            'case_type' => 'AYDA',
            'title' => 'Kasus Ayda - Permasalahan Legal Khusus',
            'description' => 'Kasus kategori Ayda yang memerlukan penanganan khusus sesuai dengan karakteristik permasalahannya. Perlu koordinasi dengan unit terkait untuk penyelesaian.',
            'assigned_to' => $manager->id,
            'created_by' => $admin->id,
            'status' => 'sedang_diproses',
            'priority' => 'tinggi'
        ]);

        LegalCase::factory()->create([
            'case_type' => 'AYDA',
            'title' => 'Ayda - Sengketa Hukum Spesial',
            'description' => 'Kasus Ayda dengan karakteristik khusus yang memerlukan pendekatan penyelesaian berbeda. Sedang dalam tahap analisis dan penyusunan strategi penanganan.',
            'assigned_to' => $user1->id,
            'created_by' => $manager->id,
            'status' => 'sedang_diproses',
            'priority' => 'sedang'
        ]);
    }


    private function createKasusLainnya($admin, $manager, $user1, $user2)
    {
        LegalCase::factory()->create([
            'case_type' => 'LAINNYA',
            'title' => 'Sengketa Kontrak dengan Vendor IT - System Integration',
            'description' => 'Sengketa kontrak sistem integrasi dengan vendor IT. Vendor tidak memenuhi milestone sesuai kontrak dan ada claim penalty. Perlu mediasi dan kemungkinan terminasi kontrak.',
            'assigned_to' => $user1->id,
            'created_by' => $manager->id,
            'status' => 'sedang_diproses',
            'priority' => 'sedang'
        ]);

        // Kasus yang terlambat
        LegalCase::factory()->overdue()->create([
            'case_type' => 'LAINNYA',
            'title' => 'Gugatan Perdata - Wanprestasi Kontrak Sewa Gedung',
            'description' => 'Gugatan perdata dari pemilik gedung terkait wanprestasi kontrak sewa. Bank dianggap melanggar klausul pemeliharaan bangunan. Sedang dalam proses mediasi di pengadilan.',
            'assigned_to' => $user2->id,
            'created_by' => $admin->id,
            'status' => 'sedang_diproses',
            'priority' => 'tinggi'
        ]);

        // Kasus dalam zona bahaya (deadline dekat)
        LegalCase::factory()->create([
            'case_type' => 'LAINNYA',
            'title' => 'Review Kontrak Asuransi Kredit 2025',
            'description' => 'Review dan negosiasi ulang kontrak asuransi kredit untuk tahun 2025. Perlu evaluasi coverage dan penyesuaian premi sesuai portfolio risk saat ini.',
            'assigned_to' => $user1->id,
            'created_by' => $manager->id,
            'status' => 'sedang_diproses',
            'priority' => 'tinggi'
        ]);
    }
}