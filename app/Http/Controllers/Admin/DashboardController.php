<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CandidateEvaluation;
use App\Models\Company;
use App\Models\Report;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'       => User::count(),
            'total_candidates'  => User::where('role', 'candidate')->count(),
            'total_companies'   => User::where('role', 'company')->count(),
            'evaluations_taken' => CandidateEvaluation::where('status', 'completed')->count(),
            'avg_score'         => round(Report::avg('overall_score') ?? 0, 1),
            'active_companies'  => Company::where('is_verified', true)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
