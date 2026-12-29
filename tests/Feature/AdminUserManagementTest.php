<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    private function superAdmin(): User
    {
        $user = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($user);
        return $user;
    }

    public function test_guest_cannot_access_user_management(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('admin.login'));
    }

    public function test_regular_admin_cannot_access_user_management(): void
    {
        User::factory()->create(['role' => 'admin']);
        $this->actingAs(User::where('role', 'admin')->first());

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.users.create'))->assertForbidden();
    }

    public function test_super_admin_can_create_edit_and_delete_admin(): void
    {
        $this->superAdmin();

        $this->get(route('admin.users.index'))->assertOk()->assertSee('Super Admin');
        $this->get(route('admin.users.create'))->assertOk();

        $this->post(route('admin.users.store'), [
            'name' => 'Staff Baru',
            'email' => 'staff@example.com',
            'password' => 'password-rahasia',
            'password_confirmation' => 'password-rahasia',
            'role' => 'admin',
        ])->assertRedirect(route('admin.users.index'));

        $staff = User::where('email', 'staff@example.com')->firstOrFail();
        $this->assertSame('admin', $staff->role);
        $this->assertTrue(Hash::check('password-rahasia', $staff->password));

        $this->get(route('admin.users.edit', $staff))->assertOk()->assertSee('Staff Baru');

        $this->put(route('admin.users.update', $staff), [
            'name' => 'Staff Diubah',
            'email' => 'staff@example.com',
            'password' => '',
            'role' => 'admin',
        ])->assertRedirect(route('admin.users.index'));

        $this->assertSame('Staff Diubah', $staff->fresh()->name);
        $this->assertTrue(Hash::check('password-rahasia', $staff->fresh()->password));

        $this->delete(route('admin.users.destroy', $staff))->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $staff->id]);
    }

    public function test_super_admin_cannot_delete_self_or_last_super_admin(): void
    {
        $owner = $this->superAdmin();

        $this->delete(route('admin.users.destroy', $owner))->assertSessionHasErrors('delete');
        $this->assertDatabaseHas('users', ['id' => $owner->id]);

        $this->put(route('admin.users.update', $owner), [
            'name' => $owner->name,
            'email' => $owner->email,
            'role' => 'admin',
        ])->assertSessionHasErrors('role');
        $this->assertSame('super_admin', $owner->fresh()->role);
    }
}
