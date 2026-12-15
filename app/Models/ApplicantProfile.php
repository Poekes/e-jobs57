<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $nik
 * @property string|null $birth_place
 * @property Carbon|null $birth_date
 * @property string|null $gender
 * @property string|null $education_level
 * @property string|null $major
 * @property string|null $address
 * @property string|null $experience_summary
 * @property string|null $default_cv_path
 * @property string|null $default_cv_name
 */
class ApplicantProfile extends Model
{
    protected $fillable = [
        'user_id',
        'nik',
        'birth_place',
        'birth_date',
        'gender',
        'education_level',
        'major',
        'address',
        'experience_summary',
        'default_cv_path',
        'default_cv_name',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function completenessPercentage(): int
    {
        $fields = [
            $this->nik,
            $this->birth_place,
            $this->birth_date?->format('Y-m-d'),
            $this->gender,
            $this->education_level,
            $this->major,
            $this->address,
            $this->default_cv_path,
        ];

        $filled = count(array_filter($fields, fn ($v): bool => trim((string) $v) !== ''));

        return (int) round(($filled / count($fields)) * 100);
    }
}
