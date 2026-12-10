<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        $partners = Partner::query()
            ->withCount('jobListings')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.partners.index', [
            'partners' => $partners,
        ]);
    }

    public function create(): View
    {
        return view('admin.partners.form', [
            'partner' => new Partner([
                'is_active' => true,
                'sort_order' => (int) Partner::query()->max('sort_order') + 1,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'abbr' => ['required', 'string', 'max:12'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partners', 'public');
        }

        Partner::query()->create([
            'name' => $validated['name'],
            'abbr' => strtoupper($validated['abbr']),
            'logo_path' => $logoPath,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.partners.index')
            ->with('status', 'Mitra perusahaan berhasil ditambahkan.');
    }

    public function edit(Partner $partner): View
    {
        return view('admin.partners.form', [
            'partner' => $partner,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'abbr' => ['required', 'string', 'max:12'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
        ]);

        $logoPath = $partner->logo_path;
        if ($request->hasFile('logo')) {
            $this->deleteStoredLogo($partner->logo_path);
            $logoPath = $request->file('logo')->store('partners', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $this->deleteStoredLogo($partner->logo_path);
            $logoPath = null;
        }

        $partner->update([
            'name' => $validated['name'],
            'abbr' => strtoupper($validated['abbr']),
            'logo_path' => $logoPath,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        return redirect()
            ->route('admin.partners.index')
            ->with('status', 'Data mitra perusahaan berhasil diperbarui.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $this->deleteStoredLogo($partner->logo_path);
        $partner->delete();

        return redirect()
            ->route('admin.partners.index')
            ->with('status', 'Mitra perusahaan berhasil dihapus.');
    }

    private function deleteStoredLogo(?string $path): void
    {
        if (! $path || str_starts_with($path, '/') || str_starts_with($path, 'http')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
