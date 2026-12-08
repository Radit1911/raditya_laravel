<?php

namespace App\Providers;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\LaporanMingguan;
use App\Models\Material;
use App\Models\Panacipta;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Admin memiliki akses penuh ke semua master data & transaksi.
        Gate::before(function (User $user) {
            return $user->isAdmin() ? true : null;
        });

        // User (non-admin) hanya boleh melihat data.
        Gate::define('view', fn (User $user) => true);

        Gate::define('create', fn (User $user) => false);
        Gate::define('update', fn (User $user) => false);
        Gate::define('delete', fn (User $user) => false);

        Gate::define('manage', function (User $user, string $ability) {
            return $user->isAdmin();
        });

        // Batasi resource yang boleh diakses user biasa ke mode read-only.
        Gate::resource('panaciptas', Panacipta::class);
        Gate::resource('materials', Material::class);
        Gate::resource('barang-masuk', BarangMasuk::class);
        Gate::resource('barang-keluar', BarangKeluar::class);
        Gate::resource('laporan-mingguan', LaporanMingguan::class);
    }
}
