import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm.js';

window.Alpine = Alpine;

/**
 * Tema: dark / light — disimpan di localStorage agar tidak berkedip
 * saat halaman dimuat ulang.
 */
const getStoredTheme = () => {
    const theme = localStorage.getItem('theme');
    return theme === 'light' || theme === 'dark' ? theme : 'dark';
};

const applyTheme = (theme) => {
    document.documentElement.classList.toggle('dark', theme === 'dark');
    localStorage.setItem('theme', theme);
};

applyTheme(getStoredTheme());

Alpine.store('theme', {
    value: getStoredTheme(),

    init() {
        this.value = getStoredTheme();
    },

    toggle() {
        this.value = this.value === 'dark' ? 'light' : 'dark';
        applyTheme(this.value);
    },

    set(theme) {
        this.value = theme;
        applyTheme(theme);
    },
});

/**
 * Jam digital real-time pada topbar.
 */
Alpine.store('clock', {
    now: '',

    init() {
        this.tick();
        setInterval(() => this.tick(), 1000);
    },

    tick() {
        this.now = new Date().toLocaleString('id-ID', {
            weekday: 'short',
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
        });
    },
});

/**
 * Toast — dipakai untuk notifikasi NG real-time.
 */
Alpine.store('toast', {
    items: [],
    nextId: 1,

    push(item) {
        const id = this.nextId++;
        this.items.push({ id, ...item });
        setTimeout(() => this.dismiss(id), item.duration ?? 8000);
    },

    dismiss(id) {
        this.items = this.items.filter((i) => i.id !== id);
    },
});

Livewire.start();

/**
 * Jembatan event Livewire → Alpine store.
 * $this->dispatch('toast', [...]) di Livewire akan memicu listener ini.
 */
window.addEventListener('toast', (event) => {
    const store = Alpine.store('toast');
    const payload = Array.isArray(event.detail) ? event.detail[0] : event.detail;

    if (payload && store) {
        store.push(payload);
    }
});

/**
 * Preferensi disimpan di server (tabel users), jadi setelah diubah
 * halaman dimuat ulang agar server & client konsisten.
 */
window.addEventListener('prefs-updated', () => {
    window.location.reload();
});

