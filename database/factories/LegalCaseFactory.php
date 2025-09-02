<?php

namespace Database\Factories;

use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LegalCase>
 */
class LegalCaseFactory extends Factory
{
    protected $model = LegalCase::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $caseType = $this->faker->randomElement(['PIDANA', 'LELANG', 'AYDA', 'LAINNYA']);
        
        return [
            'case_type' => $caseType,
            'title' => $this->generateCaseTitle($caseType),
            'description' => $this->generateCaseDescription($caseType),
            'status' => $this->faker->randomElement(['belum_diproses', 'sedang_diproses', 'selesai']),
            'priority' => $this->faker->randomElement(['rendah', 'sedang', 'tinggi', 'kritis']),
            'assigned_to' => User::factory(),
            'created_by' => User::factory(),
            'notes' => $this->faker->optional(0.6)->paragraph(),
            'estimated_resolution_days' => $this->faker->optional(0.8)->numberBetween(7, 180),
        ];
    }

    /**
     * Generate judul kasus berdasarkan jenis
     */
    private function generateCaseTitle(string $caseType): string
    {
        $titles = [
            'PIDANA' => [
                'Kasus Pidana {} - Penipuan Nasabah',
                'Tindak Pidana {} - Pencucian Uang',
                'Kasus Kriminal {} - Pemalsuan Dokumen',
                'Pidana {} - Penyalahgunaan Kartu Kredit',
            ],
            'LELANG' => [
                'Lelang Eksekusi {} - Hak Tanggungan',
                'Proses Lelang {} - Agunan Kredit',
                'Lelang {} - Eksekusi Jaminan Bank',
                'Pelelangan {} - Aset Sitaan',
            ],
            'AYDA' => [
                'Kasus Ayda {} - Permasalahan Legal',
                'Ayda {} - Sengketa Hukum',
                'Masalah Ayda {} - Penyelesaian',
                'Kasus Ayda {} - Investigasi',
            ],
            'LAINNYA' => [
                'Kasus Hukum {} - Gugatan Perdata',
                'Sengketa {} dengan Vendor {}',
                'Masalah Legal {} - Kontrak Kerjasama',
                'Kasus {} - Pelanggaran Kontrak',
            ]
        ];

        $template = $this->faker->randomElement($titles[$caseType]);
        
        return str_replace(
            ['{}'],
            [
                $this->faker->randomElement([
                    $this->faker->company,
                    $this->faker->name,
                    $this->faker->city,
                    $this->faker->year
                ])
            ],
            $template
        );
    }

    /**
     * Generate deskripsi kasus berdasarkan jenis
     */
    private function generateCaseDescription(string $caseType): string
    {
        $descriptions = [
            'PIDANA' => 'Kasus pidana yang memerlukan penanganan hukum pidana dan koordinasi dengan pihak kepolisian. Perlu pengumpulan bukti dan proses hukum yang tepat.',
            'LELANG' => 'Proses lelang eksekusi yang memerlukan koordinasi dengan KPKNL dan pihak terkait. Harus mengikuti prosedur lelang yang berlaku.',
            'AYDA' => 'Kasus kategori Ayda yang memerlukan penanganan khusus sesuai dengan karakteristik permasalahannya. Perlu koordinasi dengan unit terkait.',
            'LAINNYA' => 'Kasus hukum lainnya yang memerlukan penanganan khusus dari tim legal. Perlu koordinasi dengan advokat eksternal jika diperlukan.'
        ];

        return $descriptions[$caseType] . ' ' . $this->faker->paragraph();
    }

    /**
     * State untuk kasus yang sudah selesai
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'selesai',
        ]);
    }

    /**
     * State untuk kasus dengan prioritas tinggi
     */
    public function highPriority(): static
    {
        return $this->state(fn (array $attributes) => [
            'priority' => 'tinggi',
        ]);
    }

    /**
     * State untuk kasus yang terlambat
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'sedang_diproses',
        ]);
    }

    /**
     * State untuk kasus pidana
     */
    public function pidana(): static
    {
        return $this->state(fn (array $attributes) => [
            'case_type' => 'PIDANA',
            'title' => $this->generateCaseTitle('PIDANA'),
            'description' => $this->generateCaseDescription('PIDANA'),
            'priority' => 'kritis',
        ]);
    }

    /**
     * State untuk kasus lelang
     */
    public function lelang(): static
    {
        return $this->state(fn (array $attributes) => [
            'case_type' => 'LELANG',
            'title' => $this->generateCaseTitle('LELANG'),
            'description' => $this->generateCaseDescription('LELANG'),
            'priority' => 'tinggi',
        ]);
    }
}
