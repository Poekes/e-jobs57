<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Models\Partner;
use App\Models\VisitorDailyStat;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobListingController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $jobs = JobListing::query()
            ->with('partner')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhereHas('partner', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['Dibuka', 'Ditutup'], true), fn ($query) => $query->where('status', $status))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jobs.index', [
            'jobs' => $jobs,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('admin.jobs.form', [
            'job' => new JobListing([
                'status' => 'Dibuka',
                'education_level' => 'SMA/SMK',
                'deadline' => now()->addMonth()->toDateString(),
            ]),
            'partners' => Partner::query()->orderBy('name')->get(),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateJob($request);

        JobListing::query()->create($this->prepareAttributes($validated));

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Lowongan kerja berhasil ditambahkan.');
    }

    public function edit(JobListing $job): View
    {
        return view('admin.jobs.form', [
            'job' => $job,
            'partners' => Partner::query()->orderBy('name')->get(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, JobListing $job): RedirectResponse
    {
        $validated = $this->validateJob($request, $job);

        $job->update($this->prepareAttributes($validated, $job));

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Lowongan kerja berhasil diperbarui.');
    }

    public function destroy(JobListing $job): RedirectResponse
    {
        $job->delete();

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Lowongan kerja berhasil dihapus.');
    }

    public function stats(JobListing $job): View
    {
        $job->load('partner');
        $scopeKey = 'job:'.$job->id;
        $today = now()->toDateString();

        $todayVisits = (int) (VisitorDailyStat::query()
            ->where('scope_key', $scopeKey)
            ->where('stat_date', $today)
            ->value('visits') ?? 0);

        $last7DaysVisits = (int) VisitorDailyStat::query()
            ->where('scope_key', $scopeKey)
            ->where('stat_date', '>=', now()->subDays(6)->toDateString())
            ->sum('visits');

        $last30DaysVisits = (int) VisitorDailyStat::query()
            ->where('scope_key', $scopeKey)
            ->where('stat_date', '>=', now()->subDays(29)->toDateString())
            ->sum('visits');

        $dailyStats = VisitorDailyStat::query()
            ->where('scope_key', $scopeKey)
            ->orderByDesc('stat_date')
            ->limit(30)
            ->get();

        $jobChart = VisitorDailyStat::seriesForScope($scopeKey, 30);

        return view('admin.jobs.stats', [
            'job' => $job,
            'todayVisits' => $todayVisits,
            'last7DaysVisits' => $last7DaysVisits,
            'last30DaysVisits' => $last30DaysVisits,
            'dailyStats' => $dailyStats,
            'jobChart' => $jobChart,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateJob(Request $request, ?JobListing $job = null): array
    {
        return $request->validate([
            'partner_id' => ['required', 'exists:partners,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('job_listings', 'slug')->ignore($job?->id),
            ],
            'location' => ['required', 'string', 'max:255'],
            'education_level' => ['required', Rule::in(['SMA/SMK', 'D3', 'S1', 'Semua Jurusan'])],
            'education_text' => ['required', 'string', 'max:255'],
            'deadline' => ['required', 'date'],
            'status' => ['required', Rule::in(['Dibuka', 'Ditutup'])],
            'short_qualification' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'qualifications' => ['nullable', 'array'],
            'qualifications.*' => ['nullable', 'string', 'max:255'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['nullable', 'string', 'max:255'],
            'qualifications_text' => ['nullable', 'string'],
            'documents_text' => ['nullable', 'string'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareAttributes(array $validated, ?JobListing $existing = null): array
    {
        $slug = trim((string) ($validated['slug'] ?? ''));
        if ($slug === '') {
            $slug = $this->generateUniqueSlug((string) $validated['title'], $existing?->id);
        }

        $qualifications = isset($validated['qualifications'])
            ? $this->cleanListArray($validated['qualifications'])
            : $this->linesToArray((string) ($validated['qualifications_text'] ?? ''));

        $documents = isset($validated['documents'])
            ? $this->cleanListArray($validated['documents'])
            : $this->linesToArray((string) ($validated['documents_text'] ?? ''));

        return [
            'partner_id' => $validated['partner_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'location' => $validated['location'],
            'education_level' => $validated['education_level'],
            'education_text' => $validated['education_text'],
            'deadline' => $validated['deadline'],
            'status' => $validated['status'],
            'short_qualification' => $validated['short_qualification'],
            'description' => HtmlSanitizer::clean((string) $validated['description']),
            'qualifications' => $qualifications,
            'documents' => $documents,
        ];
    }

    /**
     * @param  array<int, mixed>  $items
     * @return array<int, string>
     */
    private function cleanListArray(array $items): array
    {
        return array_values(array_filter(
            array_map(fn ($item): string => trim((string) $item), $items),
            fn (string $line): bool => $line !== ''
        ));
    }

    /**
     * @return array<int, string>
     */
    private function linesToArray(string $text): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];

        return array_values(array_filter(
            array_map('trim', $lines),
            fn (string $line): bool => $line !== ''
        ));
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        if ($base === '') {
            $base = 'lowongan';
        }

        $slug = $base;
        $counter = 2;

        while (
            JobListing::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
