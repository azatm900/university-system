@php
    $locale = session('locale', 'ar');
    $dir = $locale === 'ar' ? 'rtl' : 'ltr';
    app()->setLocale($locale);
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $dir }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'استعادة كلمة المرور') — جامعة العلوم الصحية</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 flex items-center justify-center p-4">

    <main class="w-full max-w-md animate-fade-in">
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center bg-white rounded-full shadow-md p-3 mb-3">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="شعار جامعة العلوم الصحية"
                    class="w-20 h-20 object-contain"
                >
            </div>

            <h1 class="text-xl font-bold text-emerald-900">
                جامعة العلوم الصحية
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                University of Health Sciences
            </p>
        </div>

        @include('partials.flash')

        @yield('content')

        <footer class="text-center text-xs text-slate-400 mt-6">
            © {{ date('Y') }} جامعة العلوم الصحية — v1.0
        </footer>
    </main>

</body>
</html>