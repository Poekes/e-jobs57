<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplicationField;
use App\Models\JobListing;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\VisitorDailyStat;
use App\Support\ApplicationFieldHelper;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
            ->withCount('applications')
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
        $defaultTemplate = SiteSetting::getDefaultApplicationFields();

        return view('admin.jobs.form', [
            'job' => new JobListing([
                'status' => 'Dibuka',
                'accepts_online_applications' => true,
                'education_level' => 'SMA/SMK',
                'deadline' => now()->addMonth()->toDateString(),
            ]),
            'partners' => Partner::query()->orderBy('name')->get(),
            'customFields' => $defaultTemplate,
            'defaultTemplateFields' => $defaultTemplate,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateJob($request);

        DB::transaction(function () use ($request, $validated): void {
            $job = JobListing::query()->create($this->prepareAttributes($request, $validated));

            if ($request->exists('custom_fields') || $request->boolean('has_custom_fields_section')) {
                $this->syncApplicationFields($job, $validated['custom_fields'] ?? []);
            }
        });

        return redirect()
            ->route('admin.jobs.index')
            ->with('status', 'Lowongan kerja berhasil ditambahkan.');
    }

    public function edit(JobListing $job): View
    {
        $job->load('applicationFields');

        $customFields = $job->applicationFields
            ->map(fn (JobApplicationField $field): array => [
                'id' => $field->id,
                'label' => $field->label,
                'field_type' => $field->field_type,
                'placeholder' => $field->placeholder,
                'helper_text' => $field->helper_text,
                'options' => $field->options ?? [],
                'is_required' => $field->is_required,
            ])
            ->values()
            ->all();

        return view('admin.jobs.form', [
            'job' => $job,
            'partners' => Partner::query()->orderBy('name')->get(),
            'customFields' => $customFields,
            'defaultTemplateFields' => SiteSetting::getDefaultApplicationFields(),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, JobListing $job): RedirectResponse
    {
        $validated = $this->validateJob($request, $job);

        DB::transaction(function () use ($request, $validated, $job): void {
            $job->update($this->prepareAttributes($request, $validated, $job));

            if ($request->exists('custom_fields') || $request->boolean('has_custom_fields_section')) {
                $this->syncApplicationFields($job, $validated['custom_fields'] ?? []);
            }
        });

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
            'accepts_online_applications' => ['nullable', 'boolean'],
            'application_instructions' => ['nullable', 'string', 'max:2000'],
            'short_qualification' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'qualifications' => ['nullable', 'array'],
            'qualifications.*' => ['nullable', 'string', 'max:255'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['nullable', 'string', 'max:255'],
            'qualifications_text' => ['nullable', 'string'],
            'documents_text' => ['nullable', 'string'],
            'custom_fields' => ['nullable', 'array'],
            'custom_fields.*.id' => ['nullable', 'integer'],
            'custom_fields.*.label' => ['nullable', 'string', 'max:255'],
            'custom_fields.*.field_type' => ['nullable', 'string', 'max:30'],
            'custom_fields.*.placeholder' => ['nullable', 'string', 'max:255'],
            'custom_fields.*.helper_text' => ['nullable', 'string', 'max:500'],
            'custom_fields.*.options_text' => ['nullable', 'string', 'max:2000'],
            'custom_fields.*.is_required' => ['nullable'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareAttributes(Request $request, array $validated, ?JobListing $existing = null): array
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

        $acceptsOnline = $request->has('accepts_online_applications')
            ? $request->boolean('accepts_online_applications')
            : ($existing instanceof JobListing ? $existing->accepts_online_applications : true);

        return [
            'partner_id' => $validated['partner_id'],
            'title' => $validated['title'],
            'slug' => $slug,
            'location' => $validated['location'],
            'education_level' => $validated['education_level'],
            'education_text' => $validated['education_text'],
            'deadline' => $validated['deadline'],
            'status' => $validated['status'],
            'accepts_online_applications' => $acceptsOnline,
            'application_instructions' => isset($validated['application_instructions'])
                ? (trim((string) $validated['application_instructions']) ?: null)
                : $existing?->application_instructions,
            'short_qualification' => $validated['short_qualification'],
            'description' => HtmlSanitizer::clean((string) $validated['description']),
            'qualifications' => $qualifications,
            'documents' => $documents,
        ];
    }

    /**
     * @param  array<int, mixed>  $rawFields
     */
    private function syncApplicationFields(JobListing $job, array $rawFields): void
    {
        $normalized = ApplicationFieldHelper::normalizeFromInput($rawFields);
        $keptIds = [];

        foreach ($normalized as $fieldData) {
            $fieldId = $fieldData['id'];
            unset($fieldData['id']);

            if ($fieldId !== null) {
                $existing = $job->applicationFields()->where('id', $fieldId)->first();
                if ($existing) {
                    $existing->update($fieldData);
                    $keptIds[] = $existing->id;

                    continue;
                }
            }

            $created = $job->applicationFields()->create($fieldData);
            $keptIds[] = $created->id;
        }

        $job->applicationFields()
            ->when($keptIds !== [], fn ($q) => $q->whereNotIn('id', $keptIds))
            ->delete();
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
