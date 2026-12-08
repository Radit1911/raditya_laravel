<div class="space-y-5">
    {{-- ══════════ IDENTITAS ══════════ --}}
    <section class="glass p-6">
        <div class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-brand-500/15 text-brand-400">
                <x-icon name="user" class="h-5 w-5" />
            </span>
            <div>
                <h2 class="text-base font-bold">{{ __('profile.identity') }}</h2>
                <p class="text-[11px] text-muted">{{ __('profile.subtitle') }}</p>
            </div>
        </div>

        <form wire:submit="saveProfile" class="mt-6 grid gap-5 lg:grid-cols-[auto_1fr]">
            {{-- Avatar --}}
            <div class="flex flex-col items-center gap-3">
                @if ($avatar)
                    <img src="{{ $avatar->temporaryUrl() }}" alt=""
                         class="h-24 w-24 rounded-3xl object-cover ring-4 ring-brand-500/25" />
                @elseif (auth()->user()->avatar)
                    <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}"
                         class="h-24 w-24 rounded-3xl object-cover ring-4 ring-brand-500/25" />
                @else
                    <span class="flex h-24 w-24 items-center justify-center rounded-3xl bg-gradient-to-br from-abyss-500 to-brand-700 text-2xl font-extrabold text-white">
                        {{ auth()->user()->initials() }}
                    </span>
                @endif

                <label class="btn btn-ghost w-full cursor-pointer !text-xs">
                    <x-icon name="photo" class="h-4 w-4" />
                    {{ __('profile.upload_avatar') }}
                    <input type="file" wire:model="avatar" accept="image/*" class="sr-only" />
                </label>

                @if (auth()->user()->avatar)
                    <button type="button" wire:click="deleteAvatar" class="text-[11px] font-semibold text-danger-400 hover:text-danger-500">
                        {{ __('profile.remove_avatar') }}
                    </button>
                @endif
                @error('avatar') <p class="text-[11px] text-danger-400">{{ $message }}</p> @enderror
            </div>

            {{-- Field --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="field-label" for="name">{{ __('auth.name') }}</label>
                    <input id="name" wire:model="name" type="text" class="input @error('name') input-error @enderror" />
                    @error('name') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="field-label" for="email">{{ __('auth.email') }}</label>
                    <input id="email" wire:model="email" type="email" class="input @error('email') input-error @enderror" />
                    @error('email') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="field-label" for="department">{{ __('auth.department') }}</label>
                    <input id="department" wire:model="department" type="text" class="input" />
                </div>

                <div>
                    <label class="field-label" for="phone">{{ __('auth.phone') }}</label>
                    <input id="phone" wire:model="phone" type="text" class="input" />
                </div>

                <div class="sm:col-span-2">
                    <p class="field-label">{{ __('profile.role') }}</p>
                    <div class="flex items-center gap-3 rounded-2xl border border-[var(--border-soft)] bg-[rgb(var(--surface-sunken)/0.6)] px-4 py-3">
                        <span class="badge {{ auth()->user()->isAdmin() ? 'badge-ng' : 'badge-info' }}">
                            {{ __('role.' . (auth()->user()->role ?: 'user')) }}
                        </span>
                        <p class="text-[11px] text-muted">
                            {{ auth()->user()->isAdmin() ? __('profile.role_admin_desc') : __('profile.role_user_desc') }}
                        </p>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" wire:loading.attr="disabled" class="btn btn-primary">
                        {{ __('common.save') }}
                    </button>
                </div>
            </div>
        </form>
    </section>

    <div class="grid gap-5 lg:grid-cols-2">
        {{-- ══════════ PREFERENSI ══════════ --}}
        <section class="glass p-6">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-neon-500/15 text-neon-400">
                    <x-icon name="moon" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-bold">{{ __('profile.preference') }}</h2>
                    <p class="text-[11px] text-muted">{{ __('profile.preference_desc') }}</p>
                </div>
            </div>

            <form wire:submit="savePreference" class="mt-6 space-y-4">
                <div>
                    <p class="field-label">{{ __('profile.language') }}</p>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach (['id' => 'Bahasa Indonesia', 'en' => 'English'] as $code => $label)
                            <label class="flex cursor-pointer items-center gap-2.5 rounded-2xl border px-3.5 py-3 transition {{ $language === $code ? 'border-brand-500 bg-brand-500/10' : 'border-[var(--border-soft)] bg-[rgb(var(--surface-sunken)/0.6)] hover:border-brand-500/50' }}">
                                <input type="radio" wire:model.live="language" value="{{ $code }}" class="sr-only" />
                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border-2 {{ $language === $code ? 'border-brand-500' : 'border-[var(--border-soft)]' }}">
                                    @if ($language === $code)
                                        <span class="h-2 w-2 rounded-full bg-brand-500"></span>
                                    @endif
                                </span>
                                <span class="truncate text-xs font-semibold">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <p class="field-label">{{ __('profile.theme') }}</p>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach (['dark' => ['profile.theme_dark', 'moon'], 'light' => ['profile.theme_light', 'sun']] as $value => [$label, $icon])
                            <label class="flex cursor-pointer items-center gap-2.5 rounded-2xl border px-3.5 py-3 transition {{ $theme === $value ? 'border-brand-500 bg-brand-500/10' : 'border-[var(--border-soft)] bg-[rgb(var(--surface-sunken)/0.6)] hover:border-brand-500/50' }}">
                                <input type="radio" wire:model.live="theme" value="{{ $value }}" class="sr-only" />
                                <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border-2 {{ $theme === $value ? 'border-brand-500' : 'border-[var(--border-soft)]' }}">
                                    @if ($theme === $value)
                                        <span class="h-2 w-2 rounded-full bg-brand-500"></span>
                                    @endif
                                </span>
                                <x-icon :name="$icon" class="h-4 w-4 shrink-0 text-muted" />
                                <span class="truncate text-xs font-semibold">{{ __($label) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" wire:loading.attr="disabled" class="btn btn-primary w-full">
                    {{ __('common.save') }}
                </button>
            </form>
        </section>

        {{-- ══════════ KEAMANAN ══════════ --}}
        <section class="glass p-6">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-volt-500/15 text-volt-400">
                    <x-icon name="shield" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="text-base font-bold">{{ __('profile.security') }}</h2>
                    <p class="text-[11px] text-muted">{{ __('profile.security_desc') }}</p>
                </div>
            </div>

            <form wire:submit="changePassword" class="mt-6 space-y-4">
                <div>
                    <label class="field-label" for="currentPassword">{{ __('profile.current_password') }}</label>
                    <input id="currentPassword" wire:model="currentPassword" type="password" autocomplete="current-password"
                           class="input @error('currentPassword') input-error @enderror" />
                    @error('currentPassword') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="field-label" for="newPassword">{{ __('profile.new_password') }}</label>
                    <input id="newPassword" wire:model="password" type="password" autocomplete="new-password"
                           placeholder="Min. 8 karakter"
                           class="input @error('password') input-error @enderror" />
                    @error('password') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="field-label" for="passwordConfirmation">{{ __('profile.confirm_password') }}</label>
                    <input id="passwordConfirmation" wire:model="password_confirmation" type="password" autocomplete="new-password"
                           class="input" />
                </div>

                <button type="submit" wire:loading.attr="disabled" class="btn btn-neon w-full">
                    <x-icon name="shield" class="h-4 w-4" />
                    {{ __('profile.change_password') }}
                </button>
            </form>
        </section>
    </div>

    {{-- ══════════ AKTIVITAS ══════════ --}}
    <section class="glass p-6">
        <h2 class="text-base font-bold">{{ __('profile.activity') }}</h2>

        <div class="mt-5 grid grid-cols-3 gap-3">
            @foreach ([
                ['label' => __('masuk.title'), 'value' => $this->aktivitas()['masuk'], 'icon' => 'masuk', 'color' => 'text-success-400'],
                ['label' => __('keluar.title'), 'value' => $this->aktivitas()['keluar'], 'icon' => 'keluar', 'color' => 'text-brand-400'],
                ['label' => __('laporan.title'), 'value' => $this->aktivitas()['laporan'], 'icon' => 'laporan', 'color' => 'text-neon-400'],
            ] as $a)
                <div class="rounded-2xl border border-[var(--border-soft)] bg-[rgb(var(--surface-sunken)/0.6)] p-4 text-center">
                    <x-icon :name="$a['icon']" class="mx-auto h-5 w-5 {{ $a['color'] }}" />
                    <p class="mt-2 text-2xl font-extrabold tabular-nums">{{ number_format($a['value']) }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted">{{ $a['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Logout --}}
    <section class="flex flex-col items-center justify-between gap-3 rounded-2xl border border-danger-500/25 bg-danger-500/8 p-5 sm:flex-row">
        <div class="text-center sm:text-left">
            <p class="text-sm font-bold">{{ __('profile.logout_title') }}</p>
            <p class="text-[11px] text-muted">{{ __('profile.logout_desc') }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger w-full sm:w-auto">
                <x-icon name="logout" class="h-4 w-4" />
                {{ __('nav.logout') }}
            </button>
        </form>
    </section>
</div>