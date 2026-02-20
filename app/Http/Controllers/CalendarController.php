<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class CalendarController extends Controller
{
    public function index()
    {
        $projects = Project::where('is_archived', false)->get()->map(function ($project) {
            return [
                'id'    => $project->id,
                'title' => $project->title,
                'start' => $project->due_date,
                'url'   => route('projects.show', $project->id), // Makes the event clickable
                'color' => $project->status === 'done' ? '#10b981' : '#6366f1',
            ];
        });

        return view('projects.calendar', compact('projects'));
    }
}
