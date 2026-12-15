<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $job_application_id
 * @property int|null $job_application_field_id
 * @property string $field_label
 * @property string $field_type
 * @property string|null $answer_text
 * @property string|null $file_path
 * @property string|null $file_name
 * @property int $sort_order
 */
class JobApplicationAnswer extends Model
{
    protected $fillable = [
        'job_application_id',
        'job_application_field_id',
        'field_label',
        'field_type',
        'answer_text',
        'file_path',
        'file_name',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<JobApplication, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class, 'job_application_id');
    }

    /**
     * @return BelongsTo<JobApplicationField, $this>
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(JobApplicationField::class, 'job_application_field_id');
    }

    public function isFile(): bool
    {
        return $this->field_type === 'file' && $this->file_path !== null && $this->file_path !== '';
    }
}
