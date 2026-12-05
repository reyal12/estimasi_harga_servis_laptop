<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_profile_and_update_name_and_email(): void
    {
        $user = User::factory()->create(['name' => 'Dian Fitriani']);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Dian Fitriani')
            ->assertSee('Pengaturan akun')
            ->assertSee('Edit profil')
            ->assertSee('id="profileInformationForm"', false)
            ->assertSee('readonly', false)
            ->assertSee('id="saveProfileButton" type="submit" class="btn btn-primary px-4 d-none"', false);

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Dian Fitriani Baru',
                'email' => 'dian.updated@example.com',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Dian Fitriani Baru',
            'email' => 'dian.updated@example.com',
        ]);
    }

    public function test_admin_profile_uses_admin_view_structure(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Administrator']);

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Administrator')
            ->assertSee('Pengaturan akun');
    }

    public function test_user_can_change_password_only_with_current_password(): void
    {
        $user = User::factory()->create(['password' => 'old-password-123']);

        $this->actingAs($user)
            ->put(route('profile.password'), [
                'current_password' => 'wrong-password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertSessionHasErrors('current_password');

        $this->put(route('profile.password'), [
            'current_password' => 'old-password-123',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }
}
