@php
    $settings = app(\App\Services\SettingsService::class);

    // اللغة والاتجاه من middleware SetLocale
    $locale = app()->getLocale();
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';

    // هوية الجامعة
    $universityName = $locale === 'en'
        ? $settings->get('app.name_en', 'University of Health Sciences')
        : $settings->get('app.name', 'جامعة العلوم الصحية');

    $universityNameEn = $settings->get(
        'app.name_en',
        'University of Health Sciences'
    );

    $logo = $settings->get('app.logo');

    $logoUrl = $logo
        ? asset('storage/' . $logo)
        : asset('images/logo.png');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'استعادة كلمة المرور') — {{ $universityName }}</title>

    <link rel="icon" href="{{ $logoUrl }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 flex items-center justify-center p-4">

    <main class="w-full max-w-md animate-fade-in">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center bg-white rounded-full shadow-md p-3 mb-3">
                <img
                    src="{{ $logoUrl }}"
                    alt="{{ $universityName }}"
                    class="w-20 h-20 object-contain"
                >
            </div>

            <h1 class="text-xl font-bold text-emerald-900">
                {{ $universityName }}
            </h1>

            @if ($locale === 'ar')
                <p class="text-sm text-slate-500 mt-1" dir="ltr">
                    {{ $universityNameEn }}
                </p>
            @endif
        </div>

        @include('partials.flash')

        @yield('content')

        <footer class="text-center text-xs text-slate-400 mt-6">
            © {{ date('Y') }} {{ $universityName }}
            <span class="mx-1">—</span>
            Powered by SHARK TECHNOLOGY
        </footer>
    </main>

</body>
</html>
