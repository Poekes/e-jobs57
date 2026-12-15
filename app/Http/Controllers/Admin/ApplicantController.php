<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicantController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $applicants = User::query()
            ->where('role', User::ROLE_APPLICANT)
            ->with('applicantProfile')
            ->withCount('jobApplications')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.applicants.index', [
            'applicants' => $applicants,
            'search' => $search,
        ]);
    }

    public function show(User $applicant): View
    {
        if (! $applicant->isApplicant()) {
            abort(404);
        }

        $applicant->load([
            'applicantProfile',
            'jobApplications.jobListing.partner',
        ]);

        return view('admin.applicants.show', [
            'applicant' => $applicant,
        ]);
    }

    public function downloadCv(User $applicant): StreamedResponse
    {
        if (! $applicant->isApplicant()) {
            abort(404);
        }

        $profile = $applicant->applicantProfile;
        if (! $profile || ! $profile->default_cv_path || ! Storage::disk('local')->exists($profile->default_cv_path)) {
            abort(404, 'CV pelamar tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $profile->default_cv_path,
            $profile->default_cv_name ?: 'CV-'.$applicant->id.'.pdf'
        );
    }
}
