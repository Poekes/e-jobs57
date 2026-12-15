<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class JobListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_id',
        'title',
        'slug',
        'location',
        'education_level',
        'education_text',
        'deadline',
        'status',
        'accepts_online_applications',
        'application_instructions',
        'short_qualification',
        'description',
        'qualifications',
        'documents',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'accepts_online_applications' => 'boolean',
            'qualifications' => 'array',
            'documents' => 'array',
            'views_count' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Partner, $this>
     */
    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * @return HasMany<VisitorDailyStat, $this>
     */
    public function visitorDailyStats(): HasMany
    {
        return $this->hasMany(VisitorDailyStat::class);
    }

    /**
     * @return HasMany<JobApplicationField, $this>
     */
    public function applicationFields(): HasMany
    {
        return $this->hasMany(JobApplicationField::class)->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return HasMany<JobApplication, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function formattedDeadline(): string
    {
        if (! $this->deadline instanceof Carbon) {
            return '';
        }

        return $this->deadline->locale('id')->translatedFormat('d F Y');
    }

    /**
     * Format the job record for the frontend list/preview JSON payload.
     *
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'company' => $this->partner?->name ?? '-',
            'companyAbbr' => $this->partner?->abbr ?? 'PT',
            'companyLogo' => $this->partner?->logoUrl(),
            'location' => $this->location,
            'educationLevel' => $this->education_level,
            'educationText' => $this->education_text,
            'deadline' => $this->formattedDeadline(),
            'status' => $this->status,
            'shortQual' => $this->short_qualification,
        ];
    }
}
