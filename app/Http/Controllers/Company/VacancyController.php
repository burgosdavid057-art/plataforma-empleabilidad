<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function index(Request $request)
    {
        $vacancies = $request->user()->company->vacancies()->latest()->paginate(10);

        return view('company.vacancies.index', compact('vacancies'));
    }

    public function create()
    {
        return view('company.vacancies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements'=> ['nullable', 'string'],
            'location'    => ['nullable', 'string', 'max:100'],
            'modality'    => ['required', 'in:remote,hybrid,on-site'],
            'salary_range'=> ['nullable', 'string', 'max:100'],
        ]);

        $request->user()->company->vacancies()->create($data);

        return redirect()->route('company.vacancies.index')->with('success', 'Vacante publicada.');
    }

    public function edit(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->company_id === $request->user()->company->id, 403);

        return view('company.vacancies.edit', compact('vacancy'));
    }

    public function update(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->company_id === $request->user()->company->id, 403);

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'requirements'=> ['nullable', 'string'],
            'location'    => ['nullable', 'string', 'max:100'],
            'modality'    => ['required', 'in:remote,hybrid,on-site'],
            'salary_range'=> ['nullable', 'string', 'max:100'],
            'status'      => ['required', 'in:open,closed'],
        ]);

        $vacancy->update($data);

        return redirect()->route('company.vacancies.index')->with('success', 'Vacante actualizada.');
    }

    public function destroy(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->company_id === $request->user()->company->id, 403);
        $vacancy->delete();

        return redirect()->route('company.vacancies.index')->with('success', 'Vacante eliminada.');
    }
}
