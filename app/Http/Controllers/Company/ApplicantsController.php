<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class ApplicantsController extends Controller
{
    /** Lista los candidatos que se postularon a una vacante. */
    public function index(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->company_id === $request->user()->company?->id, 403);

        $vacancy->load([
            'applicants.user',
            'applicants.latestReport',
        ]);

        return view('company.vacancies.applicants', compact('vacancy'));
    }

    /** Actualiza el estado de un postulante (contacted / rejected / saved). */
    public function updateStatus(Request $request, Vacancy $vacancy, $profileId)
    {
        abort_unless($vacancy->company_id === $request->user()->company?->id, 403);

        $request->validate([
            'status' => ['required', 'in:contacted,rejected,saved'],
            'notes'  => ['nullable', 'string', 'max:1000'],
        ]);

        $vacancy->candidates()->updateExistingPivot($profileId, [
            'status' => $request->status,
            'notes'  => $request->notes,
        ]);

        return back()->with('success', 'Estado del candidato actualizado.');
    }
}
