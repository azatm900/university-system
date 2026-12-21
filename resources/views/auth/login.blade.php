@php
    $isArabic = app()->getLocale() === 'ar';

    $loginText = [
        'page_title' => $isArabic
            ? 'تسجيل الدخول — جامعة العلوم الصحية'
            : 'Login — University of Health Sciences',

        'university' => $isArabic
            ? 'جامعة العلوم الصحية'
            : 'University of Health Sciences',

        'logo_alt' => $isArabic
            ? 'شعار جامعة العلوم الصحية'
            : 'University of Health Sciences Logo',

        'tagline' => $isArabic
            ? 'نبني أطباء المستقبل'
            : 'Building the Doctors of Tomorrow',

        'subtitle' => $isArabic
            ? 'التميز في التعليم الصحي'
            : 'Excellence in Health Education',

        'welcome' => $isArabic
            ? 'مرحبًا بعودتك'
            : 'Welcome Back',

        'login_description' => $isArabic
            ? 'سجّل الدخول للمتابعة إلى النظام'
            : 'Sign in to continue to the system',

        'login_field' => $isArabic
            ? 'البريد الإلكتروني أو الرقم الجامعي'
            : 'Email Address or Student Number',

        'password' => $isArabic
            ? 'كلمة المرور'
            : 'Password',

        'remember' => $isArabic
            ? 'تذكرني'
            : 'Remember me',

        'login_button' => $isArabic
            ? 'تسجيل الدخول'
            : 'Sign In',

        'loading' => $isArabic
            ? 'جارٍ التحقق...'
            : 'Signing in...',

        'design' => $isArabic
            ? 'تصميم وتطوير'
            : 'Designed and Developed',

        'copyright' => $isArabic
            ? 'جامعة العلوم الصحية'
            : 'University of Health Sciences',

        'placeholder' => $isArabic
            ? 'البريد الإلكتروني أو الرقم الجامعي'
            : 'Email Address or Student Number',
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ $isArabic ? 'ar' : 'en' }}"
      dir="{{ $isArabic ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $loginText['page_title'] }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        maroon: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b'
                        },
                        gold: {
                            400: '#d4af37',
                            500: '#c5a028'
                        },
                    },

                    fontFamily: {
                        sans: ['Cairo', 'sans-serif']
                    },

                    animation: {
                        'fade-in': 'fadeIn 0.8s ease-out',
                        'slide-up': 'slideUp 0.8s ease-out',
                        'shake': 'shake 0.5s ease-in-out',
                        'float': 'float 6s ease-in-out infinite',
                    },

                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },

                        slideUp: {
                            '0%': {
                                opacity: '0',
                                transform: 'translateY(30px)'
                            },
                            '100%': {
                                opacity: '1',
                                transform: 'translateY(0)'
                            }
                        },

                        shake: {
                            '0%, 100%': { transform: 'translateX(0)' },
                            '25%': { transform: 'translateX(-5px)' },
                            '75%': { transform: 'translateX(5px)' }
                        },

                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' }
                        },
                    }
                }
            }
        }
    </script>

    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&display=swap"
        rel="stylesheet"
    >

    <style>
        body {
            font-family: 'Cairo', sans-serif;
        }

        .bg-pattern {
            background-image:
                radial-gradient(
                    circle at 20% 50%,
                    rgba(255,255,255,0.05) 0%,
                    transparent 50%
                ),
                radial-gradient(
                    circle at 80% 80%,
                    rgba(255,255,255,0.05) 0%,
                    transparent 50%
                );
        }

        .input-focus {
            transition: all 0.3s ease;
        }

        .input-focus:focus-within {
            box-shadow: 0 0 0 3px rgba(123, 30, 58, 0.1);
            border-color: #7B1E3A;
        }

        .btn-loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .form-panel::-webkit-scrollbar {
            width: 6px;
        }

        .form-panel::-webkit-scrollbar-thumb {
            background: #d1d5db;
            border-radius: 3px;
        }

        @media (max-height: 700px) {
            .compact {
                padding-top: 1rem !important;
                padding-bottom: 1rem !important;
            }

            .compact h2 {
                font-size: 1.5rem !important;
            }
        }

        /* Responsive + Attractive */

        #loginForm {
            max-width: 28rem;
            width: 100%;
            margin-left: auto;
            margin-right: auto;
        }

        .form-panel {
            background: linear-gradient(
                160deg,
                #f9fafb 0%,
                #ffffff 45%,
                #f0fdf4 100%
            );
        }

        .input-focus:focus-within {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.15);
        }

        #submitBtn {
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }

        #submitBtn:active {
            transform: translateY(1px) scale(0.99) !important;
        }

        @media (max-width: 640px) {
            .form-panel {
                padding: 1.25rem !important;
            }

            .form-panel input:not([type='checkbox']),
            #submitBtn {
                min-height: 48px;
                font-size: 16px;
            }

            .form-panel h2 {
                font-size: 1.6rem !important;
            }
        }

        @media (min-width: 1536px) {
            #loginForm {
                max-width: 30rem;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-gray-50">

    <div class="flex min-h-screen {{ $isArabic ? 'lg:flex-row-reverse' : 'lg:flex-row' }}">

        <!-- Brand Panel -->

        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-emerald-900 via-emerald-800 to-emerald-700 relative overflow-hidden items-center justify-center p-12">

            <div class="absolute inset-0 bg-pattern"></div>

            <div class="absolute top-10 right-10 w-32 h-32 bg-white/5 rounded-full blur-xl animate-float"></div>

            <div
                class="absolute bottom-20 left-10 w-40 h-40 bg-white/5 rounded-full blur-xl animate-float"
                style="animation-delay: 2s;"
            ></div>

            <div
                class="absolute top-1/2 left-1/4 w-24 h-24 bg-white/5 rounded-full blur-xl animate-float"
                style="animation-delay: 4s;"
            ></div>

            <div class="relative z-10 text-center animate-slide-up">

                <div class="mb-8 inline-block p-4 bg-white rounded-full shadow-2xl">

                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="{{ $loginText['logo_alt'] }}"
                        class="w-40 h-40 object-contain"
                    >

                </div>

                <h1 class="text-4xl font-extrabold text-white mb-4">
                    {{ $loginText['university'] }}
                </h1>

                <p class="text-lg text-emerald-100 mb-2">
                    {{ $isArabic ? 'University of Health Sciences' : 'جامعة العلوم الصحية' }}
                </p>

                <div class="w-24 h-1 bg-gold-400 mx-auto my-6 rounded-full"></div>

                <p class="text-emerald-200 text-lg">
                    {{ $loginText['tagline'] }}
                </p>

                <p class="text-emerald-300 text-sm mt-2">
                    {{ $loginText['subtitle'] }}
                </p>

            </div>
        </div>

        <!-- Login Form Panel -->

        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 form-panel overflow-y-auto">

            <div class="w-full max-w-md animate-fade-in">

                <!-- Mobile Logo -->

                <div class="lg:hidden text-center mb-8">

                    <div class="inline-block p-3 bg-white rounded-full shadow-lg mb-4">

                        <img
                            src="{{ asset('images/logo.png') }}"
                            alt="{{ $loginText['logo_alt'] }}"
                            class="w-24 h-24 object-contain"
                        >

                    </div>

                    <h1 class="text-2xl font-bold text-maroon-800">
                        {{ $loginText['university'] }}
                    </h1>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $isArabic ? 'University of Health Sciences' : 'جامعة العلوم الصحية' }}
                    </p>

                </div>

                <!-- Welcome -->

                <div class="text-center mb-8">

                    <h2 class="text-3xl font-bold text-gray-800">
                        {{ $loginText['welcome'] }}
                    </h2>

                    <p class="text-gray-500 mt-2">
                        {{ $loginText['login_description'] }}
                    </p>

                </div>

                <!-- Validation Errors -->

                @if (isset($errors) && $errors->any())

                    <div class="mb-6 p-4 rounded-xl bg-red-50 border-r-4 border-red-500 text-red-800 text-sm animate-shake">

                        @foreach ($errors->all() as $err)

                            <p class="flex items-center gap-2">

                                <svg
                                    class="w-4 h-4 flex-shrink-0"
                                    fill="currentColor"
                                    viewBox="0 0 20 20"
                                >
                                    <path
                                        fill-rule="evenodd"
                                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                        clip-rule="evenodd"
                                    />
                                </svg>

                                {{ $err }}

                            </p>

                        @endforeach

                    </div>

                @endif

                <!-- Status Message -->

                @if (session('status'))

                    <div class="mb-6 p-4 rounded-xl bg-green-50 border-r-4 border-green-500 text-green-800 text-sm">

                        {{ session('status') }}

                    </div>

                @endif

                <!-- Login Form -->

                <form
                    method="POST"
                    action="{{ route('login.attempt') }}"
                    class="space-y-5"
                    id="loginForm"
                >

                    @csrf

                    <!-- Email / Student Number -->

                    <div>

                        <label
                            for="login"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            {{ $loginText['login_field'] }}
                        </label>

                        <div class="relative input-focus rounded-xl border border-gray-300 bg-white">

                            <div class="absolute inset-y-0 {{ $isArabic ? 'right-0 pr-3' : 'left-0 pl-3' }} flex items-center pointer-events-none">

                                <svg
                                    class="w-5 h-5 text-gray-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"
                                    />
                                </svg>

                            </div>

                            <input
                                id="login"
                                name="login"
                                type="text"
                                value="{{ old('login') }}"
                                required
                                autofocus
                                autocomplete="username"
                                class="w-full py-3 {{ $isArabic ? 'pr-10 pl-4' : 'pl-10 pr-4' }} bg-transparent border-none outline-none text-gray-800 placeholder-gray-400 rounded-xl"
                                placeholder="{{ $loginText['placeholder'] }}"
                            >

                        </div>

                    </div>

                    <!-- Password -->

                    <div>

                        <label
                            for="password"
                            class="block text-sm font-semibold text-gray-700 mb-2"
                        >
                            {{ $loginText['password'] }}
                        </label>

                        <div class="relative input-focus rounded-xl border border-gray-300 bg-white">

                            <div class="absolute inset-y-0 {{ $isArabic ? 'right-0 pr-3' : 'left-0 pl-3' }} flex items-center pointer-events-none">

                                <svg
                                    class="w-5 h-5 text-gray-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                    />
                                </svg>

                            </div>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                class="w-full py-3 {{ $isArabic ? 'pr-10 pl-12' : 'pl-10 pr-12' }} bg-transparent border-none outline-none text-gray-800 placeholder-gray-400 rounded-xl"
                                placeholder="••••••••"
                            >

                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 {{ $isArabic ? 'left-0 pl-3' : 'right-0 pr-3' }} flex items-center text-gray-400 hover:text-maroon-700 transition"
                                aria-label="{{ $isArabic ? 'إظهار أو إخفاء كلمة المرور' : 'Show or hide password' }}"
                            >

                                <svg
                                    id="eyeIcon"
                                    class="w-5 h-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                    />

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                                    />
                                </svg>

                            </button>

                        </div>

                    </div>

                    <!-- Remember Me / Forgot Password -->

                    <div class="flex items-center justify-between">

                        <label class="flex items-center gap-2 cursor-pointer">

                            <input
                                type="checkbox"
                                name="remember"
                                id="remember"
                                value="1"
                                class="w-4 h-4 text-maroon-700 border-gray-300 rounded focus:ring-maroon-500"
                            >

                            <span class="text-sm text-gray-600">
                                {{ $loginText['remember'] }}
                            </span>

                        </label>

                        <a
                            href="{{ route('password.request') }}"
                            class="text-sm text-maroon-700 hover:text-maroon-900 font-semibold transition"
                        >
                            {{ __('password.request.link') }}
                        </a>

                    </div>

                    <!-- Submit Button -->

                    <button
                        type="submit"
                        id="submitBtn"
                        class="w-full bg-gradient-to-l from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-emerald-600/40 hover:shadow-emerald-500/60 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2"
                    >

                        <span id="btnText">
                            {{ $loginText['login_button'] }}
                        </span>

                        <svg
                            id="btnSpinner"
                            class="hidden w-5 h-5 animate-spin"
                            fill="none"
                            viewBox="0 0 24 24"
                        >
                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4"
                            ></circle>

                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                            ></path>
                        </svg>

                    </button>

                </form>

                <!-- Footer -->

                <div class="mt-10 text-center">

                    <div class="flex items-center justify-center gap-2 text-xs text-gray-400">

                        <span class="w-8 h-px bg-gray-300"></span>

                        <span>
                            {{ $loginText['design'] }}
                        </span>

                        <span class="w-8 h-px bg-gray-300"></span>

                    </div>

                    <p class="mt-2 text-sm font-semibold text-gray-500">

                        @if ($isArabic)
                            <span class="text-maroon-800">شارك</span> تكنولوجي
                        @else
                            <span class="text-maroon-800">SHARK</span> TECHNOLOGY
                        @endif

                    </p>

                    <p class="text-xs text-gray-400 mt-1">

                        © {{ date('Y') }} {{ $loginText['copyright'] }} — v1.0

                    </p>

                </div>

            </div>

        </div>

    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');

            if (input.type === 'password') {
                input.type = 'text';

                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
            } else {
                input.type = 'password';

                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            const txt = document.getElementById('btnText');
            const spinner = document.getElementById('btnSpinner');

            btn.classList.add('btn-loading');

            txt.textContent = @json($loginText['loading']);

            spinner.classList.remove('hidden');
        });
    </script>

</body>
</html>
