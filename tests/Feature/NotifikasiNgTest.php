<?php

namespace Tests\Feature;

use App\Livewire\BarangMasuk\Index as BarangMasukIndex;
use App\Livewire\Notifikasi\Index as NotifikasiIndex;
use App\Models\Material;
use App\Models\Notification;
use App\Models\Panacipta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class NotifikasiNgTest extends TestCase
{
    use RefreshDatabase;

    private function masterData(): array
    {
        return [
            Panacipta::create(['kode' => 'P-001', 'nama' => 'PT Sinar Abadi Sentosa'])->id,
            Material::create(['kode' => 'M-001', 'nama' => 'Kabel NYY 4x25', 'satuan' => 'ROLL', 'stok' => 0])->id,
        ];
    }

    public function test_ng_transaction_notifies_every_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $operator = User::factory()->create(['role' => 'user']);
        [$panaciptaId, $materialId] = $this->masterData();

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaNama', Panacipta::findOrFail($panaciptaId)->nama)
            ->set('materialNama', Material::findOrFail($materialId)->nama)
            ->set('jumlah', '500')
            ->set('jumlah_ng', '7')
            ->set('kondisi', 'OK')
            ->set('status', 'pending')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('notifications', 2);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $operator->id,
            'type' => 'ng',
            'severity' => 'danger',
            'is_read' => false,
        ]);

        $notif = Notification::where('user_id', $operator->id)->firstOrFail();
        $this->assertStringContainsString('M-001', $notif->message);
        $this->assertStringContainsString('7 pcs NG', $notif->message);
        $this->assertSame(route('barang-masuk.index'), $notif->url);
        $this->assertSame(1, $operator->fresh()->unreadNotificationsCount());
    }

    public function test_condition_is_forced_to_ng_when_jumlah_ng_present(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$panaciptaId, $materialId] = $this->masterData();

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaNama', Panacipta::findOrFail($panaciptaId)->nama)
            ->set('materialNama', Material::findOrFail($materialId)->nama)
            ->set('jumlah', '200')
            ->set('jumlah_ng', '3')
            ->set('kondisi', 'OK')
            ->set('status', 'pending')
            ->call('save');

        $this->assertDatabaseHas('barang_masuk', ['kondisi' => 'NG']);
    }

    public function test_healthy_transaction_creates_no_notification(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create(['role' => 'user']);
        [$panaciptaId, $materialId] = $this->masterData();

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaNama', Panacipta::findOrFail($panaciptaId)->nama)
            ->set('materialNama', Material::findOrFail($materialId)->nama)
            ->set('jumlah', '200')
            ->set('jumlah_ng', '0')
            ->set('kondisi', 'OK')
            ->set('status', 'pending')
            ->call('save');

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_jumlah_ng_cannot_exceed_total(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        [$panaciptaId, $materialId] = $this->masterData();

        Livewire::actingAs($admin)
            ->test(BarangMasukIndex::class)
            ->call('create')
            ->set('tanggal', now()->toDateString())
            ->set('panaciptaNama', Panacipta::findOrFail($panaciptaId)->nama)
            ->set('materialNama', Material::findOrFail($materialId)->nama)
            ->set('jumlah', '10')
            ->set('jumlah_ng', '20')
            ->set('kondisi', 'NG')
            ->set('status', 'pending')
            ->call('save')
            ->assertHasErrors('jumlah_ng');

        $this->assertDatabaseCount('barang_masuk', 0);
    }

    public function test_user_sees_only_own_notifications(): void
    {
        $operator = User::factory()->create(['role' => 'user']);
        $lain = User::factory()->create(['role' => 'user']);

        Notification::create([
            'type' => 'ng',
            'title' => 'Milik Operator',
            'message' => 'Barang NG terdeteksi',
            'user_id' => $operator->id,
            'severity' => 'danger',
        ]);

        Notification::create([
            'type' => 'system',
            'title' => 'Milik Orang Lain',
            'message' => 'Tidak boleh terlihat',
            'user_id' => $lain->id,
            'severity' => 'info',
        ]);

        Livewire::actingAs($operator)
            ->test(NotifikasiIndex::class)
            ->assertSee('Milik Operator')
            ->assertDontSee('Tidak boleh terlihat');
    }

    public function test_mark_read_and_delete_own_notification(): void
    {
        $operator = User::factory()->create(['role' => 'user']);
        $notif = Notification::create([
            'type' => 'ng',
            'title' => 'Barang NG',
            'message' => 'Detail',
            'user_id' => $operator->id,
            'severity' => 'danger',
        ]);

        Livewire::actingAs($operator)
            ->test(NotifikasiIndex::class)
            ->call('markRead', $notif->id)
            ->assertHasNoErrors();

        $this->assertTrue((bool) $notif->fresh()->is_read);
        $this->assertNotNull($notif->fresh()->read_at);
        $this->assertSame(0, $operator->fresh()->unreadNotificationsCount());

        Livewire::actingAs($operator)
            ->test(NotifikasiIndex::class)
            ->call('delete', $notif->id);

        $this->assertDatabaseMissing('notifications', ['id' => $notif->id]);
    }

    public function test_cannot_touch_someone_elses_notification(): void
    {
        $operator = User::factory()->create(['role' => 'user']);
        $lain = User::factory()->create(['role' => 'user']);

        $notif = Notification::create([
            'type' => 'ng',
            'title' => 'Milik Orang Lain',
            'message' => 'Rahasia',
            'user_id' => $lain->id,
            'severity' => 'danger',
        ]);

        Livewire::actingAs($operator)
            ->test(NotifikasiIndex::class)
            ->call('markRead', $notif->id)
            ->call('delete', $notif->id);

        $this->assertDatabaseHas('notifications', ['id' => $notif->id, 'is_read' => false]);
    }

    public function test_notifikasi_page_renders_for_authenticated_user(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('notifikasi.index'))
            ->assertOk();
    }
}
