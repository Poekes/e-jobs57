<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobApplicationAnswer;
use App\Models\JobApplicationField;
use App\Models\JobListing;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function create(Request $request, string $slug): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $job = JobListing::query()
            ->with(['partner', 'applicationFields'])
            ->where('slug', $slug)
            ->firstOrFail();

        $existing = JobApplication::query()
            ->where('job_listing_id', $job->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existing) {
            return redirect()
                ->route('pelamar.applications.show', $existing)
                ->with('status', 'Anda sudah mengirimkan lamaran untuk lowongan ini sebelumnya.');
        }

        if ($job->status !== 'Dibuka' || ! $job->accepts_online_applications) {
            return redirect()
                ->route('lowongan.show', $job->slug)
                ->with('error', 'Pendaftaran online untuk lowongan ini sedang ditutup.');
        }

        $profile = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);

        return view('pages.pelamar.apply', [
            'job' => $job,
            'user' => $user,
            'profile' => $profile,
            'fields' => $job->applicationFields,
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function store(Request $request, string $slug): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $job = JobListing::query()
            ->with('applicationFields')
            ->where('slug', $slug)
            ->firstOrFail();

        if ($job->status !== 'Dibuka' || ! $job->accepts_online_applications) {
            return redirect()
                ->route('lowongan.show', $job->slug)
                ->with('error', 'Pendaftaran online untuk lowongan ini sudah ditutup.');
        }

        $alreadyApplied = JobApplication::query()
            ->where('job_listing_id', $job->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('lowongan.show', $job->slug)
                ->with('error', 'Anda sudah melamar pada lowongan ini.');
        }

        $rules = [
            'applicant_name' => ['required', 'string', 'max:255'],
            'applicant_phone' => ['required', 'string', 'max:50'],
            'applicant_education' => ['required', 'string', 'max:100'],
            'applicant_address' => ['required', 'string', 'max:1000'],
            'cover_note' => ['nullable', 'string', 'max:3000'],
            'confirmed_requirements' => ['required', 'accepted'],
        ];

        $messages = [
            'applicant_name.required' => 'Nama lengkap pelamar wajib diisi.',
            'applicant_phone.required' => 'Nomor HP / WhatsApp aktif wajib diisi.',
            'applicant_education.required' => 'Pendidikan terakhir wajib diisi.',
            'applicant_address.required' => 'Alamat domisili wajib diisi.',
            'confirmed_requirements.accepted' => 'Anda harus menyetujui dan mengonfirmasi pemenuhan syarat lowongan.',
        ];

        $attributes = [];

        /** @var JobApplicationField $field */
        foreach ($job->applicationFields as $field) {
            $inputKey = 'fields.'.$field->id;
            $attributes[$inputKey] = $field->label;

            $fieldRules = [];
            if ($field->field_type === 'checkbox') {
                $rules[$inputKey] = $field->is_required ? ['required', 'accepted'] : ['nullable', 'boolean'];

                continue;
            }

            $fieldRules[] = $field->is_required ? 'required' : 'nullable';

            match ($field->field_type) {
                'textarea' => $fieldRules[] = 'string',
                'number' => $fieldRules[] = 'numeric',
                'date' => $fieldRules[] = 'date',
                'select', 'radio' => $fieldRules[] = Rule::in($field->options ?? []),
                'file' => array_push($fieldRules, 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:5120'),
                default => array_push($fieldRules, 'string', 'max:500'),
            };

            $rules[$inputKey] = $fieldRules;
        }

        $validated = $request->validate($rules, $messages, $attributes);

        /** @var JobApplication $application */
        $application = DB::transaction(function () use ($request, $user, $job, $validated): JobApplication {
            $application = JobApplication::query()->create([
                'job_listing_id' => $job->id,
                'user_id' => $user->id,
                'application_code' => JobApplication::generateCode(),
                'applicant_name' => trim((string) $validated['applicant_name']),
                'applicant_email' => $user->email,
                'applicant_phone' => trim((string) $validated['applicant_phone']),
                'applicant_education' => trim((string) $validated['applicant_education']),
                'applicant_address' => trim((string) $validated['applicant_address']),
                'cover_note' => isset($validated['cover_note']) ? trim((string) $validated['cover_note']) : null,
                'confirmed_requirements' => true,
                'status' => JobApplication::STATUS_WAITING,
            ]);

            // Also keep applicant's latest basic info synced if blank
            $profile = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);
            if (trim((string) $user->phone) === '') {
                $user->update(['phone' => $application->applicant_phone]);
            }
            if (trim((string) $profile->address) === '') {
                $profile->update(['address' => $application->applicant_address]);
            }

            /** @var JobApplicationField $field */
            foreach ($job->applicationFields as $index => $field) {
                $answerText = null;
                $filePath = null;
                $fileName = null;

                if ($field->field_type === 'file') {
                    $uploaded = $request->file('fields.'.$field->id);
                    if ($uploaded instanceof UploadedFile) {
                        $filePath = $uploaded->store("applications/{$job->id}/{$user->id}", 'local');
                        $fileName = $uploaded->getClientOriginalName();
                        $answerText = $fileName;
                    }
                } elseif ($field->field_type === 'checkbox') {
                    $checked = $request->boolean('fields.'.$field->id);
                    $answerText = $checked ? 'Ya, Setuju / Memenuhi Syarat' : 'Tidak';
                } else {
                    $rawValue = data_get($validated, 'fields.'.$field->id);
                    $answerText = $rawValue !== null && $rawValue !== '' ? trim((string) $rawValue) : null;
                }

                JobApplicationAnswer::query()->create([
                    'job_application_id' => $application->id,
                    'job_application_field_id' => $field->id,
                    'field_label' => $field->label,
                    'field_type' => $field->field_type,
                    'answer_text' => $answerText,
                    'file_path' => $filePath,
                    'file_name' => $fileName,
                    'sort_order' => $index + 1,
                ]);
            }

            return $application;
        });

        return redirect()
            ->route('pelamar.applications.show', $application)
            ->with('status', 'Lamaran Anda berhasil dikirim dengan kode '.$application->application_code.'!');
    }
}
