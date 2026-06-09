<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $company = $request->user()->company;

        return view('company.profile.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'nit'          => ['nullable', 'string', 'max:20'],
            'industry'     => ['nullable', 'string', 'max:100'],
            'company_size' => ['nullable', 'in:1-10,11-50,51-200,201-500,500+'],
            'website'      => ['nullable', 'url', 'max:255'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'logo'         => ['nullable', 'image', 'max:2048'],
        ]);

        $company = $request->user()->company;
        $data    = $request->only(['company_name', 'nit', 'industry', 'company_size', 'website', 'description']);

        if ($request->hasFile('logo')) {
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $path = $request->file('logo')->store("logos/{$company->id}", 'public');
            $data['logo_path'] = $path;
        }

        $company->update($data);

        return back()->with('success', 'Perfil de empresa actualizado.');
    }
}
