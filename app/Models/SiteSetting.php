<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Default setting values for E-JOBS57.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'legal_document_path' => '/images/surat-legalitas.jpeg',
            'contact_address' => 'Jl. Raya Diponegoro No. 57, Bumiayu, Kabupaten Brebes, Jawa Tengah',
            'contact_phone' => '0813-0000-0057',
            'contact_hours' => 'Senin – Sabtu, 08.00 – 16.00 WIB',
            'contact_email' => 'info@e-jobs57.com',
            'social_instagram' => 'https://instagram.com/ejobs57.bumiayu',
            'social_facebook' => 'https://facebook.com/ejobs57.bumiayu',
            'social_tiktok' => 'https://tiktok.com/@ejobs57.bumiayu',
            'maps_embed_url' => 'https://www.google.com/maps?q=Bumiayu,+Kabupaten+Brebes,+Jawa+Tengah&output=embed',
        ];
    }

    /**
     * Retrieve all settings merged with defaults.
     *
     * @return array<string, string>
     */
    public static function allAsMap(): array
    {
        $stored = self::query()->pluck('value', 'key')->all();

        $merged = self::defaults();
        foreach ($stored as $key => $value) {
            if ($value !== null && array_key_exists($key, $merged)) {
                $merged[$key] = (string) $value;
            }
        }

        return $merged;
    }

    /**
     * @param  array<string, ?string>  $values
     */
    public static function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            self::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value ?? '']
            );
        }
    }

    public static function resolveDocumentUrl(?string $path): ?string
    {
        $path = trim((string) $path);
        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, '/') || str_starts_with($path, 'http')) {
            return $path;
        }

        return asset('storage/'.$path);
    }
}
