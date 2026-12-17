<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ClinicSetting extends Model
{
    public const CACHE_KEY = 'clinic_settings.current';

    public const THEMES = [
        'sage_ivory' => [
            'name' => 'Sage & Warm Ivory',
            'label' => 'Sage Green & Warm Ivory Clinical Palette',
            'description' => 'Calming botanical sage accents with warm parchment surfaces.',
            'brand' => [
                50 => '#F2F6F2',
                100 => '#E2ECE1',
                200 => '#C5D7C3',
                300 => '#A3BEA0',
                400 => '#7E9F7B',
                500 => '#62845E',
                600 => '#4D6D4A',
                700 => '#3C5539',
                800 => '#2E412C',
                900 => '#1F2C1E',
            ],
            'ivory' => [
                50 => '#FDFCF9',
                100 => '#FAF7F2',
                200 => '#F2EDE4',
                300 => '#E6DFD3',
                400 => '#D5CBB9',
                500 => '#B5A893',
                600 => '#8A7D69',
                700 => '#63594A',
                800 => '#423A30',
                900 => '#25201A',
            ],
            'ink' => [
                'primary' => '#1F2C1E',
                'body' => '#2B352A',
                'strong' => '#3C4A3A',
                'secondary' => '#4A5749',
                'muted' => '#5C6B5A',
                'subtle' => '#6B7869',
                'faint' => '#7A8778',
            ],
        ],
        'ocean_mist' => [
            'name' => 'Ocean Teal & Mist',
            'label' => 'Ocean Teal & Cool Mist Clinical Palette',
            'description' => 'Crisp medical teal accents paired with airy cool-ice surfaces.',
            'brand' => [
                50 => '#F0F9FA',
                100 => '#D8F1F4',
                200 => '#B3E2E8',
                300 => '#7ECBD6',
                400 => '#42ACB9',
                500 => '#268E9C',
                600 => '#1D7380',
                700 => '#1A5D68',
                800 => '#1A4D56',
                900 => '#183F47',
            ],
            'ivory' => [
                50 => '#FAFDFE',
                100 => '#F3F8FA',
                200 => '#E6F0F4',
                300 => '#D3E3EA',
                400 => '#B6CED9',
                500 => '#8FAEC0',
                600 => '#658598',
                700 => '#486272',
                800 => '#2F434F',
                900 => '#1A2830',
            ],
            'ink' => [
                'primary' => '#142933',
                'body' => '#223A46',
                'strong' => '#2E4D5C',
                'secondary' => '#3E5E6E',
                'muted' => '#527080',
                'subtle' => '#617D8D',
                'faint' => '#708A99',
            ],
        ],
        'royal_linen' => [
            'name' => 'Royal Indigo & Linen',
            'label' => 'Royal Indigo & Soft Linen Clinical Palette',
            'description' => 'Modern indigo highlights on clean lavender-tinted linen cards.',
            'brand' => [
                50 => '#F3F4FC',
                100 => '#E6E9F9',
                200 => '#CFD5F3',
                300 => '#ADB7EA',
                400 => '#8290DF',
                500 => '#5F6DD2',
                600 => '#4B55BE',
                700 => '#3E459E',
                800 => '#353A7F',
                900 => '#2D3266',
            ],
            'ivory' => [
                50 => '#FCFCFE',
                100 => '#F6F6FB',
                200 => '#ECECF6',
                300 => '#DDDDF0',
                400 => '#C5C5E0',
                500 => '#9D9EC2',
                600 => '#73759B',
                700 => '#525475',
                800 => '#363852',
                900 => '#1F2033',
            ],
            'ink' => [
                'primary' => '#1E2040',
                'body' => '#2B2E52',
                'strong' => '#3B3F66',
                'secondary' => '#4A4E75',
                'muted' => '#5E6287',
                'subtle' => '#6D7194',
                'faint' => '#7C80A1',
            ],
        ],
        'terracotta_sand' => [
            'name' => 'Terracotta & Sand',
            'label' => 'Warm Terracotta & Desert Sand Clinical Palette',
            'description' => 'Earthy wellness terracotta paired with sunlit sandstone neutrals.',
            'brand' => [
                50 => '#FDF5F2',
                100 => '#FAE6DF',
                200 => '#F5CBBF',
                300 => '#ECA693',
                400 => '#DF7A5F',
                500 => '#C95B3E',
                600 => '#B0462C',
                700 => '#913823',
                800 => '#773020',
                900 => '#622A1E',
            ],
            'ivory' => [
                50 => '#FEFCFA',
                100 => '#FAF5F0',
                200 => '#F2E9E0',
                300 => '#E5D8CA',
                400 => '#D3C0AD',
                500 => '#B29B85',
                600 => '#88725E',
                700 => '#614F40',
                800 => '#403329',
                900 => '#241C16',
            ],
            'ink' => [
                'primary' => '#2E1E17',
                'body' => '#3D2B22',
                'strong' => '#523B30',
                'secondary' => '#634A3D',
                'muted' => '#755A4D',
                'subtle' => '#84695C',
                'faint' => '#93786B',
            ],
        ],
        'slate_frost' => [
            'name' => 'Midnight Slate & Frost',
            'label' => 'Midnight Slate & Crisp Frost Clinical Palette',
            'description' => 'High-contrast charcoal slate accents with clean minimalist frost.',
            'brand' => [
                50 => '#F4F6F8',
                100 => '#E4E9EE',
                200 => '#CBD4DD',
                300 => '#A6B5C4',
                400 => '#7B8FA3',
                500 => '#5B7086',
                600 => '#47596C',
                700 => '#3A4858',
                800 => '#313D4A',
                900 => '#222A33',
            ],
            'ivory' => [
                50 => '#FFFFFF',
                100 => '#F8FAFC',
                200 => '#F1F5F9',
                300 => '#E2E8F0',
                400 => '#CBD5E1',
                500 => '#94A3B8',
                600 => '#64748B',
                700 => '#475569',
                800 => '#334155',
                900 => '#0F172A',
            ],
            'ink' => [
                'primary' => '#0F172A',
                'body' => '#1E293B',
                'strong' => '#334155',
                'secondary' => '#475569',
                'muted' => '#64748B',
                'subtle' => '#64748B',
                'faint' => '#64748B',
            ],
        ],
    ];

    public const DEFAULTS = [
        'clinic_name' => 'PhysioCare',
        'clinic_tagline' => 'Rehab & Home EMR',
        'logo_path' => null,
        'clinic_description' => 'Center for Advanced Physiotherapy, Orthopedic Rehabilitation & Domiciliary Home Care.',
        'phone' => '+91 98765 43210',
        'email' => 'billing@physiocare.local',
        'address' => '',
        'currency_symbol' => '₹',
        'default_session_fee' => 600.00,
        'default_home_visit_charge' => 250.00,
        'default_slot_duration_minutes' => 45,
        'default_tax_percentage' => 0.00,
        'invoice_prefix' => 'INV',
        'invoice_footer_note' => 'Thank you for choosing our physiotherapy & rehabilitation care.',
        'theme' => 'sage_ivory',
        'footer_left_text' => 'PhysioCare Management Software • Domiciliary Home Care & Pay-Per-Session EMR',
        'footer_right_text' => null,
    ];

    protected $fillable = [
        'clinic_name',
        'clinic_tagline',
        'logo_path',
        'clinic_description',
        'phone',
        'email',
        'address',
        'currency_symbol',
        'default_session_fee',
        'default_home_visit_charge',
        'default_slot_duration_minutes',
        'default_tax_percentage',
        'invoice_prefix',
        'invoice_footer_note',
        'theme',
        'footer_left_text',
        'footer_right_text',
    ];

    protected function casts(): array
    {
        return [
            'default_session_fee' => 'decimal:2',
            'default_home_visit_charge' => 'decimal:2',
            'default_slot_duration_minutes' => 'integer',
            'default_tax_percentage' => 'decimal:2',
        ];
    }

    /**
     * Return the active clinic settings, creating defaults if none exists.
     */
    public static function current(): self
    {
        if (! Schema::hasTable('clinic_settings')) {
            return new self(self::DEFAULTS);
        }

        $attributes = Cache::rememberForever(self::CACHE_KEY, function (): array {
            $record = self::query()->first() ?? self::create(self::DEFAULTS);

            return $record->getAttributes();
        });

        $instance = new self;
        $instance->setRawAttributes($attributes, true);
        $instance->exists = true;

        return $instance;
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, mixed>
     */
    public function themeMeta(): array
    {
        $key = $this->theme ?? 'sage_ivory';

        return self::THEMES[$key] ?? self::THEMES['sage_ivory'];
    }

    public function logoUrl(): ?string
    {
        if (empty($this->logo_path) || ! Storage::disk('public')->exists($this->logo_path)) {
            return null;
        }

        $version = $this->updated_at ? $this->updated_at->timestamp : time();

        return route('brand.logo', ['v' => $version]);
    }
}
