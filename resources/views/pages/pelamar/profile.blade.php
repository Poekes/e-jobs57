@extends('layouts.public')

@section('title', 'Profil & Biodata Pelamar — E-JOBS57')
@section('page_id', 'pelamar-profile')

@section('content')
    <main class="flex-1 bg-slate-50 pb-14">
        @include('pages.pelamar._portal-nav')

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 space-y-6">
            @if (session('status'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Biodata Form -->
            <form method="POST" action="{{ route('pelamar.profile.update') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <h2 class="font-heading text-xl font-bold text-slate-900">Biodata &amp; Akun Pelamar</h2>
                    <p class="text-sm text-slate-600 mt-0.5">Data ini akan otomatis terisi saat Anda melamar lowongan di website.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">No. HP / WhatsApp *</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">NIK (16 Digit)</label>
                        <input type="text" name="nik" value="{{ old('nik', $profile->nik) }}" placeholder="3329xxxxxxxxxxxx" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tempat Lahir</label>
                        <input type="text" name="birth_place" value="{{ old('birth_place', $profile->birth_place) }}" placeholder="Contoh: Brebes" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $profile->birth_date?->format('Y-m-d')) }}" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Jenis Kelamin</label>
                        <select name="gender" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki" @selected(old('gender', $profile->gender) === 'Laki-laki')>Laki-laki</option>
                            <option value="Perempuan" @selected(old('gender', $profile->gender) === 'Perempuan')>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Pendidikan Terakhir *</label>
                        <select name="education_level" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 bg-white focus:outline-none focus:ring-2 focus:ring-brand-blue">
                            @foreach (['SMA/SMK', 'D3', 'S1', 'Lainnya'] as $edu)
                                <option value="{{ $edu }}" @selected(old('education_level', $profile->education_level ?? 'SMA/SMK') === $edu)>{{ $edu }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Asal Sekolah / Universitas &amp; Jurusan</label>
                        <input type="text" name="major" value="{{ old('major', $profile->major) }}" placeholder="Contoh: SMK N 1 Bumiayu — Teknik Otomotif" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Domisili Lengkap</label>
                        <textarea name="address" rows="3" placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">{{ old('address', $profile->address) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Ringkasan Pengalaman Kerja / Keahlian</label>
                        <textarea name="experience_summary" rows="3" placeholder="Ceritakan pengalaman kerja atau keahlian yang Anda miliki" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">{{ old('experience_summary', $profile->experience_summary) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">CV / Resume Default (PDF / DOC / Gambar, maks 5MB)</label>
                        <input type="file" name="default_cv" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-heading file:font-bold file:bg-brand-blueSoft file:text-brand-blue hover:file:bg-brand-blue hover:file:text-white">
                        @if ($profile->default_cv_path)
                            <div class="mt-2 flex items-center gap-3 text-xs">
                                <span class="text-slate-600">Tersimpan: <strong>{{ $profile->default_cv_name }}</strong></span>
                                <a href="{{ route('pelamar.profile.cv') }}" class="text-brand-blue font-bold hover:underline">Unduh CV</a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-6 py-2.5 rounded-lg bg-brand-blue hover:bg-brand-blueDark text-white font-heading font-bold text-sm transition-colors cursor-pointer">
                        Simpan Biodata
                    </button>
                </div>
            </form>

            <!-- Change Password Form -->
            <form method="POST" action="{{ route('pelamar.profile.password') }}" class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <h2 class="font-heading text-lg font-bold text-slate-900">Ubah Password</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pastikan akun Anda selalu aman menggunakan password yang kuat.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Password Saat Ini *</label>
                        <input type="password" name="current_password" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Password Baru *</label>
                        <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                    <div>
                        <label class="block font-heading text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Konfirmasi Password Baru *</label>
                        <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-blue">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-800 hover:bg-slate-100 font-heading font-bold text-sm transition-colors cursor-pointer">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection
