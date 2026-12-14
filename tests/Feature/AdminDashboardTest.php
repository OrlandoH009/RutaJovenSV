<?php

namespace Tests\Feature;

use App\Models\AcademicArea;
use App\Models\Career;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_lists_careers_missing_content_with_edit_links(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $area = AcademicArea::forceCreate(['name' => 'Tecnología', 'slug' => 'tecnologia']);
        $career = Career::forceCreate(['academic_area_id' => $area->id, 'name' => 'Robótica', 'slug' => 'robotica']);

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Carreras sin institución')
            ->assertSee('Robótica')
            ->assertSee(route('admin.careers.edit', $career))
            ->assertSee('Usuarios recientes');
    }
}
