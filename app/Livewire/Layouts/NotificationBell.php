<?php

namespace App\Livewire\Layouts;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class NotificationBell extends Component
{
    public int $unread = 0;

    public array $items = [];

    public bool $open = false;

    /** Notifikasi yang sudah dipush ke browser, agar tidak toast berulang. */
    public array $seen = [];

    public function mount(): void
    {
        $this->refreshData();
    }

    public function render()
    {
        return view('livewire.layouts.notification-bell');
    }

    /**
     * Polling ringan: hanya cek jumlah & ID terbaru.
     */
    #[On('notifikasi::refresh')]
    public function poll(): void
    {
        $before = $this->unread;

        $this->refreshData();

        // Toast otomatis bila ada notifikasi NG baru.
        foreach ($this->items as $item) {
            if ($item['type'] !== 'ng') {
                continue;
            }

            if (in_array($item['id'], $this->seen, true)) {
                continue;
            }

            $this->seen[] = $item['id'];

            $this->dispatch('toast', [
                'title' => $item['title'],
                'message' => $item['message'],
                'severity' => 'danger',
                'duration' => 10000,
            ]);
        }

        $this->seen = array_slice($this->seen, -25);

        // Badge naik → beri sinyal agar halaman lain ikut refresh.
        if ($this->unread > $before) {
            $this->dispatch('notifikasi::updated');
        }
    }

    public function toggle(): void
    {
        $this->open = ! $this->open;

        if ($this->open) {
            $this->refreshData();
        }
    }

    public function markAllRead(): void
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $this->refreshData();
        $this->dispatch('notifikasi::updated');
    }

    public function markRead(int $id): void
    {
        $item = Notification::where('user_id', Auth::id())->find($id);

        $item?->markAsRead();

        $this->refreshData();
    }

    private function refreshData(): void
    {
        $userId = Auth::id();

        if (! $userId) {
            return;
        }

        $this->unread = Notification::where('user_id', $userId)->where('is_read', false)->count();

        $this->items = Notification::where('user_id', $userId)
            ->latest()
            ->limit(8)
            ->get()
            ->map(fn (Notification $n) => [
                'id' => $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'message' => $n->message,
                'severity' => $n->severity,
                'url' => $n->url,
                'is_read' => (bool) $n->is_read,
                'time' => $n->created_at->diffForHumans(),
            ])
            ->all();
    }
}
