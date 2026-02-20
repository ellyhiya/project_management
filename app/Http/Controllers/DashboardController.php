<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the professional project dashboard.
     */
    public function index(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Capture the date from the URL; default to today if not provided
        $selectedDate = $request->query('date', now()->format('Y-m-d'));

        $totalProjects = Project::where('is_archived', false)->count();

        $statusStats = [
            'done'        => Project::where('status', 'done')->where('is_archived', false)->count(),
            'in_progress' => Project::where('status', 'in-progress')->where('is_archived', false)->count(),
            'todo'        => Project::where('status', 'to-do')->where('is_archived', false)->count(),
        ];

        $members = User::withCount(['projects' => function ($query) {
            $query->where('is_archived', false)->where('status', '!=', 'done');
        }])->get();

        return view('dashboard', compact('totalProjects', 'statusStats', 'members', 'selectedDate'));
    }
}
