<?php

namespace App\Http\Controllers\Pelamar;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $profile = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);

        return view('pages.pelamar.profile', [
            'user' => $user,
            'profile' => $profile,
            'siteSettings' => SiteSetting::allAsMap(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $profile = $user->applicantProfile()->firstOrCreate(['user_id' => $user->id]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:30'],
            'nik' => ['nullable', 'string', 'max:32'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'education_level' => ['required', Rule::in(['SMA/SMK', 'D3', 'S1', 'Lainnya'])],
            'major' => ['nullable', 'string', 'max:150'],
            'address' => ['nullable', 'string', 'max:1000'],
            'experience_summary' => ['nullable', 'string', 'max:3000'],
            'default_cv' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email ini sudah digunakan akun lain.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'default_cv.mimes' => 'Format CV harus berupa PDF, DOC, DOCX, JPG, atau PNG.',
            'default_cv.max' => 'Ukuran CV maksimal 5 MB.',
        ]);

        $user->update([
            'name' => trim((string) $validated['name']),
            'email' => Str::lower(trim((string) $validated['email'])),
            'phone' => trim((string) $validated['phone']),
        ]);

        $profileData = [
            'nik' => isset($validated['nik']) ? trim((string) $validated['nik']) : null,
            'birth_place' => isset($validated['birth_place']) ? trim((string) $validated['birth_place']) : null,
            'birth_date' => $validated['birth_date'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'education_level' => $validated['education_level'],
            'major' => isset($validated['major']) ? trim((string) $validated['major']) : null,
            'address' => isset($validated['address']) ? trim((string) $validated['address']) : null,
            'experience_summary' => isset($validated['experience_summary']) ? trim((string) $validated['experience_summary']) : null,
        ];

        $uploadedCv = $request->file('default_cv');
        if ($uploadedCv instanceof UploadedFile) {
            if ($profile->default_cv_path) {
                Storage::disk('local')->delete($profile->default_cv_path);
            }

            $profileData['default_cv_path'] = $uploadedCv->store('applicant-cvs/'.$user->id, 'local');
            $profileData['default_cv_name'] = $uploadedCv->getClientOriginalName();
        }

        $profile->update($profileData);

        return redirect()
            ->route('pelamar.profile.edit')
            ->with('status', 'Profil dan biodata pelamar berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', Password::min(8), 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make((string) $validated['password']),
        ]);

        return redirect()
            ->route('pelamar.profile.edit')
            ->with('status', 'Password akun berhasil diperbarui.');
    }

    public function downloadCv(Request $request): StreamedResponse
    {
        /** @var User $user */
        $user = $request->user();
        $profile = $user->applicantProfile;

        if (! $profile || ! $profile->default_cv_path || ! Storage::disk('local')->exists($profile->default_cv_path)) {
            abort(404, 'File CV tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $profile->default_cv_path,
            $profile->default_cv_name ?: 'CV-'.$user->id.'.pdf'
        );
    }
}
