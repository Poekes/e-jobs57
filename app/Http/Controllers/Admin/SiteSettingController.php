<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SiteSetting::allAsMap(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'legal_document' => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp,pdf', 'max:10240'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:100'],
            'contact_hours' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],
            'maps_embed_url' => ['nullable', 'url', 'max:1000'],
        ]);

        $current = SiteSetting::allAsMap();
        $documentPath = $current['legal_document_path'] ?? '';

        if ($request->hasFile('legal_document')) {
            $this->deleteStoredDocument($documentPath);
            $documentPath = $request->file('legal_document')->store('legal', 'public');
        } elseif ($request->boolean('remove_legal_document')) {
            $this->deleteStoredDocument($documentPath);
            $documentPath = '';
        }

        unset($validated['legal_document']);
        $validated['legal_document_path'] = $documentPath;

        SiteSetting::setMany($validated);

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Pengaturan Legalitas & Kontak berhasil disimpan.');
    }

    private function deleteStoredDocument(?string $path): void
    {
        if (! $path || str_starts_with($path, '/') || str_starts_with($path, 'http')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
