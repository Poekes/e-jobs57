<?php

namespace App\Support;

use App\Models\JobApplicationField;
use Illuminate\Http\Request;

class ApplicationFieldHelper
{
    /**
     * Normalize custom application fields submitted from the admin form builder.
     *
     * @param  array<int, mixed>  $rawFields
     * @return array<int, array<string, mixed>>
     */
    public static function normalizeFromInput(array $rawFields): array
    {
        $allowedTypes = array_keys(JobApplicationField::FIELD_TYPES);
        $normalized = [];

        foreach ($rawFields as $item) {
            if (! is_array($item)) {
                continue;
            }

            $label = trim((string) ($item['label'] ?? ''));
            if ($label === '') {
                continue;
            }

            $type = (string) ($item['field_type'] ?? 'text');
            if (! in_array($type, $allowedTypes, true)) {
                $type = 'text';
            }

            $optionsRaw = $item['options_text'] ?? $item['options'] ?? '';
            $options = self::parseOptions($optionsRaw);

            if (in_array($type, ['select', 'radio'], true) && $options === []) {
                $options = ['Ya', 'Tidak'];
            }

            $placeholder = trim((string) ($item['placeholder'] ?? ''));
            $helperText = trim((string) ($item['helper_text'] ?? ''));

            $normalized[] = [
                'id' => isset($item['id']) && is_numeric($item['id']) ? (int) $item['id'] : null,
                'label' => mb_substr($label, 0, 255),
                'field_type' => $type,
                'placeholder' => $placeholder !== '' ? mb_substr($placeholder, 0, 255) : null,
                'helper_text' => $helperText !== '' ? mb_substr($helperText, 0, 500) : null,
                'options' => in_array($type, ['select', 'radio'], true) ? $options : [],
                'is_required' => filter_var($item['is_required'] ?? false, FILTER_VALIDATE_BOOLEAN),
                'sort_order' => count($normalized) + 1,
            ];
        }

        return $normalized;
    }

    /**
     * @return array<int, string>
     */
    public static function parseOptions(mixed $raw): array
    {
        if (is_array($raw)) {
            return array_values(array_filter(
                array_map(fn ($v): string => trim((string) $v), $raw),
                fn (string $v): bool => $v !== ''
            ));
        }

        $parts = preg_split('/\r\n|\r|\n|,/', (string) $raw) ?: [];

        return array_values(array_filter(
            array_map('trim', $parts),
            fn (string $v): bool => $v !== ''
        ));
    }

    /**
     * Resolve a safe local redirect path from a query/form parameter.
     */
    public static function safeRedirectPath(Request $request, ?string $candidate, string $fallback): string
    {
        $candidate = trim((string) $candidate);
        if ($candidate === '') {
            return $fallback;
        }

        if (str_starts_with($candidate, '/') && ! str_starts_with($candidate, '//')) {
            return $candidate;
        }

        $parsed = parse_url($candidate);
        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
        $requestHost = $request->getHost();

        if (is_array($parsed) && isset($parsed['host'])) {
            $host = strtolower((string) $parsed['host']);
            $allowedHosts = array_filter([
                strtolower($requestHost),
                is_string($appHost) ? strtolower($appHost) : null,
            ]);

            if (in_array($host, $allowedHosts, true)) {
                $path = $parsed['path'] ?? '/';
                $query = isset($parsed['query']) ? '?'.$parsed['query'] : '';

                return $path.$query;
            }
        }

        return $fallback;
    }
}
