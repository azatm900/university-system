<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Only explicitly approved university settings can be changed.
     * Product identity belongs to SHARK TECHNOLOGY.
     */
    private const ALLOWED_SETTINGS = [
        'app' => [
            'app.name',
            'app.name_en',
            'app.logo',
            'app.address',
            'app.phone',
            'app.email',
        ],
        'language' => [
            'app.default_locale',
        ],
        'appearance' => [
            'appearance.primary_color',
            'appearance.secondary_color',
            'appearance.dark_color',
        ],
        'academic' => [
            'academic.current_year',
            'academic.current_semester',
        ],
        'finance' => [
            'finance.currency',
            'finance.currency_symbol',
        ],
        'gpa' => [
            'gpa.scale',
            'gpa.max',
            'gpa.passing_score',
            'gpa.passing_gpa',
        ],
        'file_number' => [
            'file_number.student_format',
            'file_number.invoice_format',
            'file_number.receipt_format',
        ],
    ];

    public function __construct(
        protected SettingsService $settings,
        protected AuditService $audit,
    ) {}

    public function index(): View
    {
        $settings = $this->settings->all();
        $groups = [];

        foreach ($settings as $key => $value) {
            $group = match ($key) {
                'app.default_locale' => 'language',
                default => explode('.', $key, 2)[0] ?: 'general',
            };

            $groups[$group][$key] = $value;
        }

        ksort($groups);

        return view('admin.settings.index', compact('groups'));
    }

    public function edit(string $key): View
    {
        if (! $this->isAllowedKey($key)) {
            abort(404);
        }

        $value = $this->settings->get($key);
        $type = $this->settingType($key);

        return view(
            'admin.settings.edit',
            compact('key', 'value', 'type')
        );
    }

    public function update(
        Request $request,
        string $key
    ): RedirectResponse {
        if (! $this->isAllowedKey($key)) {
            abort(404);
        }

        $rules = [
            'type' => [
                'nullable',
                'in:string,integer,float,boolean,json',
            ],
            'group' => [
                'nullable',
                'string',
                'max:50',
            ],
        ];

        if ($key === 'app.logo') {
            $rules['value'] = [
                'required',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:2048',
            ];
        } else {
            $rules['value'] = $this->validationRules($key);
        }

        $data = $request->validate($rules);

        $oldValue = $this->settings->get($key);
        $newValue = $data['value'] ?? null;
        $uploadedLogoPath = null;

        if ($key === 'app.logo') {
            $uploadedLogoPath = $request->file('value')
                ->store('logos', 'public');

            if (! $uploadedLogoPath) {
                throw new \RuntimeException(
                    'Unable to store the university logo.'
                );
            }

            $newValue = $uploadedLogoPath;
        }

        try {
            $this->settings->set(
                $key,
                $newValue,
                $this->settingType($key),
                explode('.', $key, 2)[0],
            );
        } catch (\Throwable $exception) {
            if ($uploadedLogoPath !== null) {
                Storage::disk('public')->delete($uploadedLogoPath);
            }

            throw $exception;
        }

        if (
            $key === 'app.logo' &&
            is_string($oldValue) &&
            $oldValue !== '' &&
            $oldValue !== $newValue
        ) {
            Storage::disk('public')->delete($oldValue);
        }

        $this->audit->log(
            action: 'setting.updated',
            oldValues: ['value' => $oldValue],
            newValues: ['value' => $newValue],
            description: "تم تحديث الإعداد [{$key}]",
        );

        return redirect()
            ->route('admin.settings.index')
            ->with('success', "تم تحديث الإعداد [{$key}] بنجاح.");
    }

    public function updateGroup(
        Request $request,
        string $group
    ): RedirectResponse {
        if (! array_key_exists($group, self::ALLOWED_SETTINGS)) {
            abort(404);
        }

        $allowedKeys = self::ALLOWED_SETTINGS[$group];
        $submitted = $request->input('settings', []);

        if (! is_array($submitted)) {
            throw ValidationException::withMessages([
                'settings' => 'بيانات الإعدادات غير صالحة.',
            ]);
        }

        $hasLogo = $group === 'app' && $request->hasFile('logo');

        if ($submitted === [] && ! $hasLogo) {
            throw ValidationException::withMessages([
                'settings' => 'يرجى إدخال إعداد واحد على الأقل.',
            ]);
        }

        foreach (array_keys($submitted) as $key) {
            if (
                ! is_string($key) ||
                ! in_array($key, $allowedKeys, true) ||
                $key === 'app.logo'
            ) {
                throw ValidationException::withMessages([
                    'settings' => 'يوجد مفتاح إعداد غير مسموح بتعديله.',
                ]);
            }
        }

        $oldValues = [];
        $newValues = [];
        $settingsToSave = [];

        foreach ($submitted as $key => $value) {
            $validatedValue = Validator::make(
                ['value' => $value],
                ['value' => $this->validationRules($key)]
            )->validate()['value'];

            $oldValues[$key] = $this->settings->get($key);

            $settingsToSave[$key] = [
                'value' => $validatedValue,
                'type' => $this->settingType($key),
            ];

            $newValues[$key] = $validatedValue;
        }

        if ($hasLogo) {
            Validator::make(
                ['logo' => $request->file('logo')],
                [
                    'logo' => [
                        'required',
                        'image',
                        'mimes:png,jpg,jpeg,webp',
                        'max:2048',
                    ],
                ]
            )->validate();
        }

        $uploadedLogoPath = null;
        $oldLogoPath = null;

        try {
            if ($hasLogo) {
                $oldLogoPath = $this->settings->get('app.logo');
                $oldValues['app.logo'] = $oldLogoPath;

                $uploadedLogoPath = $request->file('logo')
                    ->store('logos', 'public');

                if (! $uploadedLogoPath) {
                    throw new \RuntimeException(
                        'Unable to store the university logo.'
                    );
                }

                $settingsToSave['app.logo'] = [
                    'value' => $uploadedLogoPath,
                    'type' => 'string',
                ];

                $newValues['app.logo'] = $uploadedLogoPath;
            }

            if ($settingsToSave === []) {
                throw ValidationException::withMessages([
                    'settings' => 'لا توجد إعدادات صالحة للحفظ.',
                ]);
            }

            $this->settings->setGroup(
                $group,
                $settingsToSave
            );
        } catch (\Throwable $exception) {
            if ($uploadedLogoPath !== null) {
                Storage::disk('public')->delete($uploadedLogoPath);
            }

            throw $exception;
        }

        // Delete the previous logo only after the new settings are saved.
        if (
            $uploadedLogoPath !== null &&
            is_string($oldLogoPath) &&
            $oldLogoPath !== '' &&
            $oldLogoPath !== $uploadedLogoPath
        ) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        $this->audit->log(
            action: 'settings.group_updated',
            oldValues: $oldValues,
            newValues: $newValues,
            description: "تم تحديث قسم إعدادات الجامعة [{$group}]",
        );

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'تم حفظ قسم الإعدادات بنجاح.');
    }

    public function bulkUpdate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'settings' => ['required', 'array', 'min:1'],
            'settings.*' => ['nullable', 'string', 'max:5000'],
        ]);

        $oldValues = [];
        $newValues = [];
        $settingsToSave = [];

        foreach ($data['settings'] as $key => $value) {
            if (! is_string($key) || ! $this->isAllowedKey($key)) {
                throw ValidationException::withMessages([
                    'settings' => 'توجد إعدادات غير مسموح بتعديلها.',
                ]);
            }

            if ($key === 'app.logo') {
                throw ValidationException::withMessages([
                    'settings' => 'يجب رفع الشعار باستخدام حقل الملف المخصص.',
                ]);
            }

            $validatedValue = Validator::make(
                ['value' => $value],
                ['value' => $this->validationRules($key)]
            )->validate()['value'];

            $oldValues[$key] = $this->settings->get($key);

            $settingsToSave[$key] = [
                'value' => $validatedValue,
                'type' => $this->settingType($key),
                'group' => explode('.', $key, 2)[0],
            ];

            $newValues[$key] = $validatedValue;
        }

        $this->settings->setMany($settingsToSave);

        $this->audit->log(
            action: 'settings.bulk_updated',
            oldValues: $oldValues,
            newValues: $newValues,
            description: count($settingsToSave) . ' إعدادات تم تحديثها',
        );

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'تم تحديث الإعدادات بنجاح.');
    }

    public function forget(string $key): RedirectResponse
    {
        if (! $this->isAllowedKey($key)) {
            abort(404);
        }

        $oldValue = $this->settings->get($key);

        $this->settings->forget($key);

        $this->audit->log(
            action: 'setting.forgotten',
            oldValues: ['value' => $oldValue],
            newValues: [],
            description: "تم حذف الإعداد [{$key}]، وسيتم استخدام القيمة الافتراضية.",
        );

        return redirect()
            ->route('admin.settings.index')
            ->with(
                'success',
                "تم حذف الإعداد [{$key}]، وسيتم استخدام القيمة الافتراضية."
            );
    }

    private function isAllowedKey(string $key): bool
    {
        foreach (self::ALLOWED_SETTINGS as $keys) {
            if (in_array($key, $keys, true)) {
                return true;
            }
        }

        return false;
    }

    private function validationRules(string $key): array
    {
        return match ($key) {
            'app.name' => [
                'required',
                'string',
                'max:255',
            ],
            'app.name_en' => [
                'nullable',
                'string',
                'max:255',
            ],
            'app.address' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'app.phone' => [
                'nullable',
                'string',
                'max:50',
            ],
            'app.email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'app.default_locale' => [
                'required',
                'in:ar,en',
            ],
            'appearance.primary_color',
            'appearance.secondary_color',
            'appearance.dark_color' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'academic.current_year' => [
                'nullable',
                'string',
                'max:50',
            ],
            'academic.current_semester' => [
                'nullable',
                'string',
                'max:50',
            ],
            'finance.currency' => [
                'required',
                'string',
                'max:10',
            ],
            'finance.currency_symbol' => [
                'nullable',
                'string',
                'max:20',
            ],
            'gpa.scale' => [
                'required',
                'string',
                'max:20',
            ],
            'gpa.max' => [
                'required',
                'numeric',
                'gt:0',
                'max:100',
            ],
            'gpa.passing_score' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'gpa.passing_gpa' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
            ],
            'file_number.student_format' => [
                'required',
                'string',
                'max:100',
            ],
            'file_number.invoice_format' => [
                'required',
                'string',
                'max:100',
            ],
            'file_number.receipt_format' => [
                'required',
                'string',
                'max:100',
            ],
            default => ['prohibited'],
        };
    }

    private function settingType(string $key): string
    {
        return match ($key) {
            'gpa.max',
            'gpa.passing_score',
            'gpa.passing_gpa' => 'float',
            default => 'string',
        };
    }
}
