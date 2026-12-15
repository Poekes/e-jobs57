<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Partner;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $partners = Partner::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Partner $partner): array => [
                'id' => $partner->id,
                'name' => $partner->name,
                'abbr' => $partner->abbr,
                'logo' => $partner->logoUrl(),
            ])
            ->values()
            ->all();

        $jobs = JobListing::query()
            ->with('partner')
            ->where('status', 'Dibuka')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(fn (JobListing $job): array => $job->toPublicArray())
            ->values()
            ->all();

        return view('pages.home', [
            'partners' => $partners,
            'jobs' => $jobs,
            'partnerCount' => count($partners),
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function lowongan(): View
    {
        $partners = Partner::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Partner $partner): array => [
                'id' => $partner->id,
                'name' => $partner->name,
                'abbr' => $partner->abbr,
                'logo' => $partner->logoUrl(),
            ])
            ->values()
            ->all();

        $jobs = JobListing::query()
            ->with('partner')
            ->orderByRaw("CASE WHEN status = 'Dibuka' THEN 0 ELSE 1 END")
            ->orderByDesc('id')
            ->get()
            ->map(fn (JobListing $job): array => $job->toPublicArray())
            ->values()
            ->all();

        return view('pages.lowongan', [
            'partners' => $partners,
            'jobs' => $jobs,
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function lowonganShow(string $slug): View
    {
        $jobModel = JobListing::query()
            ->with('partner')
            ->withCount('applicationFields')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedJobs = JobListing::query()
            ->with('partner')
            ->where('id', '!=', $jobModel->id)
            ->where('status', 'Dibuka')
            ->orderByDesc('id')
            ->limit(3)
            ->get()
            ->map(fn (JobListing $item): array => $item->toPublicArray())
            ->values()
            ->all();

        $existingApplication = null;
        $user = Auth::user();
        if ($user instanceof User && $user->isApplicant()) {
            $existingApplication = JobApplication::query()
                ->where('job_listing_id', $jobModel->id)
                ->where('user_id', $user->id)
                ->first();
        }

        $job = [
            'id' => $jobModel->id,
            'slug' => $jobModel->slug,
            'title' => $jobModel->title,
            'company' => $jobModel->partner->name ?? '-',
            'companyAbbr' => $jobModel->partner->abbr ?? 'PT',
            'companyLogo' => $jobModel->partner?->logoUrl(),
            'location' => $jobModel->location,
            'educationLevel' => $jobModel->education_level,
            'educationText' => $jobModel->education_text,
            'deadline' => $jobModel->formattedDeadline(),
            'status' => $jobModel->status,
            'acceptsOnlineApplications' => (bool) $jobModel->accepts_online_applications,
            'applicationInstructions' => $jobModel->application_instructions,
            'applicationFieldsCount' => (int) ($jobModel->application_fields_count ?? 0),
            'shortQual' => $jobModel->short_qualification,
            'description' => $jobModel->description,
            'qualifications' => $jobModel->qualifications ?? [],
            'documents' => $jobModel->documents ?? [],
        ];

        return view('pages.lowongan-detail', [
            'job' => $job,
            'relatedJobs' => $relatedJobs,
            'existingApplication' => $existingApplication,
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function legalitas(): View
    {
        return view('pages.legalitas', [
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function galeri(): View
    {
        $galleries = Gallery::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Gallery $item): array => $item->toPublicArray())
            ->values()
            ->all();

        return view('pages.galeri', [
            'galleries' => $galleries,
            'categories' => Gallery::CATEGORIES,
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }
}
