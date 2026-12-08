<?php

namespace Tests\Feature;

use App\Livewire\BarangKeluar\Index as BarangKeluarIndex;
use App\Livewire\BarangMasuk\Index as BarangMasukIndex;
use App\Livewire\LaporanMingguan\Index as LaporanMingguanIndex;
use App\Models\LaporanMingguan;
use App\Models\Material;
use App\Models\Panacipta;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LaporanMingguanTest extends TestCase
{
    use RefreshDatabase;

    private function mondayOf(int $offsetWeeks = 0): Carbon
    {
        return Carbon::createFromDate((int) now()->format('o'), 1, 4)
            ->startOfWeek(Carbon::MONDAY)
            ->addWeeks(now()->format('W') - 1 - $offsetWeeks);
    }

    public function test_admin_can_generate_report_for_current_week(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Sinar Abadi Sentosa']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Kabel NYY', 'satuan' => 'ROLL', 'stok' => 0]);
        $senin = $this->mondayOf();

        $this->buatMasuk($admin, $panacipta->id, $material->id, $senin->copy()->addDays(0), 400, 5);
        $this->buatMasuk($admin, $panacipta->id, $material->id, $senin->copy()->addDays(3), 100, 0);
        $this->buatKeluar($admin, $material->id, $senin->copy()->addDays(2), 250, 3);

        Livewire::actingAs($admin)
            ->test(LaporanMingguanIndex::class)
            ->call('create')
            ->assertSet('showForm', true)
            ->set('formTanggal', now()->toDateString())
            ->set('formRingkasan', 'Rekap minggu berjalan.')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showForm', false);

        $laporan = LaporanMingguan::firstOrFail();

        $this->assertSame((int) now()->format('o'), (int) $laporan->tahun);
        $this->assertSame((int) now()->format('W'), $laporan->minggu_ke);
        $this->assertSame($senin->toDateString(), $laporan->periode_mulai);
        $this->assertSame($senin->copy()->endOfWeek(Carbon::SUNDAY)->toDateString(), $laporan->periode_selesai);
        $this->assertSame(500, $laporan->total_masuk);
        $this->assertSame(250, $laporan->total_keluar);
        $this->assertSame(8, $laporan->total_ng);
        $this->assertSame('draft', $laporan->status);
        $this->assertSame($admin->id, $laporan->created_by);
        $this->assertSame('Rekap minggu berjalan.', $laporan->ringkasan);
    }

    public function test_duplicate_week_is_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $senin = $this->mondayOf();

        LaporanMingguan::create([
            'tahun' => (int) now()->format('o'),
            'minggu_ke' => (int) now()->format('W'),
            'periode_mulai' => $senin->toDateString(),
            'periode_selesai' => $senin->copy()->endOfWeek(Carbon::SUNDAY)->toDateString(),
            'total_masuk' => 0,
            'total_keluar' => 0,
            'total_ng' => 0,
            'status' => 'published',
        ]);

        Livewire::actingAs($admin)
            ->test(LaporanMingguanIndex::class)
            ->call('create')
            ->set('formTanggal', now()->toDateString())
            ->call('save')
            ->assertHasErrors('formTanggal');

        $this->assertSame(1, LaporanMingguan::count());
    }

    public function test_report_totals_ignore_other_weeks(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Sinar Abadi Sentosa']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Kabel NYY', 'satuan' => 'ROLL', 'stok' => 0]);

        $this->buatMasuk($admin, $panacipta->id, $material->id, $this->mondayOf(2)->addDay(), 900, 0);

        Livewire::actingAs($admin)
            ->test(LaporanMingguanIndex::class)
            ->call('create')
            ->set('formTanggal', now()->toDateString())
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(0, LaporanMingguan::firstOrFail()->total_masuk);
    }

    public function test_admin_can_edit_publish_and_delete_report(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $senin = $this->mondayOf();

        $laporan = LaporanMingguan::create([
            'tahun' => (int) now()->format('o'),
            'minggu_ke' => (int) now()->format('W'),
            'periode_mulai' => $senin->toDateString(),
            'periode_selesai' => $senin->copy()->endOfWeek(Carbon::SUNDAY)->toDateString(),
            'ringkasan' => 'Draft awal',
            'status' => 'draft',
            'created_by' => $admin->id,
        ]);

        Livewire::actingAs($admin)
            ->test(LaporanMingguanIndex::class)
            ->call('edit', $laporan->id)
            ->assertSet('editId', $laporan->id)
            ->set('formRingkasan', 'Draft direvisi')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('Draft direvisi', $laporan->fresh()->ringkasan);

        Livewire::actingAs($admin)
            ->test(LaporanMingguanIndex::class)
            ->call('togglePublish', $laporan->id);

        $this->assertSame('published', $laporan->fresh()->status);

        Livewire::actingAs($admin)
            ->test(LaporanMingguanIndex::class)
            ->call('confirmDelete', $laporan->id)
            ->assertSet('showDelete', true)
            ->call('delete');

        $this->assertDatabaseMissing('laporan_mingguan', ['id' => $laporan->id]);
    }

    public function test_report_detail_is_readable_by_regular_user(): void
    {
        $operator = User::factory()->create(['role' => 'user']);
        $senin = $this->mondayOf();

        $laporan = LaporanMingguan::create([
            'tahun' => (int) now()->format('o'),
            'minggu_ke' => (int) now()->format('W'),
            'periode_mulai' => $senin->toDateString(),
            'periode_selesai' => $senin->copy()->endOfWeek(Carbon::SUNDAY)->toDateString(),
            'status' => 'published',
        ]);

        Livewire::actingAs($operator)
            ->test(LaporanMingguanIndex::class)
            ->call('detail', $laporan->id)
            ->assertSet('showDetail', true);

        $this->assertSame($senin->toDateString(), $laporan->fresh()->periode_mulai);
    }

    public function test_weekly_report_detail_shows_incoming_outgoing_and_current_stock_recaps(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Sinar Abadi Sentosa']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Kabel NYY', 'satuan' => 'ROLL', 'stok' => 0]);
        $senin = $this->mondayOf();

        $this->buatMasuk($admin, $panacipta->id, $material->id, $senin, 400, 0);
        $this->buatMasuk($admin, $panacipta->id, $material->id, $senin->copy()->addDay(), 100, 0);
        $this->buatKeluar($admin, $material->id, $senin->copy()->addDays(2), 250, 0);

        $laporan = LaporanMingguan::create([
            'tahun' => (int) $senin->format('o'),
            'minggu_ke' => (int) $senin->format('W'),
            'periode_mulai' => $senin->toDateString(),
            'periode_selesai' => $senin->copy()->endOfWeek(Carbon::SUNDAY)->toDateString(),
            'status' => 'published',
        ]);

        Livewire::actingAs($admin)
            ->test(LaporanMingguanIndex::class)
            ->call('detail', $laporan->id)
            ->assertSee(__('laporan.rekap_masuk'))
            ->assertSee(__('laporan.rekap_keluar'))
            ->assertSee(__('laporan.rekap_stok'))
            ->assertSee('500')
            ->assertSee('250')
            ->assertSee($material->nama);
    }

    public function test_report_page_renders_for_both_roles(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->get(route('laporan-mingguan.index'))
            ->assertOk();

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get(route('laporan-mingguan.index'))
            ->assertOk();
    }

    public function test_selected_date_generates_report_for_its_week_and_iso_year(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Livewire::actingAs($admin)
            ->test(LaporanMingguanIndex::class)
            ->call('create')
            ->set('formTanggal', '2027-01-01')
            ->call('save')
            ->assertHasNoErrors();

        $laporan = LaporanMingguan::firstOrFail();

        $this->assertSame(2026, (int) $laporan->tahun);
        $this->assertSame(53, $laporan->minggu_ke);
        $this->assertSame('2026-12-28', $laporan->periode_mulai);
        $this->assertSame('2027-01-03', $laporan->periode_selesai);
    }

    public function test_authenticated_user_can_download_weekly_report_as_pdf(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Sinar Abadi Sentosa']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Kabel NYY', 'satuan' => 'ROLL', 'stok' => 0]);
        $senin = $this->mondayOf();

        $this->buatMasuk($admin, $panacipta->id, $material->id, $senin, 8, 1);
        $this->buatKeluar($admin, $material->id, $senin->copy()->addDay(), 3, 0);

        $laporan = LaporanMingguan::create([
            'tahun' => (int) $senin->format('o'),
            'minggu_ke' => (int) $senin->format('W'),
            'periode_mulai' => $senin->toDateString(),
            'periode_selesai' => $senin->copy()->endOfWeek(Carbon::SUNDAY)->toDateString(),
            'status' => 'published',
        ]);

        $response = $this->actingAs($admin)->get(route('laporan-mingguan.pdf', $laporan));

        $response->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString(
            'laporan-mingguan-'.$senin->format('Ymd').'-sampai-'.$senin->copy()->endOfWeek(Carbon::SUNDAY)->format('Ymd').'.pdf',
            $response->headers->get('content-disposition'),
        );

        ob_start();
        $response->baseResponse->sendContent();
        $pdfContent = ob_get_clean();

        $this->assertStringStartsWith('%PDF-', $pdfContent);
    }

    private function buatMasuk(User $admin, int $panaciptaId, int $materialId, Carbon $tanggal, int $jumlah, int $jumlahNg): void
    {
        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', $tanggal->toDateString())
            ->set('panaciptaNama', Panacipta::findOrFail($panaciptaId)->nama)
            ->set('materialNama', Material::findOrFail($materialId)->nama)
            ->set('jumlah', (string) $jumlah)
            ->set('jumlah_ng', (string) $jumlahNg)
            ->set('kondisi', $jumlahNg > 0 ? 'NG' : 'OK')
            ->call('save')
            ->assertHasNoErrors();
    }

    private function buatKeluar(User $admin, int $materialId, Carbon $tanggal, int $jumlah, int $jumlahNg): void
    {
        Livewire::actingAs($admin)
            ->test(BarangKeluarIndex::class)
            ->call('create')
            ->set('tanggal', $tanggal->toDateString())
            ->set('materialNama', Material::findOrFail($materialId)->nama)
            ->set('jumlah', (string) $jumlah)
            ->set('jumlah_ng', (string) $jumlahNg)
            ->set('kondisi', $jumlahNg > 0 ? 'NG' : 'OK')
            ->set('status', 'selesai')
            ->call('save')
            ->assertHasNoErrors();
    }
}
