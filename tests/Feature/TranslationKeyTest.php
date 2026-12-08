<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

/**
 * Menihu translation key dari seluruh view & app: setiap __('group.key')
 * harus benar-benar tersedia di lang/id dan lang/en. Tanpa test ini,
 * kesalahan penempatan file (Laravel memetakan group.key ke file
 * lang/{locale}/{group}.php) hanya terlihat sebagai teks mentah di UI.
 */
class TranslationKeyTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_translation_key_used_in_views_exists(): void
    {
        $missing = [];

        foreach ($this->keysUsed() as $key => $files) {
            foreach (['id', 'en'] as $locale) {
                $value = __($key, [], $locale);

                if ($value === $key || $value === '') {
                    $missing[] = $locale.': '.$key.' ('.implode(', ', array_unique($files)).')';
                }
            }
        }

        $this->assertSame([], $missing, 'Translation key tidak ditemukan: '.PHP_EOL.implode(PHP_EOL, $missing));
    }

    public function test_lang_files_are_split_per_group(): void
    {
        foreach (['id', 'en'] as $locale) {
            foreach (['app', 'auth', 'common', 'dashboard', 'laporan', 'notifikasi', 'profile', 'status'] as $group) {
                $this->assertFileExists(app()->langPath().'/'.$locale.'/'.$group.'.php');
            }
        }
    }

    public function test_bilingual_labels_differ_between_locales(): void
    {
        $this->assertNotSame(__('common.save', [], 'id'), __('common.save', [], 'en'));
        $this->assertNotSame(__('profile.change_password', [], 'id'), __('profile.change_password', [], 'en'));
        $this->assertNotSame(__('laporan.generate', [], 'id'), __('laporan.generate', [], 'en'));
        $this->assertNotSame(__('notifikasi.mark_all_read', [], 'id'), __('notifikasi.mark_all_read', [], 'en'));
    }

    public function test_locale_middleware_switches_language_for_authenticated_user(): void
    {
        $user = User::factory()->create(['language' => 'en']);

        Notification::create([
            'type' => 'ng',
            'title' => 'Barang NG',
            'message' => 'Uji terjemahan',
            'user_id' => $user->id,
            'severity' => 'danger',
        ]);

        $this->actingAs($user)
            ->get(route('notifikasi.index'))
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee(__('notifikasi.mark_all_read', [], 'en'))
            ->assertSee(__('notifikasi.mark_read', [], 'en'));
    }

    public function test_user_language_is_used_when_session_has_no_preference(): void
    {
        $user = User::factory()->create(['language' => 'en']);

        $this->actingAs($user)
            ->withSession(['locale' => null])
            ->get(route('notifikasi.index'))
            ->assertOk()
            ->assertSee(__('notifikasi.empty', [], 'en'));
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function keysUsed(): array
    {
        $base = base_path();
        $keys = [];

        foreach (['resources/views', 'app'] as $directory) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base.'/'.$directory));

            foreach ($iterator as $file) {
                if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.php')) {
                    continue;
                }

                $content = file_get_contents($file->getPathname());

                // Hanya key statis; key dinamis (mis. role.<role>) diabaikan.
                if (preg_match_all("/__\(\s*'([a-z][a-z0-9_]*(?:\.[a-z0-9_]+)+)'/", $content, $matches)) {
                    foreach ($matches[1] as $key) {
                        $keys[$key][] = $file->getFilename();
                    }
                }
            }
        }

        return $keys;
    }
}
