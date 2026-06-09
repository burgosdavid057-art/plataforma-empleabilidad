<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CandidateProfile;
use App\Models\Company;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'in:candidate,company'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        if ($user->isCandidate()) {
            CandidateProfile::create(['user_id' => $user->id]);
        } elseif ($user->isCompany()) {
            Company::create(['user_id' => $user->id, 'company_name' => $user->name]);
        }

        event(new Registered($user));
        Auth::login($user);

        return redirect($this->redirectPath($user));
    }

    private function redirectPath(User $user): string
    {
        return match($user->role) {
            'candidate' => route('candidate.profile.edit'),
            'company'   => route('company.profile.edit'),
            default     => route('dashboard'),
        };
    }
}
