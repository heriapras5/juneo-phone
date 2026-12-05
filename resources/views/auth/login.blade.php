<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ \App\Models\Setting::getValue('nama_toko', 'Juneo Phone') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @php
        $logoSetting = \App\Models\Setting::getValue('logo');
        $logoUrl = $logoSetting ? route('storage.file', $logoSetting) : null;
        $logoDisplayPath = public_path('logo-display.png');
        $logoDisplayUrl = file_exists($logoDisplayPath)
            ? asset('logo-display.png') . '?v=' . filemtime($logoDisplayPath)
            : $logoUrl;
        $faviconPath = public_path('favicon.png');
        $faviconUrl = asset('favicon.png') . '?v=' . (file_exists($faviconPath) ? filemtime($faviconPath) : time());
        $faviconIcoPath = public_path('favicon.ico');
        $faviconIcoUrl = asset('favicon.ico') . '?v=' . (file_exists($faviconIcoPath) ? filemtime($faviconIcoPath) : time());
        $namaToko = \App\Models\Setting::getValue('nama_toko', 'Juneo Phone');
        $subtitle = \App\Models\Setting::getValue('subtitle', 'Service Hp Android & iPhone');
    @endphp

    <link rel="icon" type="image/x-icon" href="{{ $faviconIcoUrl }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $faviconUrl }}">
    <link rel="shortcut icon" type="image/png" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">

    <style>
        @media (prefers-reduced-motion: reduce) {
            .brand-logo-scene {
                animation: none;
            }
        }
    </style>
</head>
<body class="min-h-dvh bg-slate-950 font-sans text-slate-900 antialiased">
    <div class="fixed inset-0 bg-cover bg-center bg-no-repeat brightness-110 saturate-110" style="background-image: url('{{ asset('bg-login.png') }}');"></div>
    <div class="fixed inset-0 bg-slate-950/35"></div>
    <div class="fixed inset-0 bg-[radial-gradient(ellipse_at_center,_transparent_20%,_rgba(2,6,23,0.70)_100%)]"></div>
    <div class="fixed inset-0 bg-gradient-to-br from-slate-950/40 via-transparent to-amber-950/30"></div>
    <div class="pointer-events-none fixed -right-40 -top-40 h-[26rem] w-[26rem] rounded-full bg-amber-500/10 blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-40 -left-40 h-[26rem] w-[26rem] rounded-full bg-yellow-400/10 blur-3xl"></div>

    <main class="relative z-10 flex min-h-dvh w-full items-center justify-center px-4 py-8 sm:px-6">
        <div class="w-full max-w-[20rem] sm:max-w-[22rem]">
            <div class="group rounded-[1.75rem] p-[3px] bg-gradient-to-br from-amber-300/50 via-amber-500/25 to-amber-700/40 clay-glow transition-shadow duration-300">
                <div class="clay bg-white p-4 sm:p-5">
                    {{-- Logo --}}
                    <div class="mb-3 flex justify-center">
                        <div class="brand-logo-wrap relative rounded-full transition-all duration-300 hover:-translate-y-1 hover:scale-105">
                            <div class="brand-logo-scene relative h-16 w-16 rounded-full sm:h-20 sm:w-20">
                                <div class="pointer-events-none absolute -bottom-3 left-1/2 z-0 h-3 w-16 -translate-x-1/2 rounded-full bg-black/55 blur-md sm:w-20"></div>

                                @if($logoDisplayUrl)
                                    <img src="{{ $logoDisplayUrl }}" alt="Logo {{ $namaToko }}" loading="eager" decoding="async"
                                        class="absolute inset-0 z-10 h-full w-full rounded-full object-cover"
                                        onerror="this.onerror=null;this.src='{{ asset('favicon.png') }}';">
                                @else
                                    <span class="absolute inset-0 z-10 flex items-center justify-center rounded-full bg-gradient-to-br from-yellow-300 to-amber-600 text-slate-950">
                                        <i class="fas fa-mobile-screen-button text-lg"></i>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 text-center">
                        <h1 class="text-lg font-bold tracking-tight text-slate-900">{{ $namaToko }}</h1>
                        <p class="mt-1 text-xs text-slate-600">{{ $subtitle }}</p>
                    </div>

                @if(session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-cloak
                    x-transition:enter="transition-opacity duration-100"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity duration-100"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="mb-4 flex items-start gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <i class="fas fa-check-circle mt-0.5 text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if(session('error'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-cloak
                    x-transition:enter="transition-opacity duration-100"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity duration-100"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="mb-4 flex items-start gap-2.5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <i class="fas fa-exclamation-circle mt-0.5 text-red-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}" x-data="{ loading: false, showPassword: false }"
                    @submit="loading = true" class="space-y-3.5">
                    @csrf

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-slate-800">Email</label>
                        <div class="relative">
                            <i class="fas fa-envelope pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-500"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                                autocomplete="email" placeholder="Masukkan email"
                                class="h-10 w-full rounded-xl border bg-white pl-10 pr-3.5 text-sm text-slate-900 placeholder-slate-500 outline-none transition focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 @error('email') border-red-400 @else border-slate-300 @enderror">
                        </div>
                        @error('email')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                <i class="fas fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <div class="mb-1.5">
                            <label for="password" class="block text-sm font-semibold text-slate-800">Password</label>
                        </div>
                        <div class="relative">
                            <i class="fas fa-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-slate-500"></i>
                            <input id="password" :type="showPassword ? 'text' : 'password'" type="password" name="password" required
                                autocomplete="current-password" placeholder="Masukkan password"
                                class="h-10 w-full rounded-xl border border-slate-300 bg-white pl-10 pr-11 text-sm text-slate-900 placeholder-slate-500 outline-none transition focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 @error('password') border-red-400 @enderror">
                            <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-2.5 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                :title="showPassword ? 'Sembunyikan password' : 'Tampilkan password'">
                                <i class="fas text-sm" :class="showPassword ? 'fa-eye-slash' : 'fa-eye'"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs font-medium text-red-600">
                                <i class="fas fa-circle-exclamation"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <label class="flex cursor-pointer select-none items-center gap-2.5 text-sm text-slate-700">
                        <input type="checkbox" name="remember"
                            class="h-4 w-4 rounded border-slate-300 accent-amber-500 focus:ring-2 focus:ring-amber-500/30">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" :disabled="loading"
                        class="flex h-10 w-full items-center justify-center gap-2 clay-btn px-4 text-sm disabled:cursor-not-allowed disabled:opacity-60">
                        <i x-show="!loading" class="fas fa-sign-in-alt"></i>
                        <i x-show="loading" class="fas fa-spinner fa-spin"></i>
                        <span x-text="loading ? 'Memproses...' : 'Masuk'"></span>
                    </button>
                </form>

                <div class="my-3.5 flex items-center gap-3">
                    <div class="h-px flex-1 bg-slate-200"></div>
                    <span class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-600">atau</span>
                    <div class="h-px flex-1 bg-slate-200"></div>
                </div>

                <a href="{{ route('auth.google') }}"
                    class="flex h-10 w-full items-center justify-center gap-2.5 rounded-xl border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-800 shadow-sm transition hover:border-amber-400 hover:bg-amber-50 focus:outline-none focus:ring-4 focus:ring-amber-500/20">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                    </svg>
                    <span>Masuk dengan Google</span>
                </a>

                <div class="mt-4 border-t border-slate-200 pt-3 text-center">
                    <p class="text-xs leading-relaxed text-slate-500">
                        &copy; {{ date('Y') }} {{ $namaToko }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    </main>
</body>
</html>
