<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    /** Lista todas las vacantes abiertas para que el candidato explore. */
    public function index(Request $request)
    {
        $profile = $request->user()->candidateProfile;

        $query = Vacancy::query()
            ->where('status', 'open')
            ->with(['company'])
            ->withCount('applicants');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sq) use ($q) {
                $sq->where('title', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%")
                   ->orWhereHas('company', fn($c) => $c->where('company_name', 'like', "%{$q}%"));
            });
        }

        if ($request->filled('modality')) {
            $query->where('modality', $request->modality);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $vacancies = $query->latest()->paginate(10)->withQueryString();

        // IDs de vacantes a las que ya postuló
        $appliedIds = $profile
            ? $profile->appliedVacancies()->pluck('vacancies.id')->toArray()
            : [];

        return view('candidate.vacancies.index', compact('vacancies', 'appliedIds', 'profile'));
    }

    /** Detalle de una vacante. */
    public function show(Request $request, Vacancy $vacancy)
    {
        abort_if($vacancy->status !== 'open', 404);
        $vacancy->load(['company', 'applicants']);

        $profile   = $request->user()->candidateProfile;
        $hasApplied = $profile
            ? $profile->appliedVacancies()->where('vacancy_id', $vacancy->id)->exists()
            : false;

        return view('candidate.vacancies.show', compact('vacancy', 'profile', 'hasApplied'));
    }

    /** Procesa la postulación del candidato. */
    public function apply(Request $request, Vacancy $vacancy)
    {
        abort_if($vacancy->status !== 'open', 404);

        $profile = $request->user()->candidateProfile;
        abort_unless($profile, 403, 'Completa tu perfil antes de postularte.');

        // Verificar que no haya postulado ya
        $alreadyApplied = $profile->appliedVacancies()->where('vacancy_id', $vacancy->id)->exists();
        if ($alreadyApplied) {
            return back()->with('error', 'Ya te postulaste a esta vacante.');
        }

        $request->validate([
            'cover_letter' => ['nullable', 'string', 'max:2000'],
        ]);

        $profile->appliedVacancies()->attach($vacancy->id, [
            'status'       => 'applied',
            'cover_letter' => $request->cover_letter,
            'applied_at'   => now(),
        ]);

        return redirect()->route('candidate.vacancies.show', $vacancy)
            ->with('success', 'Postulacion enviada correctamente. La empresa recibira tu perfil y reporte de competencias.');
    }

    /** Retira la postulacion. */
    public function withdraw(Request $request, Vacancy $vacancy)
    {
        $profile = $request->user()->candidateProfile;
        abort_unless($profile, 403);

        $profile->appliedVacancies()
            ->wherePivot('status', 'applied')
            ->detach($vacancy->id);

        return back()->with('success', 'Postulacion retirada.');
    }
}
