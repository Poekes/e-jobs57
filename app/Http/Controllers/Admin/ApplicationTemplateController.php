<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\ApplicationFieldHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationTemplateController extends Controller
{
    public function edit(): View
    {
        return view('admin.application-template.edit', [
            'fields' => SiteSetting::getDefaultApplicationFields(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'custom_fields' => ['nullable', 'array'],
            'custom_fields.*.label' => ['nullable', 'string', 'max:255'],
            'custom_fields.*.field_type' => ['nullable', 'string', 'max:30'],
            'custom_fields.*.placeholder' => ['nullable', 'string', 'max:255'],
            'custom_fields.*.helper_text' => ['nullable', 'string', 'max:500'],
            'custom_fields.*.options_text' => ['nullable', 'string', 'max:2000'],
            'custom_fields.*.is_required' => ['nullable'],
        ]);

        $normalized = ApplicationFieldHelper::normalizeFromInput($validated['custom_fields'] ?? []);

        SiteSetting::setMany([
            'default_application_fields' => json_encode($normalized, JSON_UNESCAPED_UNICODE) ?: '[]',
        ]);

        return redirect()
            ->route('admin.application-template.edit')
            ->with('status', 'Template default inputan pelamar berhasil diperbarui.');
    }
}
