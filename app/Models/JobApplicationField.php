<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $job_listing_id
 * @property string $label
 * @property string $field_type
 * @property string|null $placeholder
 * @property string|null $helper_text
 * @property array<int, string>|null $options
 * @property bool $is_required
 * @property int $sort_order
 */
class JobApplicationField extends Model
{
    /**
     * Supported custom field types for job application forms.
     *
     * @var array<string, string>
     */
    public const FIELD_TYPES = [
        'text' => 'Teks Singkat',
        'textarea' => 'Teks Panjang / Paragraf',
        'number' => 'Angka',
        'date' => 'Tanggal',
        'select' => 'Pilihan Dropdown',
        'radio' => 'Pilihan Tunggal (Radio)',
        'checkbox' => 'Kotak Centang / Persetujuan Syarat',
        'file' => 'Upload Berkas (PDF / Gambar)',
    ];

    protected $fillable = [
        'job_listing_id',
        'label',
        'field_type',
        'placeholder',
        'helper_text',
        'options',
        'is_required',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'is_required' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<JobListing, $this>
     */
    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    /**
     * @return HasMany<JobApplicationAnswer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(JobApplicationAnswer::class);
    }

    public function hasOptions(): bool
    {
        return in_array($this->field_type, ['select', 'radio'], true);
    }

    public function typeLabel(): string
    {
        return self::FIELD_TYPES[$this->field_type] ?? $this->field_type;
    }
}
