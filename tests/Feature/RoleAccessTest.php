<?php

namespace Tests\Feature;

use App\Livewire\BarangKeluar\Index as BarangKeluarIndex;
use App\Livewire\BarangMasuk\Index as BarangMasukIndex;
use App\Livewire\LaporanMingguan\Index as LaporanMingguanIndex;
use App\Livewire\Material\Index as MaterialIndex;
use App\Livewire\Panacipta\Index as PanaciptaIndex;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Material;
use App\Models\Panacipta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function operator(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    public function test_admin_can_create_material(): void
    {
        Livewire::actingAs($this->admin())
            ->test(MaterialIndex::class)
            ->call('create')
            ->assertSet('showForm', true)
            ->set('kode', 'M-900')
            ->set('nama', 'Kabel Control 10x1.5')
            ->set('satuan', 'ROLL')
            ->set('stok_minimum', '50')
            ->set('status', 'baik')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('materials', ['kode' => 'M-900', 'stok' => 0]);
    }

    public function test_admin_can_manually_change_material_code_and_name(): void
    {
        $material = Material::create([
            'kode' => 'M-903',
            'nama' => 'Nama Lama',
            'satuan' => 'PCS',
            'stok' => 0,
        ]);

        Livewire::actingAs($this->admin())
            ->test(MaterialIndex::class)
            ->call('edit', $material->id)
            ->assertSet('kode', 'M-903')
            ->assertSet('nama', 'Nama Lama')
            ->set('kode', 'MAT-MANUAL-903')
            ->set('nama', 'Nama Material Baru')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('materials', [
            'id' => $material->id,
            'kode' => 'MAT-MANUAL-903',
            'nama' => 'Nama Material Baru',
        ]);
    }

    public function test_user_cannot_manually_change_material_code_or_name(): void
    {
        $material = Material::create([
            'kode' => 'M-904',
            'nama' => 'Material Terlindungi',
            'satuan' => 'PCS',
            'stok' => 0,
        ]);

        Livewire::actingAs($this->operator())
            ->test(MaterialIndex::class)
            ->call('edit', $material->id)
            ->assertSet('showForm', false)
            ->set('kode', 'M-CHANGED')
            ->set('nama', 'Nama Tidak Diizinkan')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('materials', [
            'id' => $material->id,
            'kode' => 'M-904',
            'nama' => 'Material Terlindungi',
        ]);
    }

    public function test_user_cannot_open_material_form_or_save(): void
    {
        $component = Livewire::actingAs($this->operator())
            ->test(MaterialIndex::class)
            ->call('create')
            ->assertSet('showForm', false)
            ->set('kode', 'M-901')
            ->set('nama', 'Material Ilegal')
            ->set('satuan', 'PCS')
            ->set('stok_minimum', '10')
            ->set('status', 'baik')
            ->call('save')
            ->assertHasNoErrors();

        unset($component);

        $this->assertDatabaseMissing('materials', ['kode' => 'M-901']);
    }

    public function test_user_cannot_delete_material(): void
    {
        $material = Material::create([
            'kode' => 'M-902',
            'nama' => 'Material Terlindungi',
            'satuan' => 'PCS',
            'stok' => 5,
            'stok_minimum' => 1,
        ]);

        Livewire::actingAs($this->operator())
            ->test(MaterialIndex::class)
            ->call('confirmDelete', $material->id)
            ->assertSet('showDelete', false)
            ->call('delete');

        $this->assertDatabaseHas('materials', ['id' => $material->id]);
    }

    public function test_user_cannot_create_panacipta(): void
    {
        Livewire::actingAs($this->operator())
            ->test(PanaciptaIndex::class)
            ->call('create')
            ->assertSet('showForm', false)
            ->set('kode', 'P-999')
            ->set('nama', 'Panacipta Ilegal')
            ->call('save');

        $this->assertDatabaseMissing('panaciptas', ['kode' => 'P-999']);
    }

    public function test_user_cannot_create_barang_masuk(): void
    {
        $panacipta = Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Contoh']);
        $material = Material::create(['kode' => 'M-001', 'nama' => 'Kabel', 'satuan' => 'ROLL', 'stok' => 0]);

        Livewire::actingAs($this->operator())
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->assertSet('showForm', false)
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaNama', $panacipta->nama)
            ->set('materialNama', $material->nama)
            ->set('jumlah', '100')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->set('status', 'pending')
            ->call('save');

        $this->assertSame(0, BarangMasuk::count());
    }

    public function test_only_admin_can_access_transaction_photo_uploads(): void
    {
        foreach ([BarangMasukIndex::class, BarangKeluarIndex::class] as $componentClass) {
            Livewire::actingAs($this->admin())
                ->test($componentClass)
                ->call('create')
                ->assertSet('showForm', true)
                ->assertSee('wire:model="foto"', false);

            Livewire::actingAs($this->operator())
                ->test($componentClass)
                ->call('create')
                ->assertSet('showForm', false)
                ->assertDontSee('wire:model="foto"', false);
        }
    }

    public function test_user_cannot_delete_barang_keluar(): void
    {
        $material = Material::create(['kode' => 'M-003', 'nama' => 'MCB', 'satuan' => 'PCS', 'stok' => 10]);

        $keluar = BarangKeluar::create([
            'nomor' => 'BK-2026-0001',
            'tanggal' => now()->toDateString(),
            'material_id' => $material->id,
            'jumlah' => 5,
            'kondisi' => 'OK',
            'status' => 'pending',
        ]);

        Livewire::actingAs($this->operator())
            ->test(BarangKeluarIndex::class)
            ->call('confirmDelete', $keluar->id)
            ->assertSet('showDelete', false)
            ->call('delete');

        $this->assertDatabaseHas('barang_keluar', ['id' => $keluar->id]);
    }

    public function test_user_cannot_generate_weekly_report(): void
    {
        Livewire::actingAs($this->operator())
            ->test(LaporanMingguanIndex::class)
            ->call('create')
            ->assertSet('showForm', false)
            ->set('formTanggal', now()->toDateString())
            ->call('save');

        $this->assertDatabaseCount('laporan_mingguan', 0);
    }

    public function test_read_only_user_still_sees_data(): void
    {
        Material::create(['kode' => 'M-004', 'nama' => 'Kontaktor', 'satuan' => 'PCS', 'stok' => 12]);

        Livewire::actingAs($this->operator())
            ->test(MaterialIndex::class)
            ->assertOk()
            ->assertSee('M-004');
    }
}
