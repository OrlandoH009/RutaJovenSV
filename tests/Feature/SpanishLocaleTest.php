<?php

namespace Tests\Feature;

use App\Models\AcademicArea;
use App\Models\Career;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpanishLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_career_pagination_is_shown_in_spanish(): void
    {
        $area = AcademicArea::forceCreate(['name' => 'Tecnología', 'slug' => 'tecnologia']);
        foreach (range(1, 13) as $number) {
            Career::forceCreate(['academic_area_id' => $area->id, 'name' => "Carrera {$number}", 'slug' => "carrera-{$number}"]);
        }

        $this->get(route('careers.index'))
            ->assertOk()
            ->assertSee('Mostrando')
            ->assertSee('resultados')
            ->assertDontSee('Showing');
    }
}
