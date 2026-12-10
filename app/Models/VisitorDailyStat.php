<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class VisitorDailyStat extends Model
{
    use HasFactory;

    protected $fillable = [
        'stat_date',
        'scope_key',
        'type',
        'job_listing_id',
        'visits',
    ];

    protected function casts(): array
    {
        return [
            'stat_date' => 'date',
            'visits' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<JobListing, $this>
     */
    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    public static function recordVisit(string $type, ?int $jobListingId = null, ?string $date = null): void
    {
        $statDate = $date ?? now()->toDateString();
        $scopeKey = $type === 'job' && $jobListingId !== null
            ? 'job:'.$jobListingId
            : 'global';

        DB::transaction(function () use ($statDate, $scopeKey, $type, $jobListingId) {
            self::query()->insertOrIgnore([
                'stat_date' => $statDate,
                'scope_key' => $scopeKey,
                'type' => $type,
                'job_listing_id' => $type === 'job' ? $jobListingId : null,
                'visits' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            self::query()
                ->where('stat_date', $statDate)
                ->where('scope_key', $scopeKey)
                ->increment('visits', 1, ['updated_at' => now()]);

            if ($type === 'job' && $jobListingId !== null) {
                JobListing::query()
                    ->where('id', $jobListingId)
                    ->increment('views_count');
            }
        });
    }

    /**
     * Build a continuous daily series (zero-filled) for charts.
     *
     * @return array{labels: array<int, string>, values: array<int, int>}
     */
    public static function seriesForScope(string $scopeKey, int $days = 14): array
    {
        $startDate = now()->subDays(max(1, $days) - 1)->startOfDay();

        $rows = self::query()
            ->where('scope_key', $scopeKey)
            ->where('stat_date', '>=', $startDate->toDateString())
            ->get()
            ->keyBy(fn (self $row): string => $row->stat_date->toDateString());

        $labels = [];
        $values = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dateKey = $date->toDateString();
            $labels[] = $date->locale('id')->translatedFormat('d M');
            $values[] = (int) ($rows->get($dateKey)?->visits ?? 0);
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}
