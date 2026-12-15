<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $job_listing_id
 * @property int $user_id
 * @property string $application_code
 * @property string $applicant_name
 * @property string $applicant_email
 * @property string $applicant_phone
 * @property string|null $applicant_education
 * @property string|null $applicant_address
 * @property string|null $cover_note
 * @property bool $confirmed_requirements
 * @property string $status
 * @property string|null $admin_notes
 * @property Carbon|null $reviewed_at
 * @property int|null $reviewed_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class JobApplication extends Model
{
    public const STATUS_WAITING = 'Menunggu';

    public const STATUS_PROCESSING = 'Diproses';

    public const STATUS_INTERVIEW = 'Interview';

    public const STATUS_ACCEPTED = 'Diterima';

    public const STATUS_REJECTED = 'Ditolak';

    /**
     * @var array<int, string>
     */
    public const STATUSES = [
        self::STATUS_WAITING,
        self::STATUS_PROCESSING,
        self::STATUS_INTERVIEW,
        self::STATUS_ACCEPTED,
        self::STATUS_REJECTED,
    ];

    protected $fillable = [
        'job_listing_id',
        'user_id',
        'application_code',
        'applicant_name',
        'applicant_email',
        'applicant_phone',
        'applicant_education',
        'applicant_address',
        'cover_note',
        'confirmed_requirements',
        'status',
        'admin_notes',
        'reviewed_at',
        'reviewed_by',
    ];

    protected function casts(): array
    {
        return [
            'confirmed_requirements' => 'boolean',
            'reviewed_at' => 'datetime',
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
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * @return HasMany<JobApplicationAnswer, $this>
     */
    public function answers(): HasMany
    {
        return $this->hasMany(JobApplicationAnswer::class)->orderBy('sort_order')->orderBy('id');
    }

    public static function generateCode(): string
    {
        do {
            $code = 'E57-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
        } while (self::query()->where('application_code', $code)->exists());

        return $code;
    }

    public function statusBadgeColor(): string
    {
        return match ($this->status) {
            self::STATUS_WAITING => 'amber',
            self::STATUS_PROCESSING => 'blue',
            self::STATUS_INTERVIEW => 'indigo',
            self::STATUS_ACCEPTED => 'emerald',
            self::STATUS_REJECTED => 'red',
            default => 'zinc',
        };
    }

    public function statusPublicBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_WAITING => 'bg-amber-50 text-amber-800 border-amber-200',
            self::STATUS_PROCESSING => 'bg-blue-50 text-blue-800 border-blue-200',
            self::STATUS_INTERVIEW => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            self::STATUS_ACCEPTED => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            self::STATUS_REJECTED => 'bg-red-50 text-red-800 border-red-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }
}
