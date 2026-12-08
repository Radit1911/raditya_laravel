<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\Panacipta;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class DemoDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_populates_sample_data_without_overwriting_existing_data_and_is_repeatable(): void
    {
        User::factory()->create(['role' => 'user']);
        Panacipta::create(['kode' => 'REAL-PAN-001', 'nama' => 'Existing supplier']);
        Material::create([
            'kode' => 'REAL-MAT-001',
            'nama' => 'Existing material',
            'stok' => 17,
        ]);

        Artisan::call('db:seed', ['--class' => DemoDataSeeder::class]);
        Artisan::call('db:seed', ['--class' => DemoDataSeeder::class]);

        $this->assertSame(4, Panacipta::count());
        $this->assertSame(5, Material::count());
        $this->assertDatabaseHas('materials', [
            'kode' => 'REAL-MAT-001',
            'stok' => 17,
        ]);
        $this->assertDatabaseCount('barang_masuk', 5);
        $this->assertDatabaseCount('barang_keluar', 4);
        $this->assertDatabaseCount('notifications', 2);
        $this->assertDatabaseCount('laporan_mingguan', 3);
        $this->assertDatabaseHas('materials', ['kode' => 'DEMO-MAT-001', 'stok' => 140]);
        $this->assertDatabaseHas('materials', ['kode' => 'DEMO-MAT-002', 'stok' => 28]);
        $this->assertDatabaseHas('materials', ['kode' => 'DEMO-MAT-003', 'stok' => 35]);
        $this->assertDatabaseHas('materials', ['kode' => 'DEMO-MAT-004', 'stok' => 0]);
    }
}
