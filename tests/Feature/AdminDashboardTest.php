<?php

namespace Tests\Feature;

use App\Models\Collection;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard_or_settings(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.pengaturan.index'))->assertRedirect(route('admin.login'));
    }

    public function test_admin_dashboard_shows_stats_and_sidebar(): void
    {
        $user = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($user);

        Collection::create([
            'title_id' => 'Keris', 'title_en' => 'Keris',
            'category' => 'artifact',
            'description_id' => 'Deskripsi', 'description_en' => 'Description',
            'image_path' => 'koleksi/test.jpg',
            'is_featured' => false, 'is_active' => true, 'sort_order' => 0,
        ]);

        Reservation::create([
            'code' => 'MHG-KUN-TEST-1',
            'name' => 'Budi', 'email' => 'budi@example.com', 'phone' => '081234567890',
            'visit_date' => now()->toDateString(), 'visit_time' => '10:00',
            'group_size' => 5, 'status' => 'pending', 'confirmed_at' => now(),
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Budi')
            ->assertSee('adminSidebar')
            ->assertSee('sidebarCollapseBtn')
            ->assertSee('sidebarMobileOpen');

        $this->get(route('admin.pengaturan.index'))
            ->assertOk()
            ->assertSee('Telegram Bot');
    }
}
