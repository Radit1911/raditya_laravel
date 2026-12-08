@php $title = __('auth.login_title'); @endphp

<x-layouts.auth :title="$title">
    <div class="glass p-7 sm:p-8">
        <div class="mb-7 text-center lg:text-left">
            <h1 class="text-2xl font-extrabold tracking-tight">{{ __('auth.login_title') }}</h1>
            <p class="mt-2 text-sm text-muted">{{ __('auth.login_subtitle') }}</p>
        </div>

        @if (session('success'))
            <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-success-500/30 bg-success-500/10 px-4 py-3 text-sm font-medium text-success-500">
                <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-danger-500/30 bg-danger-500/10 px-4 py-3 text-sm font-medium text-danger-500">
                <x-icon name="warning" class="mt-0.5 h-4 w-4 shrink-0" />
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        @php
            $loginOptions = [
                'admin' => ['icon' => 'shield', 'title' => __('auth.login_admin'), 'description' => __('auth.admin_login_description'), 'style' => 'border-brand-500/40 bg-brand-500/5'],
                'user' => ['icon' => 'user', 'title' => __('auth.login_user'), 'description' => __('auth.user_login_description'), 'style' => 'border-[var(--border-soft)] bg-[rgb(var(--surface-raised))]/40'],
            ];
            if ($selectedRole) {
                $loginOptions = array_intersect_key($loginOptions, [$selectedRole => true]);
            }
        @endphp

        <div class="grid gap-4 {{ $selectedRole ? 'md:grid-cols-1' : 'md:grid-cols-2' }}">
            @foreach ($loginOptions as $role => $login)
                <section class="rounded-2xl border p-4 {{ $login['style'] }}">
                    <div class="mb-4 flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl {{ $role === 'admin' ? 'bg-brand-500/15 text-brand-400' : 'bg-slate-500/15 text-muted' }}">
                            <x-icon :name="$login['icon']" class="h-4 w-4" />
                        </span>
                        <div>
                            <h2 class="text-sm font-bold">{{ $login['title'] }}</h2>
                            <p class="mt-1 text-[11px] leading-relaxed text-muted">{{ $login['description'] }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="role" value="{{ $role }}" />

                        <div>
                            <label for="{{ $role }}-email" class="field-label">{{ __('auth.email') }}</label>
                            <input id="{{ $role }}-email" name="email" type="email" value="{{ old('email') }}"
                                   required autocomplete="email" placeholder="{{ __('auth.email_placeholder') }}"
                                   class="input @error('email') input-error @enderror" />
                        </div>

                        <div>
                            <label for="{{ $role }}-password" class="field-label">{{ __('auth.password') }}</label>
                            <div class="relative" x-data="{ show: false }">
                                <input id="{{ $role }}-password" name="password"
                                       x-bind:type="show ? 'text' : 'password'" type="password" required
                                       autocomplete="current-password" placeholder="••••••••"
                                       class="input !pr-10 @error('password') input-error @enderror" />
                                <button type="button" @click="show = !show"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-muted transition hover:text-brand-500"
                                        :aria-label="show ? '{{ __('auth.hide_password') }}' : '{{ __('auth.show_password') }}'">
                                    <x-icon name="eye" class="h-4 w-4" />
                                </button>
                            </div>
                        </div>

                        <label class="flex cursor-pointer select-none items-center gap-2 text-xs text-muted">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                                   class="h-4 w-4 rounded border-[var(--border-soft)] bg-transparent text-brand-500 focus:ring-brand-500/40" />
                            {{ __('auth.remember') }}
                        </label>

                        <button type="submit" class="btn {{ $role === 'admin' ? 'btn-primary' : 'btn-ghost border border-[var(--border-soft)]' }} w-full !py-2.5">
                            <x-icon :name="$login['icon']" class="h-4 w-4" />
                            {{ $login['title'] }}
                        </button>
                    </form>
                </section>
            @endforeach
        </div>

            @if ($selectedRole)
                <a href="{{ route('login') }}" class="mt-4 block text-center text-xs font-semibold text-brand-400 transition hover:text-brand-300">
                    {{ __('auth.change_login_type') }}
                </a>
            @endif

        @error('role') <p class="mt-3 text-xs text-danger-400">{{ $message }}</p> @enderror
        @error('email') <p class="mt-3 text-xs text-danger-400">{{ $message }}</p> @enderror
        @error('password') <p class="mt-3 text-xs text-danger-400">{{ $message }}</p> @enderror

        <div class="mt-6 border-t border-[var(--border-soft)] pt-5 text-center">
            <p class="text-xs text-muted">{{ __('auth.registration_user_only') }}</p>
            <a href="{{ route('register') }}" class="btn btn-ghost mt-3 w-full border border-[var(--border-soft)]">
                <x-icon name="plus" class="h-4 w-4" />
                {{ __('auth.register_user') }}
            </a>
        </div>
    </div>

</x-layouts.auth>