<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicArea;
use App\Models\Career;
use App\Models\Institution;
use App\Models\Question;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                'areas' => AcademicArea::count(),
                'careers' => Career::count(),
                'institutions' => Institution::count(),
                'questions' => Question::count(),
                'users' => User::count(),
            ],
            'pending' => [
                ['title' => 'Carreras sin institución', 'hint' => 'No aparecen en "¿Dónde puedo estudiar?"', 'route' => 'admin.careers.edit', 'items' => Career::doesntHave('institutions')->orderBy('name')->get(['id', 'name', 'slug'])],
                ['title' => 'Carreras sin pesos de interés', 'hint' => 'Nunca se recomiendan a un estudiante', 'route' => 'admin.careers.edit', 'items' => Career::doesntHave('interestWeights')->orderBy('name')->get(['id', 'name', 'slug'])],
                ['title' => 'Preguntas sin opciones', 'hint' => 'No se pueden responder en el cuestionario', 'route' => 'admin.questions.edit', 'items' => Question::doesntHave('options')->get(['id', 'text'])],
            ],
            'recentUsers' => User::latest()->take(5)->get(['id', 'name', 'email', 'created_at']),
        ]);
    }
}
