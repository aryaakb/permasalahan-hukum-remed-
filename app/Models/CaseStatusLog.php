<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CaseStatusLog extends Model
{
    protected $fillable = [
        'legal_case_id',
        'user_id',
        'field_name',
        'old_value',
        'new_value',
        'notes'
    ];

    public function legalCase(): BelongsTo
    {
        return $this->belongsTo(LegalCase::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get formatted field name for display
     */
    public function getFieldDisplayNameAttribute(): string
    {
        $fieldNames = [
            'status' => 'Status',
            'assigned_to' => 'Ditugaskan Kepada',
            'priority' => 'Prioritas',
            'title' => 'Judul',
            'description' => 'Deskripsi',
            'case_type' => 'Jenis Sengketa',
            'notes' => 'Catatan',
            'estimated_resolution_days' => 'Estimasi Hari Penyelesaian'
        ];

        return $fieldNames[$this->field_name] ?? $this->field_name;
    }

    /**
     * Get formatted old value for display
     */
    public function getFormattedOldValueAttribute(): string
    {
        return $this->formatValue($this->old_value, $this->field_name);
    }

    /**
     * Get formatted new value for display
     */
    public function getFormattedNewValueAttribute(): string
    {
        return $this->formatValue($this->new_value, $this->field_name);
    }

    /**
     * Format value based on field type
     */
    private function formatValue($value, $fieldName): string
    {
        if (is_null($value)) return 'Tidak ada';

        switch ($fieldName) {
            case 'status':
                $statusOptions = [
                    'belum_diproses' => 'Belum Diproses',
                    'sedang_diproses' => 'Sedang Diproses',
                    'selesai' => 'Selesai'
                ];
                return $statusOptions[$value] ?? $value;
                
            case 'priority':
                $priorityOptions = [
                    'rendah' => 'Rendah',
                    'sedang' => 'Sedang',
                    'tinggi' => 'Tinggi',
                    'kritis' => 'Kritis'
                ];
                return $priorityOptions[$value] ?? $value;
                
            case 'assigned_to':
                if ($value) {
                    $user = User::find($value);
                    return $user ? $user->name : "User ID: {$value}";
                }
                return 'Belum ditugaskan';
                
            default:
                return $value;
        }
    }
}
