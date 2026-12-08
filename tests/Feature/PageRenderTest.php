<?php

namespace Tests\Feature;

use App\Livewire\BarangKeluar\Index as BarangKeluarIndex;
use App\Livewire\BarangMasuk\Index as BarangMasukIndex;
use App\Models\Panacipta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PageRenderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function publicPages(): array
    {
        return [
            'landing' => ['landing'],
            'login' => ['login'],
            'register' => ['register'],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function protectedPages(): array
    {
        return [
            'dashboard' => ['dashboard'],
            'barang masuk' => ['barang-masuk.index'],
            'barang keluar' => ['barang-keluar.index'],
            'material' => ['material.index'],
            'panacipta' => ['panacipta.index'],
            'laporan mingguan' => ['laporan-mingguan.index'],
            'notifikasi' => ['notifikasi.index'],
            'profile' => ['profile'],
        ];
    }

    #[DataProvider('publicPages')]
    public function test_public_pages_render(string $routeName): void
    {
        $this->get(route($routeName))->assertOk();
    }

    #[DataProvider('protectedPages')]
    public function test_protected_pages_render_for_admin(string $routeName): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route($routeName))
            ->assertOk();
    }

    public function test_dashboard_renders_when_panacipta_has_no_incoming_goods(): void
    {
        Panacipta::create([
            'kode' => 'SUP-001',
            'nama' => 'Supplier Tanpa Barang Masuk',
        ]);

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('dashboard'))
            ->assertOk();
    }

    #[DataProvider('protectedPages')]
    public function test_protected_pages_render_for_user(string $routeName): void
    {
        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get(route($routeName))
            ->assertOk();
    }

    public function test_landing_page_uses_english_copy_when_english_is_selected(): void
    {
        $this->withSession(['locale' => 'en'])
            ->get(route('landing'))
            ->assertOk()
            ->assertSee(__('landing.hero.title', [], 'en'))
            ->assertSee(__('landing.features.incoming_title', [], 'en'))
            ->assertSee(__('landing.workflow.eyebrow', [], 'en'))
            ->assertSee(__('landing.permissions.eyebrow', [], 'en'))
            ->assertDontSee(__('landing.hero.title', [], 'id'));
    }

    public function test_dashboard_uses_english_copy_for_english_user(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'language' => 'en']))
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee(__('dashboard.welcome', [], 'en'))
            ->assertSee(__('dashboard.tren_masuk', [], 'en'))
            ->assertDontSee(__('dashboard.welcome', [], 'id'));
    }

    #[DataProvider('protectedPages')]
    public function test_protected_pages_render_in_english(string $routeName): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'language' => 'en']))
            ->get(route($routeName))
            ->assertOk();
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function pageTitles(): array
    {
        return [
            'dashboard' => ['dashboard', 'dashboard.title', 'dashboard.subtitle'],
            'barang masuk' => ['barang-masuk.index', 'masuk.title', 'masuk.subtitle'],
            'barang keluar' => ['barang-keluar.index', 'keluar.title', 'keluar.subtitle'],
            'material' => ['material.index', 'material.title', 'material.subtitle'],
            'panacipta' => ['panacipta.index', 'panacipta.title', 'panacipta.subtitle'],
            'laporan mingguan' => ['laporan-mingguan.index', 'laporan.title', 'laporan.subtitle'],
            'notifikasi' => ['notifikasi.index', 'notifikasi.title', 'notifikasi.subtitle'],
            'profile' => ['profile', 'profile.title', 'profile.subtitle'],
        ];
    }

    /**
     * Judul topbar harus berasal dari view (section Blade) maupun parameter
     * layout Livewire, bukan selalu jatuh ke nama aplikasi.
     */
    #[DataProvider('pageTitles')]
    public function test_page_header_shows_page_title_and_subtitle(string $routeName, string $titleKey, string $subtitleKey): void
    {
        $response = $this->actingAs(User::factory()->create(['role' => 'admin']))->get(route($routeName));

        $response->assertOk()
            ->assertSee('<title>'.e(__($titleKey)).' — '.e(__('app.app.company')).'</title>', false)
            ->assertSee('<h1 class="truncate text-base font-bold sm:text-lg">'.e(__($titleKey)).'</h1>', false)
            ->assertSee('<p class="truncate text-xs text-[rgb(var(--text-muted))]">'.e(__($subtitleKey)).'</p>', false)
            ->assertDontSee('<title>'.e(__('app.app.name')).' — '.e(__('app.app.company')).'</title>', false);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function pageContentMarkers(): array
    {
        return [
            'dashboard' => ['dashboard', 'Total Barang Masuk'],
            'barang masuk' => ['barang-masuk.index', 'wire:click="create"'],
            'barang keluar' => ['barang-keluar.index', 'wire:click="create"'],
            'material' => ['material.index', 'table-electro'],
            'panacipta' => ['panacipta.index', 'table-electro'],
            'laporan mingguan' => ['laporan-mingguan.index', 'wire:click="resetFilter"'],
            'notifikasi' => ['notifikasi.index', 'wire:click="setFilter('],
            'profile' => ['profile', 'wire:submit="changePassword"'],
        ];
    }

    /**
     * Halaman Livewire harus benar-benar merender isi komponennya di dalam
     * layout, bukan hanya merespons 200 dengan <main> kosong.
     */
    #[DataProvider('pageContentMarkers')]
    public function test_page_content_is_rendered_inside_layout(string $routeName, string $marker): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $html = $this->actingAs($admin)->get(route($routeName))->assertOk()->getContent();

        $this->assertStringContainsString($marker, $html, "Halaman {$routeName} tidak memuat marker {$marker}");
        $this->assertMatchesRegularExpression('/<main[^>]*>\s*\S/', $html, "Halaman {$routeName} memiliki <main> kosong");
    }

    /**
     * Role user hanya boleh melihat mode read-only: tidak ada aksi tulis.
     */
    #[DataProvider('pageContentMarkers')]
    public function test_user_role_has_no_write_actions(string $routeName, string $marker): void
    {
        $html = $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get(route($routeName))
            ->assertOk()
            ->getContent();

        foreach (['wire:click="create"', 'wire:click="edit(', 'wire:click="delete(', 'wire:click="confirmDelete('] as $writeAction) {
            $this->assertStringNotContainsString($writeAction, $html, "Role user menemukan aksi tulis {$writeAction} di {$routeName}");
        }
    }

    /**
     * @return array<string, array{string}>
     */
    public static function pagesWithWriteActions(): array
    {
        return [
            'barang masuk' => ['barang-masuk.index'],
            'barang keluar' => ['barang-keluar.index'],
            'material' => ['material.index'],
            'panacipta' => ['panacipta.index'],
        ];
    }

    #[DataProvider('pagesWithWriteActions')]
    public function test_admin_sees_write_actions(string $routeName): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route($routeName))
            ->assertOk()
            ->assertSee('wire:click="create"', false);
    }

    public function test_incoming_and_outgoing_pages_have_photo_upload_and_thumbnail_cards(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('barang-masuk.index'))
            ->assertOk()
            ->assertSee(__('masuk.foto'));
        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->assertSee(__('masuk.upload_foto'));

        $this->actingAs($admin)
            ->get(route('barang-keluar.index'))
            ->assertOk()
            ->assertSee(__('keluar.foto'));
        Livewire::actingAs($admin)
            ->test(BarangKeluarIndex::class)
            ->call('create')
            ->assertSee(__('keluar.upload_foto'));
    }
}
