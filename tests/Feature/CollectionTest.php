<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\User;
use Database\Seeders\CollectionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CollectionTest extends TestCase
{
    use RefreshDatabase;

    private function loginAsAdmin(string $password = 'secret-password'): User
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make($password),
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => $password,
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        return $admin;
    }

    private function collectionPayload(array $overrides = []): array
    {
        return array_merge([
            'title_id' => 'Keris Nusantara',
            'title_en' => 'Nusantara Keris',
            'category' => 'artifact',
            'description_id' => 'Senjata tradisional Indonesia yang sarat makna budaya.',
            'description_en' => 'Traditional Indonesian weapon rich in cultural meaning.',
            'is_featured' => '0',
            'is_active' => '1',
            'sort_order' => 10,
        ], $overrides);
    }

    public function test_homepage_shows_three_featured_collections_linking_to_collection_page(): void
    {
        $this->seed(CollectionSeeder::class);

        $featured = Collection::featured()->ordered()->get();
        $this->assertCount(3, $featured);

        $this->get('/')
            ->assertOk()
            ->assertSee('Jejak sejarah maritim Indonesia')
            ->assertSee('Artefak Dinasti Maritim')
            ->assertSee('Peralatan Navigasi Kuno')
            ->assertSee('Koleksi Mata Uang Kuno')
            ->assertSee('href="'.route('koleksi.index').'"', false)
            ->assertSee('href="'.route('koleksi.show', $featured->first()).'"', false)
            ->assertSee('mt-auto pt-5 border-t border-slate-100', false)
            ->assertSee('md:grid-cols-3', false);
    }

    public function test_collection_detail_page_is_localized_and_hides_inactive_items(): void
    {
        $this->seed(CollectionSeeder::class);
        $collection = Collection::firstOrFail();

        $this->get(route('koleksi.show', $collection))
            ->assertOk()
            ->assertSee($collection->title_id)
            ->assertSee($collection->description_id);

        $this->get('/locale/en')->assertRedirect();
        $this->get(route('koleksi.show', $collection))
            ->assertOk()
            ->assertSee($collection->title_en)
            ->assertSee($collection->description_en);

        $collection->update(['is_active' => false]);
        $this->get(route('koleksi.show', $collection))->assertNotFound();
    }

    public function test_collection_page_is_localized_filterable_and_hides_inactive_items(): void
    {
        $this->seed(CollectionSeeder::class);

        Collection::create([
            'title_id' => 'Peta Laut Kuno',
            'title_en' => 'Ancient Sea Chart',
            'category' => 'navigation',
            'description_id' => 'Peta navigasi pelaut masa lalu.',
            'description_en' => 'Navigation chart used by past seafarers.',
            'image_path' => 'https://example.com/chart.jpg',
            'is_featured' => false,
            'is_active' => false,
            'sort_order' => 4,
        ]);

        $this->get(route('koleksi.index'))
            ->assertOk()
            ->assertSee('lang="id"', false)
            ->assertSee('Artefak Dinasti Maritim')
            ->assertDontSee('Peta Laut Kuno');

        $this->get(route('koleksi.index', ['kategori' => 'numismatics']))
            ->assertOk()
            ->assertSee('Koleksi Mata Uang Kuno')
            ->assertDontSee('Artefak Dinasti Maritim');

        $this->get(route('koleksi.index', ['q' => 'Navigasi']))
            ->assertOk()
            ->assertSee('Peralatan Navigasi Kuno')
            ->assertDontSee('Koleksi Mata Uang Kuno');

        $this->get(route('koleksi.index', ['q' => 'tidak-ada-kata-ini']))
            ->assertOk()
            ->assertSee(__('messages.koleksi.empty_search'));

        $this->get('/locale/en')->assertRedirect();
        $this->get(route('koleksi.index'))
            ->assertOk()
            ->assertSee('lang="en"', false)
            ->assertSee('Maritime Dynasty Artifacts')
            ->assertDontSee('Koleksi Mata Uang Kuno');

        $this->get(route('koleksi.index', ['q' => 'Ancient Coin']))
            ->assertOk()
            ->assertSee('Ancient Coin Collection')
            ->assertDontSee('Maritime Dynasty Artifacts');
    }

    public function test_guests_cannot_access_admin_collection_management(): void
    {
        $collection = Collection::create(array_merge($this->collectionPayload(), ['image_path' => 'koleksi/old.jpg']));

        $this->get(route('admin.login'))->assertOk()->assertSee('Masuk Admin');
        $this->get(route('admin.koleksi.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.koleksi.create'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.koleksi.edit', $collection))->assertRedirect(route('admin.login'));
        $this->post(route('admin.koleksi.store'), $this->collectionPayload())->assertRedirect(route('admin.login'));
        $this->delete(route('admin.koleksi.destroy', $collection))->assertRedirect(route('admin.login'));

        $this->assertDatabaseCount('collections', 1);
    }

    public function test_admin_login_rejects_bad_credentials_and_logout_invalidates_session(): void
    {
        $admin = $this->loginAsAdmin('secret-password');

        $collection = Collection::create(array_merge($this->collectionPayload(), ['image_path' => 'koleksi/awal.jpg']));

        $this->get(route('admin.koleksi.index'))->assertOk()->assertSee('Kelola Koleksi')->assertSee('Keris Nusantara');
        $this->get(route('admin.koleksi.create'))->assertOk()->assertSee('Tambah Koleksi');
        $this->get(route('admin.koleksi.edit', $collection))->assertOk()->assertSee('Ubah Koleksi');
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors(['email' => __('messages.admin.login.failed')]);
        $this->assertGuest();
    }

    public function test_admin_login_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login.store'), [
                'email' => 'admin@example.com',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('email');
        }

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_admin_can_upload_collection_and_featured_item_appears_on_homepage(): void
    {
        Storage::fake('public');
        $this->loginAsAdmin();

        $this->post(route('admin.koleksi.store'), $this->collectionPayload([
            'image' => UploadedFile::fake()->image('keris.jpg'),
            'is_featured' => '1',
        ]))->assertRedirect(route('admin.koleksi.index'))->assertSessionHas('success');

        $collection = Collection::firstOrFail();
        $this->assertSame('Nusantara Keris', $collection->title_en);
        $this->assertSame('artifact', $collection->category);
        $this->assertTrue($collection->is_featured);
        Storage::disk('public')->assertExists($collection->image_path);

        $this->get('/')->assertOk()->assertSee('Keris Nusantara');
        $this->get(route('koleksi.index'))->assertOk();
    }

    public function test_admin_update_replaces_image_and_delete_removes_file(): void
    {
        Storage::fake('public');
        $this->loginAsAdmin();

        $this->post(route('admin.koleksi.store'), $this->collectionPayload([
            'image' => UploadedFile::fake()->image('pertama.jpg'),
        ]))->assertRedirect();

        $collection = Collection::firstOrFail();
        $oldPath = $collection->image_path;
        Storage::disk('public')->assertExists($oldPath);

        $this->put(route('admin.koleksi.update', $collection), $this->collectionPayload([
            'title_id' => 'Keris Nusantara Baru',
            'image' => UploadedFile::fake()->image('kedua.png'),
        ]))->assertRedirect(route('admin.koleksi.index'))->assertSessionHas('success');

        $collection->refresh();
        $this->assertSame('Keris Nusantara Baru', $collection->title_id);
        $this->assertNotSame($oldPath, $collection->image_path);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($collection->image_path);

        $newPath = $collection->image_path;
        $this->delete(route('admin.koleksi.destroy', $collection))
            ->assertRedirect(route('admin.koleksi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('collections', 0);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_admin_validation_is_localized_and_enforces_featured_limit(): void
    {
        Storage::fake('public');
        $this->loginAsAdmin();

        $this->post(route('admin.koleksi.store'), [])
            ->assertSessionHasErrors(['title_id' => 'judul (Indonesia) wajib diisi.']);

        $this->get('/locale/en')->assertRedirect();
        $this->post(route('admin.koleksi.store'), [])
            ->assertSessionHasErrors(['title_id' => 'The title (Indonesian) field is required.']);

        $this->post(route('admin.koleksi.store'), $this->collectionPayload([
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('image');

        for ($i = 1; $i <= 3; $i++) {
            Collection::create(array_merge($this->collectionPayload([
                'title_id' => 'Unggulan '.$i,
                'title_en' => 'Featured '.$i,
                'is_featured' => '1',
            ]), ['image_path' => 'koleksi/'.$i.'.jpg']));
        }

        $this->post(route('admin.koleksi.store'), $this->collectionPayload([
            'image' => UploadedFile::fake()->image('keempat.jpg'),
            'is_featured' => '1',
        ]))->assertSessionHasErrors(['is_featured' => __('messages.admin.koleksi.featured_limit', [], 'en')]);

        $this->assertDatabaseCount('collections', 3);
    }
}
