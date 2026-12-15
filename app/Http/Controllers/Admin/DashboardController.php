<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\Partner;
use App\Models\User;
use App\Models\VisitorDailyStat;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $stats = [
            'open_jobs' => JobListing::query()->where('status', 'Dibuka')->count(),
            'closed_jobs' => JobListing::query()->where('status', 'Ditutup')->count(),
            'partners' => Partner::query()->where('is_active', true)->count(),
            'galleries' => Gallery::query()->where('is_active', true)->count(),
            'total_applicants' => User::query()->where('role', User::ROLE_APPLICANT)->count(),
            'total_applications' => JobApplication::query()->count(),
            'pending_applications' => JobApplication::query()->where('status', JobApplication::STATUS_WAITING)->count(),
            'today_visitors' => (int) (VisitorDailyStat::query()
                ->where('scope_key', 'global')
                ->where('stat_date', $today)
                ->value('visits') ?? 0),
            'total_visitors' => (int) VisitorDailyStat::query()
                ->where('scope_key', 'global')
                ->sum('visits'),
        ];

        $recentApplications = JobApplication::query()
            ->with(['jobListing.partner'])
            ->latest('id')
            ->limit(6)
            ->get();

        $globalChart = VisitorDailyStat::seriesForScope('global', 14);

        $topJobs = JobListing::query()
            ->orderByDesc('views_count')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $topJobsChart = [
            'labels' => $topJobs->map(fn (JobListing $job): string => Str::limit($job->title, 28))->values()->all(),
            'values' => $topJobs->map(fn (JobListing $job): int => (int) ($job->views_count ?? 0))->values()->all(),
        ];

        return view('dashboard', [
            'stats' => $stats,
            'recentApplications' => $recentApplications,
            'globalChart' => $globalChart,
            'topJobsChart' => $topJobsChart,
        ]);
    }
}
