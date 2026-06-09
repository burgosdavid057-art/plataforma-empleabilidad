<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Services\CvUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $profile = $request->user()->candidateProfile()->with(['academicHistories', 'workExperiences'])->firstOrFail();

        return view('candidate.profile.edit', compact('profile'));
    }

    public function update(Request $request, CvUploadService $cvService)
    {
        $request->validate([
            'phone'                => ['nullable', 'string', 'max:20'],
            'date_of_birth'        => ['nullable', 'date', 'before:today'],
            'gender'               => ['nullable', 'in:male,female,other,prefer_not'],
            'city'                 => ['nullable', 'string', 'max:100'],
            'state'                => ['nullable', 'string', 'max:100'],
            'country'              => ['nullable', 'string', 'max:100'],
            'linkedin_url'         => ['nullable', 'url', 'max:255'],
            'portfolio_url'        => ['nullable', 'url', 'max:255'],
            'professional_summary' => ['nullable', 'string', 'max:1000'],
            'cv'                   => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $profile = $request->user()->candidateProfile;
        $data    = $request->only([
            'phone', 'date_of_birth', 'gender', 'city', 'state', 'country',
            'linkedin_url', 'portfolio_url', 'professional_summary',
        ]);

        if ($request->hasFile('cv')) {
            $cvService->delete($profile->cv_path);
            $data = array_merge($data, $cvService->store($request->file('cv'), $request->user()->id));
        }

        $profile->update($data);

        return back()->with('success', 'Perfil actualizado correctamente.');
    }

    public function updateAcademic(Request $request)
    {
        $request->validate([
            'academic'                 => ['array'],
            'academic.*.institution'   => ['required', 'string', 'max:255'],
            'academic.*.degree'        => ['required', 'string', 'max:255'],
            'academic.*.field_of_study'=> ['nullable', 'string', 'max:255'],
            'academic.*.start_date'    => ['required', 'date'],
            'academic.*.end_date'      => ['nullable', 'date'],
            'academic.*.is_current'    => ['nullable', 'boolean'],
            'academic.*.description'   => ['nullable', 'string'],
        ]);

        $profile = $request->user()->candidateProfile;
        $profile->academicHistories()->delete();

        foreach ($request->input('academic', []) as $item) {
            $profile->academicHistories()->create([
                'institution'    => $item['institution'],
                'degree'         => $item['degree'],
                'field_of_study' => $item['field_of_study'] ?? null,
                'start_date'     => $item['start_date'],
                'end_date'       => ! empty($item['is_current']) ? null : ($item['end_date'] ?? null),
                'is_current'     => ! empty($item['is_current']),
                'description'    => $item['description'] ?? null,
            ]);
        }

        return back()->with('success', 'Formación académica actualizada.');
    }

    public function updateExperience(Request $request)
    {
        $request->validate([
            'experience'                  => ['array'],
            'experience.*.company_name'   => ['required', 'string', 'max:255'],
            'experience.*.position'       => ['required', 'string', 'max:255'],
            'experience.*.city'           => ['nullable', 'string', 'max:100'],
            'experience.*.start_date'     => ['required', 'date'],
            'experience.*.end_date'       => ['nullable', 'date'],
            'experience.*.is_current'     => ['nullable', 'boolean'],
            'experience.*.description'    => ['nullable', 'string'],
        ]);

        $profile = $request->user()->candidateProfile;
        $profile->workExperiences()->delete();

        foreach ($request->input('experience', []) as $item) {
            $profile->workExperiences()->create([
                'company_name' => $item['company_name'],
                'position'     => $item['position'],
                'city'         => $item['city'] ?? null,
                'start_date'   => $item['start_date'],
                'end_date'     => ! empty($item['is_current']) ? null : ($item['end_date'] ?? null),
                'is_current'   => ! empty($item['is_current']),
                'description'  => $item['description'] ?? null,
            ]);
        }

        return back()->with('success', 'Experiencia laboral actualizada.');
    }

    public function downloadCv(Request $request)
    {
        $profile = $request->user()->candidateProfile;

        abort_unless(filled($profile->cv_path), 404);

        return Storage::disk('private')->download($profile->cv_path, $profile->cv_original_name);
    }
}
