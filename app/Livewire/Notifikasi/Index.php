<?php

namespace App\Livewire\Notifikasi;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $filter = 'semua';

    public string $cari = '';

    #[On('notifikasi::updated')]
    #[On('notifikasi::refresh')]
    public function refreshData(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $rows = Notification::query()
            ->where('user_id', Auth::id())
            ->when($this->filter === 'belum', fn ($q) => $q->where('is_read', false))
            ->when($this->filter === 'ng', fn ($q) => $q->where('type', 'ng'))
            ->when($this->cari, fn ($q) => $q->where(function ($sub) {
                $sub->where('title', 'like', "%{$this->cari}%")
                    ->orWhere('message', 'like', "%{$this->cari}%");
            }))
            ->latest()
            ->paginate(12);

        return view('livewire.notifikasi.index', ['rows' => $rows])
            ->extends('layouts.app', [
                'title' => __('notifikasi.title'),
                'pageTitle' => __('notifikasi.title'),
                'pageSubtitle' => __('notifikasi.subtitle'),
            ]);
    }

    #[Computed]
    public function statistik(): array
    {
        $base = fn () => Notification::where('user_id', Auth::id());

        return [
            'semua' => $base()->count(),
            'belum' => $base()->where('is_read', false)->count(),
            'ng' => $base()->where('type', 'ng')->count(),
        ];
    }

    public function setFilter(string $filter): void
    {
        $this->filter = $filter;
        $this->resetPage();
    }

    public function updatedCari(): void
    {
        $this->resetPage();
    }

    public function markRead(int $id): void
    {
        Notification::where('user_id', Auth::id())->find($id)?->markAsRead();

        $this->dispatch('notifikasi::updated');
    }

    public function markAllRead(): void
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $this->dispatch('notifikasi::updated');
        $this->dispatch('toast', [
            'title' => __('notifikasi.mark_all_read'),
            'severity' => 'success',
        ]);
    }

    public function delete(int $id): void
    {
        Notification::where('user_id', Auth::id())->find($id)?->delete();

        $this->dispatch('notifikasi::updated');
    }
}
