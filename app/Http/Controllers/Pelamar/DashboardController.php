<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobApplicationAnswer;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $profile = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);

        $applications = JobApplication::query()
            ->with(['jobListing.partner'])
            ->where('user_id', $user->id)
            ->latest('id')
            ->paginate(10);

        $allCounts = JobApplication::query()
            ->where('user_id', $user->id)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => (int) $allCounts->sum(),
            'waiting' => (int) ($allCounts[JobApplication::STATUS_WAITING] ?? 0),
            'processing' => (int) (($allCounts[JobApplication::STATUS_PROCESSING] ?? 0) + ($allCounts[JobApplication::STATUS_INTERVIEW] ?? 0)),
            'accepted' => (int) ($allCounts[JobApplication::STATUS_ACCEPTED] ?? 0),
        ];

        return view('pages.pelamar.dashboard', [
            'user' => $user,
            'profile' => $profile,
            'applications' => $applications,
            'stats' => $stats,
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function showApplication(Request $request, JobApplication $application): View
    {
        /** @var User $user */
        $user = $request->user();

        if ($application->user_id !== $user->id) {
            abort(403);
        }

        $application->load(['jobListing.partner', 'answers']);

        return view('pages.pelamar.application-show', [
            'application' => $application,
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function downloadFile(Request $request, JobApplication $application, JobApplicationAnswer $answer): StreamedResponse
    {
        /** @var User $user */
        $user = $request->user();

        if ($application->user_id !== $user->id || $answer->job_application_id !== $application->id) {
            abort(403);
        }

        if (! $answer->isFile() || ! $answer->file_path || ! Storage::disk('local')->exists($answer->file_path)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $answer->file_path,
            $answer->file_name ?: basename($answer->file_path)
        );
    }
}
