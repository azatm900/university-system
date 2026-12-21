<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use Throwable;

class SettingsService
{
    public const CACHE_KEY = 'settings.map';

    /**
     * Product identity is owned by SHARK TECHNOLOGY.
     * University settings must never override these values.
     */
    protected const PROTECTED_KEYS = [
        'product.name',
        'product.name_en',
        'product.brand',
    ];

    /**
     * Default settings used when a key is absent from the database.
     */
    protected array $defaults = [
        'app.name' => 'جامعة العلوم الصحية',
        'app.name_en' => 'University of Health Sciences',
        'app.logo' => null,
        'app.address' => '',
        'app.phone' => '',
        'app.email' => '',
        'app.default_locale' => 'ar',

        'appearance.primary_color' => '#0d9488',
        'appearance.secondary_color' => '#115e59',
        'appearance.dark_color' => '#134e4a',

        'file_number.student_format' => '{YEAR}{PROGRAM_CODE}{SEQ:4}',
        'file_number.invoice_format' => 'INV-{YEAR}{SEMESTER_CODE}-{SEQ:5}',
        'file_number.receipt_format' => 'RCP-{YEAR}-{SEQ:6}',

        'gpa.scale' => 'both',
        'gpa.max' => 4.0,
        'gpa.passing_score' => 50,
        'gpa.passing_gpa' => 1.0,

        'academic.current_year' => null,
        'academic.current_semester' => null,

        'finance.currency' => 'SDG',
        'finance.currency_symbol' => 'ج.س',
    ];

    /**
     * Per-request cache.
     */
    protected ?array $loaded = null;

    public function get(string $key, mixed $default = null): mixed
    {
        $map = $this->all();

        if (array_key_exists($key, $map)) {
            return $map[$key];
        }

        return $default ?? ($this->defaults[$key] ?? null);
    }

    public function has(string $key): bool
    {
        return array_key_exists($key, $this->all())
            || array_key_exists($key, $this->defaults);
    }

    public function set(
        string $key,
        mixed $value,
        string $type = 'string',
        string $group = 'general'
    ): void {
        $this->assertEditableKey($key);
        $this->assertValidType($type);

        $attrs = [
            'value' => $this->serialize($value, $type),
        ];

        if (Schema::hasColumn('settings', 'type')) {
            $attrs['type'] = $type;
        }

        if (Schema::hasColumn('settings', 'group')) {
            $attrs['group'] = $group;
        }

        Setting::updateOrCreate(['key' => $key], $attrs);

        $this->flush();
    }

    /**
     * Save multiple settings in one database transaction.
     *
     * Each setting may contain:
     * [
     *     'value' => mixed,
     *     'type' => 'string',
     *     'group' => 'general',
     * ]
     */
    public function setMany(array $settings): void
    {
        if ($settings === []) {
            return;
        }

        DB::transaction(function () use ($settings) {
            foreach ($settings as $key => $config) {
                if (! is_string($key) || $key === '') {
                    throw new InvalidArgumentException(
                        'Setting keys must be non-empty strings.'
                    );
                }

                $this->assertEditableKey($key);

                if (! is_array($config) || ! array_key_exists('value', $config)) {
                    throw new InvalidArgumentException(
                        "Invalid configuration for setting [{$key}]."
                    );
                }

                $type = $config['type'] ?? 'string';
                $group = $config['group'] ?? 'general';

                if (! is_string($type) || ! is_string($group)) {
                    throw new InvalidArgumentException(
                        "Invalid type or group for setting [{$key}]."
                    );
                }

                $this->assertValidType($type);

                $attrs = [
                    'value' => $this->serialize($config['value'], $type),
                ];

                if (Schema::hasColumn('settings', 'type')) {
                    $attrs['type'] = $type;
                }

                if (Schema::hasColumn('settings', 'group')) {
                    $attrs['group'] = $group;
                }

                Setting::updateOrCreate(['key' => $key], $attrs);
            }
        });

        $this->flush();
    }

    /**
     * Save one complete settings group.
     *
     * All values are saved together or none are saved.
     */
    public function setGroup(string $group, array $settings): void
    {
        if ($group === '' || strlen($group) > 50) {
            throw new InvalidArgumentException(
                'Invalid settings group.'
            );
        }

        $normalized = [];

        foreach ($settings as $key => $config) {
            /*
             * Validate the key before using string functions.
             */
            if (! is_string($key) || $key === '') {
                throw new InvalidArgumentException(
                    'Setting keys must be non-empty strings.'
                );
            }

            /*
             * Language settings use app.* keys.
             * Other groups use their own prefixes.
             */
            $validPrefix = match ($group) {
                'language' => str_starts_with($key, 'app.'),
                default => str_starts_with($key, $group . '.'),
            };

            if (! $validPrefix) {
                throw new InvalidArgumentException(
                    "Setting [{$key}] does not belong to group [{$group}]."
                );
            }

            if (! is_array($config) || ! array_key_exists('value', $config)) {
                throw new InvalidArgumentException(
                    "Invalid configuration for setting [{$key}]."
                );
            }

            $normalized[$key] = [
                'value' => $config['value'],
                'type' => $config['type'] ?? 'string',
                'group' => $group,
            ];
        }

        $this->setMany($normalized);
    }

    public function forget(string $key): void
    {
        $this->assertEditableKey($key);

        Setting::where('key', $key)->delete();

        $this->flush();
    }

    public function all(): array
    {
        if ($this->loaded !== null) {
            return $this->loaded;
        }

        $map = Cache::rememberForever(self::CACHE_KEY, function () {
            try {
                if (! Schema::hasTable('settings')) {
                    return [];
                }

                return Setting::query()
                    ->get()
                    ->mapWithKeys(fn (Setting $setting) => [
                        $setting->key => $this->deserialize(
                            $setting->value,
                            $setting->getAttribute('type') ?? 'string'
                        ),
                    ])
                    ->all();
            } catch (Throwable) {
                return [];
            }
        });

        return $this->loaded = array_merge($this->defaults, $map);
    }

    public function group(string $group): array
    {
        try {
            if (
                ! Schema::hasTable('settings')
                || ! Schema::hasColumn('settings', 'group')
            ) {
                return [];
            }

            return Setting::where('group', $group)
                ->get()
                ->mapWithKeys(fn (Setting $setting) => [
                    $setting->key => $this->deserialize(
                        $setting->value,
                        $setting->getAttribute('type') ?? 'string'
                    ),
                ])
                ->all();
        } catch (Throwable) {
            return [];
        }
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);

        $this->loaded = null;
    }

    protected function assertEditableKey(string $key): void
    {
        if (in_array($key, self::PROTECTED_KEYS, true)) {
            throw new InvalidArgumentException(
                "Setting [{$key}] is protected and cannot be modified."
            );
        }
    }

    protected function assertValidType(string $type): void
    {
        if (! in_array($type, [
            'string',
            'integer',
            'float',
            'boolean',
            'json',
        ], true)) {
            throw new InvalidArgumentException(
                "Unsupported setting type [{$type}]."
            );
        }
    }

    protected function serialize(mixed $value, string $type): ?string
    {
        return match ($type) {
            'json' => $value === null
                ? null
                : json_encode(
                    $value,
                    JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
                ),

            'boolean' => $value ? '1' : '0',

            default => $value === null ? null : (string) $value,
        };
    }

    protected function deserialize(?string $value, string $type): mixed
    {
        if ($value === null) {
            return null;
        }

        return match ($type) {
            'integer' => (int) $value,
            'float' => (float) $value,
            'boolean' => (bool) (int) $value,
            'json' => json_decode($value, true),
            default => $value,
        };
    }
}