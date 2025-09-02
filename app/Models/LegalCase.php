<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class LegalCase extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'legal_cases';

    protected $fillable = [
        'case_code',
        'case_type',
        'title',
        'description',
        'status',
        'assigned_to',
        'created_by',
        'notes',
        'priority',
        'estimated_resolution_days'
    ];

    protected $casts = [
        'estimated_resolution_days' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $attributes = [
        'status' => 'belum_diproses',
        'priority' => 'sedang'
    ];

    // Konstanta jenis sengketa
    const CASE_TYPES = [
        'PIDANA' => 'Pidana',
        'LELANG' => 'Lelang',
        'AYDA' => 'Ayda',
        'LAINNYA' => 'Lainnya'
    ];

    // Konstanta filter klasifikasi (untuk filtering saja)
    const CASE_CLASSIFICATIONS = [
        'PERDATA' => 'Perdata',
        'PIDANA' => 'Pidana',
        'LELANG' => 'Lelang',
        'AYDA' => 'Ayda',
        'LAINNYA' => 'Lainnya'
    ];


    // Konstanta status sengketa
    const STATUS_OPTIONS = [
        'belum_diproses' => 'Belum Diproses',
        'sedang_diproses' => 'Sedang Diproses',
        'selesai' => 'Selesai'
    ];

    // Konstanta prioritas
    const PRIORITY_OPTIONS = [
        'rendah' => 'Rendah',
        'sedang' => 'Sedang',
        'tinggi' => 'Tinggi',
        'kritis' => 'Kritis'
    ];

    /**
     * Generate kode sengketa unik dengan format PREFIX-YYYY-MM-XXX
     */
    public function generateCaseCode(): string
    {
        return DB::transaction(function () {
            $tanggal = now();
            $tahun = $tanggal->format('Y');
            $bulan = $tanggal->format('m');
            
            // Get case type code from relationship
            $caseType = CaseType::find($this->case_type);
            if (!$caseType) {
                throw new \Exception('Case type not found for ID: ' . $this->case_type);
            }
            $caseTypeCode = $caseType->code;
            
            // Cari sengketa terakhir dengan pattern case code yang sama di bulan dan tahun ini
            $pattern = "{$caseTypeCode}-{$tahun}-{$bulan}-%";
            $kasusTermakhir = static::where('case_code', 'like', $pattern)
                ->lockForUpdate()
                ->orderBy('case_code', 'desc')
                ->first();

            if ($kasusTermakhir) {
                // Extract nomor urut dari case code terakhir
                preg_match('/-(\d{3})$/', $kasusTermakhir->case_code, $matches);
                $nomorUrutTerakhir = isset($matches[1]) ? (int) $matches[1] : 0;
                $nomorUrut = $nomorUrutTerakhir + 1;
            } else {
                $nomorUrut = 1;
            }

            $caseCode = sprintf('%s-%s-%s-%03d', $caseTypeCode, $tahun, $bulan, $nomorUrut);
            
            // Double check uniqueness
            $existing = static::where('case_code', $caseCode)->first();
            if ($existing) {
                // Generate random suffix if still duplicate
                $caseCode = sprintf('%s-%s-%s-%03d', $caseTypeCode, $tahun, $bulan, rand(100, 999));
            }
            
            return $caseCode;
        });
    }


    /**
     * Validasi data sengketa hukum
     */
    public static function getValidationRules(bool $isUpdate = false): array
    {
        $rules = [
            'case_type' => ['required', Rule::in(array_keys(self::CASE_TYPES))],
            'title' => 'required|string|max:255|min:10',
            'description' => 'required|string|min:20',
            'assigned_to' => 'nullable|exists:users,id',
            'notes' => 'nullable|string|max:1000',
            'status' => [Rule::in(array_keys(self::STATUS_OPTIONS))],
            'priority' => [Rule::in(array_keys(self::PRIORITY_OPTIONS))],
            'estimated_resolution_days' => 'nullable|integer|min:1|max:365'
        ];

        if ($isUpdate) {
            $rules['case_type'] = ['sometimes', Rule::in(array_keys(self::CASE_TYPES))];
            $rules['title'] = 'sometimes|string|max:255|min:10';
            $rules['description'] = 'sometimes|string|min:20';
        }

        return $rules;
    }

    /**
     * Validasi khusus untuk upload dokumen (max 2MB)
     */
    public static function getDocumentValidationRules(): array
    {
        return [
            'document' => 'required|file|max:2048|mimes:pdf,doc,docx,jpg,jpeg,png',
            'document_type' => ['required', Rule::in(array_keys(CaseDocument::DOCUMENT_TYPES))],
            'description' => 'nullable|string|max:500'
        ];
    }




    /**
     * Get case type name
     */
    public function getCaseTypeNameAttribute(): string
    {
        return $this->caseType ? $this->caseType->name : (self::CASE_TYPES[$this->case_type] ?? 'Tidak Diketahui');
    }

    /**
     * Get status name
     */
    public function getStatusNameAttribute(): string
    {
        return self::STATUS_OPTIONS[$this->status] ?? 'Tidak Diketahui';
    }

    /**
     * Get priority name
     */
    public function getPriorityNameAttribute(): string
    {
        return self::PRIORITY_OPTIONS[$this->priority] ?? 'Tidak Diketahui';
    }

    /**
     * Scope untuk filter berdasarkan role user
     */
    public function scopeForUser($query, $user)
    {
        if ($user->role === 'user') {
            return $query->where(function($q) use ($user) {
                $q->where('assigned_to', $user->id)
                  ->orWhere('created_by', $user->id);
            });
        }

        return $query;
    }

    /**
     * Scope untuk kasus yang terlambat
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                    ->where('status', '!=', 'selesai');
    }

    /**
     * Scope untuk kasus dalam zona bahaya
     */
    public function scopeInDangerZone($query)
    {
        return $query->whereBetween('due_date', [now(), now()->addDays(3)])
                    ->where('status', '!=', 'selesai');
    }

    /**
     * Kirim notifikasi progress
     */
    private function sendProgressNotification(int $levelLama, int $levelBaru): void
    {
        // Implementasi notifikasi bisa ditambahkan di sini
        // Misalnya kirim email atau push notification
    }

    // Relationships
    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(CaseDocument::class);
    }

    public function logStatus(): HasMany
    {
        return $this->hasMany(CaseStatusLog::class)->orderBy('created_at', 'desc');
    }

    // Alias untuk compatibility
    public function assignedUser(): BelongsTo
    {
        return $this->penugasan();
    }

    public function creator(): BelongsTo
    {
        return $this->pembuat();
    }

    public function documents(): HasMany
    {
        return $this->dokumen();
    }

    public function statusLogs(): HasMany
    {
        return $this->logStatus();
    }

    public function parties(): HasMany
    {
        return $this->hasMany(CaseParty::class);
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(CaseFeedback::class);
    }

    /**
     * Relationship dengan case type
     */
    public function caseType(): BelongsTo
    {
        return $this->belongsTo(CaseType::class, 'case_type', 'id');
    }

    /**
     * Boot model events
     */
    protected static function boot()
    {
        parent::boot();

        // Generate kode sengketa saat membuat sengketa baru
        static::creating(function ($kasusHukum) {
            if (empty($kasusHukum->case_code)) {
                $kasusHukum->case_code = $kasusHukum->generateCaseCode();
            }

            // Set created_by jika belum ada
            if (empty($kasusHukum->created_by) && auth()->check()) {
                $kasusHukum->created_by = auth()->id();
            }
        });

        // Log perubahan saat update
        static::updating(function ($legalCase) {
            $fieldsToTrack = [
                'status', 'assigned_to', 'title', 
                'description', 'case_type', 'estimated_resolution_days'
            ];

            foreach ($fieldsToTrack as $field) {
                if ($legalCase->isDirty($field)) {
                    CaseStatusLog::create([
                        'legal_case_id' => $legalCase->id,
                        'user_id' => auth()->id() ?? 1, // fallback ke admin jika tidak ada auth
                        'field_name' => $field,
                        'old_value' => $legalCase->getOriginal($field),
                        'new_value' => $legalCase->getAttribute($field),
                        'notes' => "Perubahan {$field} oleh " . (auth()->user()->name ?? 'System')
                    ]);
                }
            }
        });
    }
}
