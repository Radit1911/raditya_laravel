@php $title = __('auth.register_title'); @endphp

<x-layouts.auth :title="$title">
    <div class="glass p-7 sm:p-8">
        <div class="mb-7 text-center lg:text-left">
            <h1 class="text-2xl font-extrabold tracking-tight">{{ __('auth.register_title') }}</h1>
            <p class="mt-2 text-sm text-muted">{{ __('auth.register_subtitle') }}</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-danger-500/30 bg-danger-500/10 px-4 py-3 text-sm font-medium text-danger-500">
                <x-icon name="warning" class="mt-0.5 h-4 w-4 shrink-0" />
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="field-label">{{ __('auth.name') }}</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                        <x-icon name="user" class="h-4 w-4" />
                    </span>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                           autocomplete="name" placeholder="Nama Lengkap"
                           class="input !pl-10 @error('name') input-error @enderror" />
                </div>
            </div>

            <div>
                <label for="email" class="field-label">{{ __('auth.email') }}</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                        <x-icon name="globe" class="h-4 w-4" />
                    </span>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required
                           autocomplete="email" placeholder="nama@perusahaan.com"
                           class="input !pl-10 @error('email') input-error @enderror" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="department" class="field-label">{{ __('auth.department') }}</label>
                    <input id="department" name="department" type="text" value="{{ old('department') }}"
                           autocomplete="organization-title" placeholder="Quality Control"
                           class="input @error('department') input-error @enderror" />
                </div>
                <div>
                    <label for="phone" class="field-label">{{ __('auth.phone') }}</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                           autocomplete="tel" placeholder="08xxxxxxxxxx"
                           class="input @error('phone') input-error @enderror" />
                </div>
            </div>

            <div>
                <label for="password" class="field-label">{{ __('auth.password') }}</label>
                <div class="relative" x-data="{ show: false }">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                        <x-icon name="shield" class="h-4 w-4" />
                    </span>
                    <input id="password" name="password" x-bind:type="show ? 'text' : 'password'" type="password" required
                           autocomplete="new-password" placeholder="Min. 8 karakter"
                           class="input !px-10 @error('password') input-error @enderror" />
                    <button type="button" @click="show = !show"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-muted transition hover:text-brand-500"
                            :aria-label="show ? '{{ __('auth.hide_password') }}' : '{{ __('auth.show_password') }}'">
                        <x-icon name="eye" class="h-4 w-4" />
                    </button>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="field-label">{{ __('auth.password_confirmation') }}</label>
                <div class="relative">
                    <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                        <x-icon name="check" class="h-4 w-4" />
                    </span>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           autocomplete="new-password" placeholder="Ulangi kata sandi"
                           class="input !pl-10" />
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-full !py-3">
                <x-icon name="plus" class="h-4 w-4" />
                {{ __('auth.register') }}
            </button>
        </form>

        <div class="mt-7 border-t border-[var(--border-soft)] pt-5 text-center text-sm text-muted">
            {{ __('auth.have_account') }}
            <a href="{{ route('login') }}" class="font-semibold text-brand-500 transition hover:text-brand-400">
                {{ __('auth.login') }}
            </a>
        </div>
    </div>
</x-layouts.auth>