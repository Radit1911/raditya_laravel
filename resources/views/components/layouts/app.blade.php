<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <title>{{ __('app.app.name') }} — {{ __('app.app.tagline') }}</title>

        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('surtec-mark.svg') }}" />

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net" />
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        <script>
            (function () {
                var theme = localStorage.getItem('theme') || 'dark';
                document.documentElement.classList.toggle('dark', theme === 'dark');
            })();
        </script>

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>

    <body class="bg-electro antialiased h-full page-enter">
        {{ $slot }}

        <!-- Global Toasts -->
        <div
            x-data
            x-cloak
            class="pointer-events-none fixed inset-x-0 bottom-6 z-[60] flex flex-col items-center gap-3 px-4 sm:items-end sm:justify-end sm:px-6"
        >
            <template x-for="toast in $store.toast.items" :key="toast.id">
                <div
                    x-init="$el.classList.add('animate-fade-up')"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="translate-y-4 opacity-0"
                    x-transition:enter-end="translate-y-0 opacity-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="translate-y-0 opacity-100"
                    x-transition:leave-end="translate-y-4 opacity-0"
                    class="pointer-events-auto glass relative flex w-full max-w-md items-start gap-3 overflow-hidden px-4 py-3 sm:px-5 sm:py-4"
                >
                    <div
                        class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl"
                        :class="toast.severity === 'danger' ? 'bg-danger-500/15 text-danger-400' : toast.severity === 'warning' ? 'bg-volt-500/15 text-volt-400' : toast.severity === 'success' ? 'bg-success-500/15 text-success-400' : 'bg-brand-500/15 text-brand-400'"
                    >
                        <template x-if="toast.severity === 'danger'">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" />
                            </svg>
                        </template>
                        <template x-if="toast.severity === 'warning'">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" />
                            </svg>
                        </template>
                        <template x-if="toast.severity === 'success'">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm13.36-1.814a.75.75 0 10-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 00-1.06 1.06l2.25 2.25a.75.75 0 001.14-.094l3.75-5.25z" clip-rule="evenodd" />
                            </svg>
                        </template>
                        <template x-if="!toast.severity || toast.severity === 'info'">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12zm8.25-3.75a.75.75 0 01.75-.75h.008a.75.75 0 01.75.75v.008a.75.75 0 01-.75.75H11a.75.75 0 01-.75-.75V8.25zm0 3.75a.75.75 0 01.75-.75h.008a.75.75 0 01.75.75v3.75a.75.75 0 01-.75.75H11a.75.75 0 01-.75-.75V12zm6.75-7.5a.75.75 0 00-1.5 0v2.25H9a.75.75 0 000 1.5h6.75v2.25a.75.75 0 001.5 0V9a.75.75 0 00-.75-.75H9a.75.75 0 00-.75.75v6.75a.75.75 0 001.5 0V12h6.75a.75.75 0 000-1.5H9.75V8.25z" clip-rule="evenodd" />
                            </svg>
                        </template>
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-strong/95" x-text="toast.title"></p>
                        <p class="mt-0.5 line-clamp-2 text-sm text-muted" x-text="toast.message"></p>
                    </div>

                    <button
                        type="button"
                        @click="$store.toast.dismiss(toast.id)"
                        class="btn btn-ghost !h-9 !w-9 !rounded-2xl !p-0 text-muted hover:text-strong"
                    >
                        <span class="sr-only">{{ __('common.close') }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                            <path d="M6.28 5.22a.75.75 0 00-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 101.06 1.06L10 11.06l3.72 3.72a.75.75 0 101.06-1.06L11.06 10l3.72-3.72a.75.75 0 00-1.06-1.06L10 8.94 6.28 5.22z" />
                        </svg>
                    </button>

                    <!-- progress -->
                    <span class="absolute inset-x-0 bottom-0 h-0.5 bg-gradient-to-r from-brand-400 via-neon-400 to-brand-500"></span>
                </div>
            </template>
        </div>

        @livewireScriptConfig
    </body>
</html>
