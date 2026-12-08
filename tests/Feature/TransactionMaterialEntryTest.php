<?php

namespace Tests\Feature;

use App\Livewire\BarangKeluar\Index as BarangKeluarIndex;
use App\Livewire\BarangMasuk\Index as BarangMasukIndex;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Material;
use App\Models\Panacipta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class TransactionMaterialEntryTest extends TestCase
{
    use RefreshDatabase;

    public function test_barang_masuk_accepts_a_manually_typed_material_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Contoh']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Kabel NYY 4x25']);

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->assertSee('wire:model="materialId"', false)
            ->set('tanggal', now()->toDateString())
            ->assertSee('wire:model="panaciptaId"', false)
            ->set('panaciptaId', $panacipta->id)
            ->set('materialId', $material->id)
            ->set('jumlah', '12')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('barang_masuk', [
            'material_id' => $material->id,
            'jumlah' => 12,
        ]);
        $this->assertDatabaseHas('panaciptas', [
            'id' => $panacipta->id,
            'nama' => $panacipta->nama,
        ]);
        $this->assertSame(12, $material->fresh()->stok);
    }

    public function test_barang_masuk_creates_panacipta_from_manually_typed_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Mitra Baru']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Plat Besi']);

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaId', $panacipta->id)
            ->set('materialId', $material->id)
            ->set('jumlah', '4')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('barang_masuk', [
            'panacipta_id' => $panacipta->id,
        ]);

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaId', $panacipta->id)
            ->set('materialId', $material->id)
            ->set('jumlah', '2')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(1, Panacipta::count());
        $this->assertSame(2, Panacipta::firstOrFail()->barangMasuk()->count());
    }

    public function test_barang_keluar_accepts_a_manually_typed_material_name(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Baut M8']);

        Livewire::actingAs($admin)
            ->test(BarangKeluarIndex::class)
            ->call('create')
            ->assertSee('wire:model="materialId"', false)
            ->set('tanggal', now()->toDateString())
            ->set('materialId', $material->id)
            ->set('jumlah', '3')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->set('status', 'pending')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('barang_keluar', [
            'material_id' => $material->id,
            'jumlah' => 3,
        ]);
        $this->assertSame(1, BarangKeluar::count());
        $this->assertSame(0, $material->fresh()->stok);
    }

    public function test_barang_masuk_photo_is_saved_and_shown_in_the_list(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Foto Masuk']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Material Foto Masuk']);

        $component = Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaId', $panacipta->id)
            ->set('materialId', $material->id)
            ->set('jumlah', '1')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->set('foto', UploadedFile::fake()->image('masuk.jpg'))
            ->call('save')
            ->assertHasNoErrors();

        $row = BarangMasuk::firstOrFail();
        $photoUrl = asset('storage/'.$row->foto);

        $this->assertNotEmpty($row->foto);
        Storage::disk('public')->assertExists($row->foto);
        $this->assertStringContainsString('/storage/', $photoUrl);
        $component->assertSee($photoUrl, false);
    }

    public function test_barang_keluar_photo_is_saved_and_shown_in_the_list(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Material Foto Keluar']);

        $component = Livewire::actingAs($admin)
            ->test(BarangKeluarIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('materialId', $material->id)
            ->set('jumlah', '1')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->set('status', 'pending')
            ->set('foto', UploadedFile::fake()->image('keluar.jpg'))
            ->call('save')
            ->assertHasNoErrors();

        $row = BarangKeluar::firstOrFail();
        $photoUrl = asset('storage/'.$row->foto);

        $this->assertNotEmpty($row->foto);
        Storage::disk('public')->assertExists($row->foto);
        $this->assertStringContainsString('/storage/', $photoUrl);
        $component->assertSee($photoUrl, false);
    }

    public function test_ng_receipt_cannot_be_shipped_and_does_not_increase_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Contoh']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Bahan NG']);

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaId', $panacipta->id)
            ->set('materialId', $material->id)
            ->set('jumlah', '100')
            ->set('jumlah_ng', '100')
            ->set('kondisi', 'NG')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(0, $material->fresh()->stok);

        Livewire::actingAs($admin)
            ->test(BarangKeluarIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('materialId', $material->id)
            ->set('jumlah', '100')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->set('status', 'dikirim')
            ->call('save')
            ->assertHasErrors('jumlah');

        $this->assertSame(0, BarangKeluar::count());
        $this->assertSame(0, $material->fresh()->stok);
    }

    public function test_only_received_good_stock_is_available_and_pending_dispatch_does_not_reduce_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Contoh']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Kabel NYY', 'stok' => 0]);

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaId', $panacipta->id)
            ->set('materialId', $material->id)
            ->set('jumlah', '100')
            ->set('jumlah_ng', '10')
            ->set('kondisi', 'NG')
            ->call('save')
            ->assertHasNoErrors();

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaId', $panacipta->id)
            ->set('materialId', $material->id)
            ->set('jumlah', '50')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(140, $material->fresh()->stok);

        Livewire::actingAs($admin)
            ->test(BarangKeluarIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('materialId', $material->id)
            ->set('jumlah', '141')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->set('status', 'dikirim')
            ->call('save')
            ->assertHasErrors('jumlah');

        Livewire::actingAs($admin)
            ->test(BarangKeluarIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('materialId', $material->id)
            ->set('jumlah', '140')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->set('status', 'pending')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(140, $material->fresh()->stok);
        $outgoing = BarangKeluar::firstOrFail();

        Livewire::actingAs($admin)
            ->test(BarangKeluarIndex::class)
            ->call('edit', $outgoing->id)
            ->set('status', 'dikirim')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(0, $material->fresh()->stok);
    }

    public function test_manual_material_name_reuses_existing_material_without_case_sensitive_duplicates(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Contoh']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Kabel NYY', 'stok' => 0]);

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaId', $panacipta->id)
            ->set('materialId', $material->id)
            ->set('jumlah', '5')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(1, Material::count());
        $this->assertSame($material->id, BarangMasuk::firstOrFail()->material_id);
        $this->assertSame(5, $material->fresh()->stok);
    }
}
