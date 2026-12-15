<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobApplicationAnswer;
use App\Models\JobListing;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class JobApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $jobId = $request->query('job_id', '');
        $status = (string) $request->query('status', '');

        $applications = $this->filteredQuery($search, $jobId, $status)
            ->with(['jobListing.partner', 'user'])
            ->withCount('answers')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $countsByStatus = JobApplication::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $stats = [
            'total' => (int) $countsByStatus->sum(),
            'waiting' => (int) ($countsByStatus[JobApplication::STATUS_WAITING] ?? 0),
            'processing' => (int) ($countsByStatus[JobApplication::STATUS_PROCESSING] ?? 0),
            'interview' => (int) ($countsByStatus[JobApplication::STATUS_INTERVIEW] ?? 0),
            'accepted' => (int) ($countsByStatus[JobApplication::STATUS_ACCEPTED] ?? 0),
            'rejected' => (int) ($countsByStatus[JobApplication::STATUS_REJECTED] ?? 0),
        ];

        $jobs = JobListing::query()
            ->with('partner')
            ->orderByDesc('id')
            ->get();

        return view('admin.applications.index', [
            'applications' => $applications,
            'jobs' => $jobs,
            'stats' => $stats,
            'search' => $search,
            'jobId' => (string) $jobId,
            'status' => $status,
        ]);
    }

    public function show(JobApplication $application): View
    {
        $application->load([
            'jobListing.partner',
            'user.applicantProfile',
            'reviewer',
            'answers',
        ]);

        return view('admin.applications.show', [
            'application' => $application,
        ]);
    }

    public function updateStatus(Request $request, JobApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(JobApplication::STATUSES)],
            'admin_notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $application->update([
            'status' => $validated['status'],
            'admin_notes' => isset($validated['admin_notes']) ? trim((string) $validated['admin_notes']) : null,
            'reviewed_at' => now(),
            'reviewed_by' => $request->user()?->id,
        ]);

        return redirect()
            ->route('admin.applications.show', $application)
            ->with('status', 'Status lamaran berhasil diperbarui menjadi "'.$application->status.'".');
    }

    public function downloadFile(JobApplication $application, JobApplicationAnswer $answer): StreamedResponse
    {
        if ($answer->job_application_id !== $application->id) {
            abort(404);
        }

        if (! $answer->isFile() || ! $answer->file_path || ! Storage::disk('local')->exists($answer->file_path)) {
            abort(404, 'Berkas pelamar tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $answer->file_path,
            $answer->file_name ?: basename($answer->file_path)
        );
    }

    public function export(Request $request): StreamedResponse
    {
        $search = trim((string) $request->query('q', ''));
        $jobId = $request->query('job_id', '');
        $status = (string) $request->query('status', '');

        $rows = $this->filteredQuery($search, $jobId, $status)
            ->with(['jobListing.partner', 'answers'])
            ->latest('id')
            ->get();

        $filename = 'lamaran-ejobs57-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Lamaran',
                'Tanggal Melamar',
                'Lowongan',
                'Perusahaan Mitra',
                'Nama Pelamar',
                'Email',
                'No HP/WhatsApp',
                'Pendidikan',
                'Alamat',
                'Status',
                'Catatan Admin',
                'Ringkasan Inputan Tambahan',
            ]);

            foreach ($rows as $app) {
                $answersSummary = $app->answers
                    ->map(fn (JobApplicationAnswer $ans): string => $ans->field_label.': '.($ans->answer_text ?: $ans->file_name ?: '-'))
                    ->implode(' | ');

                fputcsv($handle, [
                    $app->application_code,
                    $app->created_at?->format('Y-m-d H:i') ?? '-',
                    $app->jobListing->title ?? '-',
                    $app->jobListing->partner->name ?? '-',
                    $app->applicant_name,
                    $app->applicant_email,
                    $app->applicant_phone,
                    $app->applicant_education ?? '-',
                    $app->applicant_address ?? '-',
                    $app->status,
                    $app->admin_notes ?? '',
                    $answersSummary,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(JobApplication $application): RedirectResponse
    {
        $application->load('answers');

        foreach ($application->answers as $answer) {
            if ($answer->file_path) {
                Storage::disk('local')->delete($answer->file_path);
            }
        }

        $application->delete();

        return redirect()
            ->route('admin.applications.index')
            ->with('status', 'Data lamaran pelamar berhasil dihapus.');
    }

    /**
     * @return Builder<JobApplication>
     */
    private function filteredQuery(string $search, mixed $jobId, string $status): Builder
    {
        return JobApplication::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $q) use ($search): void {
                    $q->where('application_code', 'like', "%{$search}%")
                        ->orWhere('applicant_name', 'like', "%{$search}%")
                        ->orWhere('applicant_email', 'like', "%{$search}%")
                        ->orWhere('applicant_phone', 'like', "%{$search}%");
                });
            })
            ->when(is_numeric($jobId) && (int) $jobId > 0, fn (Builder $q) => $q->where('job_listing_id', (int) $jobId))
            ->when(in_array($status, JobApplication::STATUSES, true), fn (Builder $q) => $q->where('status', $status));
    }
}
