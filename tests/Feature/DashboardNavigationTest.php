<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_the_student_path_with_pending_steps(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSeeInOrder(['Tu camino', 'Cuestionario', 'Perfil de intereses', 'Guardar opciones', 'Mi Ruta'])
            ->assertSee('Define tu objetivo')
            ->assertSee('0 carreras · 0 instituciones');
    }

    public function test_mi_ruta_step_is_done_once_the_goal_is_defined(): void
    {
        $user = User::factory()->create();
        $user->academicRoute()->create(['goal_text' => 'Estudiar ingeniería']);

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Objetivo definido')
            ->assertDontSee('Define tu objetivo');
    }

    public function test_navigation_exposes_tools_and_hides_admin_link_from_students(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Herramientas')
            ->assertSee(route('cost-simulator.show'))
            ->assertSee(route('calendar.index'))
            ->assertDontSee(route('admin.dashboard'));
    }

    public function test_navigation_shows_admin_link_to_admins(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'));
    }
}
