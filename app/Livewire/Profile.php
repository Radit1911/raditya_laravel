<?php

namespace App\Livewire;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\LaporanMingguan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class Profile extends Component
{
    use WithFileUploads;

    public string $name = '';

    public string $email = '';

    public ?string $phone = null;

    public ?string $department = null;

    public string $language = 'id';

    public string $theme = 'dark';

    public string $currentPassword = '';

    public string $password = '';

    public string $password_confirmation = '';

    public $avatar = null;

    public bool $showPassword = false;

    public function mount(): void
    {
        $user = Auth::user();

        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->department = $user->department;
        $this->language = $user->language ?? 'id';
        $this->theme = $user->theme ?? 'dark';
    }

    public function render()
    {
        return view('livewire.profile')
            ->extends('layouts.app', [
                'title' => __('profile.title'),
                'pageTitle' => __('profile.title'),
                'pageSubtitle' => __('profile.subtitle'),
            ]);
    }

    #[Computed]
    public function aktivitas(): array
    {
        $user = Auth::user();

        return [
            'masuk' => BarangMasuk::where('created_by', $user->id)->count(),
            'keluar' => BarangKeluar::where('created_by', $user->id)->count(),
            'laporan' => LaporanMingguan::where('created_by', $user->id)->count(),
        ];
    }

    public function saveProfile(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'department' => ['nullable', 'string', 'max:255'],
        ], [], [
            'name' => __('auth.name'),
            'email' => __('auth.email'),
        ]);

        $user->fill($validated);

        if ($this->avatar) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $this->avatar->store('avatar', 'public');
        }

        $user->save();

        $this->avatar = null;

        $this->dispatch('toast', [
            'title' => __('profile.saved'),
            'severity' => 'success',
        ]);
    }

    public function savePreference(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'language' => ['required', Rule::in(['id', 'en'])],
            'theme' => ['required', Rule::in(['dark', 'light'])],
        ]);

        $user->forceFill($validated)->save();

        if ($validated['language'] !== app()->getLocale()) {
            session()->put('locale', $validated['language']);
        }

        $this->dispatch('toast', [
            'title' => __('profile.preference_saved'),
            'severity' => 'success',
        ]);

        // Muat ulang agar tema & bahasa langsung diterapkan ke seluruh halaman.
        $this->dispatch('prefs-updated');
    }

    public function changePassword(): void
    {
        $validated = $this->validate([
            'currentPassword' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [], [
            'currentPassword' => __('profile.current_password'),
            'password' => __('auth.password'),
        ]);

        Auth::user()->forceFill(['password' => Hash::make($validated['password'])])->save();

        $this->currentPassword = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->showPassword = false;

        $this->dispatch('toast', [
            'title' => __('profile.password_changed'),
            'severity' => 'success',
        ]);
    }

    public function deleteAvatar(): void
    {
        $user = Auth::user();

        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
            $user->forceFill(['avatar' => null])->save();
        }

        $this->dispatch('toast', [
            'title' => __('profile.avatar_removed'),
            'severity' => 'success',
        ]);
    }
}
