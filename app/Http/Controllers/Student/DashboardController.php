<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalQuestions = Question::count();
        $answeredQuestions = $user->answers()->count();
        $questionnaireComplete = $totalQuestions > 0 && $answeredQuestions >= $totalQuestions;
        $profile = $user->interestProfile;
        $savedCareersCount = $user->savedCareers()->count();
        $savedInstitutionsCount = $user->savedInstitutions()->count();
        $route = $user->academicRoute;

        return view('dashboard', [
            'profile' => $profile,
            'labels' => config('interests.labels'),
            'savedCareers' => $user->savedCareers()->with('career.academicArea')->latest()->take(5)->get(),
            'totalQuestions' => $totalQuestions,
            'answeredQuestions' => $answeredQuestions,
            'questionnaireComplete' => $questionnaireComplete,
            'steps' => [
                ['title' => 'Cuestionario', 'route' => 'questionnaire.show', 'done' => $questionnaireComplete, 'status' => "{$answeredQuestions} de {$totalQuestions} preguntas"],
                ['title' => 'Perfil de intereses', 'route' => 'interest-profile.show', 'done' => $profile !== null, 'status' => $profile ? 'Generado' : 'Se genera al terminar el cuestionario'],
                ['title' => 'Guardar opciones', 'route' => 'careers.index', 'done' => $savedCareersCount + $savedInstitutionsCount > 0, 'status' => "{$savedCareersCount} carreras · {$savedInstitutionsCount} instituciones"],
                ['title' => 'Mi Ruta', 'route' => 'my-route.show', 'done' => filled($route?->goal_text), 'status' => filled($route?->goal_text) ? 'Objetivo definido' : 'Define tu objetivo'],
            ],
        ]);
    }
}
