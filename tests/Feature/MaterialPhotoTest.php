<?php

namespace Tests\Feature;

use App\Livewire\Material\Index as MaterialIndex;
use App\Models\Material;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class MaterialPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_does_not_create_placeholder_inventory_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('materials', 0);
        $this->assertDatabaseCount('barang_masuk', 0);
        $this->assertDatabaseCount('barang_keluar', 0);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_can_upload_a_photo_for_a_material(): void
    {
        Storage::fake('public');

        Livewire::actingAs(User::factory()->create(['role' => 'admin']))
            ->test(MaterialIndex::class)
            ->call('create')
            ->set('kode', 'MAT-100')
            ->set('nama', 'Material Uji')
            ->set('satuan', 'PCS')
            ->set('stok_minimum', '0')
            ->set('status', 'baik')
            ->set('foto', UploadedFile::fake()->image('barang.jpg'))
            ->call('save')
            ->assertHasNoErrors();

        $material = Material::query()->where('kode', 'MAT-100')->firstOrFail();

        $this->assertNotNull($material->foto);
        Storage::disk('public')->assertExists($material->foto);
    }

    public function test_admin_can_remove_a_material_photo(): void
    {
        Storage::fake('public');
        $photoPath = UploadedFile::fake()->image('barang.jpg')->store('materials', 'public');
        $material = Material::create([
            'kode' => 'MAT-101',
            'nama' => 'Material Uji',
            'satuan' => 'PCS',
            'stok' => 0,
            'foto' => $photoPath,
        ]);

        Livewire::actingAs(User::factory()->create(['role' => 'admin']))
            ->test(MaterialIndex::class)
            ->call('edit', $material->id)
            ->call('deleteFoto')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('materials', ['id' => $material->id, 'foto' => null]);
        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_deleting_a_material_also_deletes_its_photo(): void
    {
        Storage::fake('public');
        $photoPath = UploadedFile::fake()->image('barang.jpg')->store('materials', 'public');
        $material = Material::create([
            'kode' => 'MAT-102',
            'nama' => 'Material Uji',
            'satuan' => 'PCS',
            'stok' => 0,
            'foto' => $photoPath,
        ]);

        Livewire::actingAs(User::factory()->create(['role' => 'admin']))
            ->test(MaterialIndex::class)
            ->call('confirmDelete', $material->id)
            ->call('delete')
            ->assertHasNoErrors();

        $this->assertDatabaseMissing('materials', ['id' => $material->id]);
        Storage::disk('public')->assertMissing($photoPath);
    }
}
