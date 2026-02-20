<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use ZipArchive;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Class ProjectController
 * Handles Enterprise Project Management operations including RBAC, 
 * Time Tracking, Asset Management, and Reporting.
 */
class ProjectController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // RBAC: Admins view all; Members view assigned projects
        $query = $user->is_admin ? Project::query() : $user->projects();

        $projects = $query->where('is_archived', false)
            ->with(['members', 'blockedBy'])
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->get();

        $users = User::all();

        return view('projects.index', compact('projects', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'required|string|in:to-do,in-progress,done',
            'due_date' => 'required|date',
            'estimated_hours' => 'nullable|numeric|min:0',
            'user_ids' => 'nullable|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        $project = Project::create([
            'title' => $validated['title'],
            'status' => $validated['status'],
            'due_date' => $validated['due_date'],
            'estimated_hours' => $validated['estimated_hours'] ?? 0,
            'is_archived' => false,
        ]);

        $userIds = $request->input('user_ids', [Auth::id()]);
        $project->members()->attach($userIds);

        return redirect()->route('dashboard')->with('success', 'Corporate Workspace Launched!');
    }

    public function show(Project $project)
    {
        $project->load(['activities', 'comments.user', 'members', 'folders', 'blockedBy', 'timeLogs.user']);

        $members = User::all();
        $allProjects = Project::where('id', '!=', $project->id)->where('is_archived', false)->get();

        return view('projects.show', compact('project', 'members', 'allProjects'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'due_date' => 'required|date',
            'category' => 'nullable|string',
            'status'   => 'required|in:to-do,in-progress,done'
        ]);

        $project->update($validated);

        return redirect()->route('projects.index')->with('success', 'Project synchronization complete.');
    }

    public function logTime(Request $request, Project $project)
    {
        $validated = $request->validate([
            'hours' => 'required|numeric|min:0.1',
            'note' => 'nullable|string|max:255'
        ]);

        $project->timeLogs()->create([
            'user_id' => Auth::id(),
            'hours' => $validated['hours'],
            'note' => $validated['note']
        ]);

        $project->increment('actual_hours', $validated['hours']);

        return back()->with('success', 'Billable hours logged.');
    }

    public function addDependency(Request $request, Project $project)
    {
        $request->validate(['depends_on_id' => 'required|exists:projects,id']);

        $project->blockedBy()->syncWithoutDetaching([$request->depends_on_id]);

        $project->activities()->create([
            'description' => Auth::user()->name . " linked a project dependency.",
            'user_id' => Auth::id(),
            'type' => 'dependency_add'
        ]);

        return back()->with('success', 'Dependency linked.');
    }

    public function exportTimeLogs(Project $project): StreamedResponse
    {
        $fileName = "TimeLogs_{$project->id}_" . now()->format('Ymd') . ".csv";

        return response()->stream(function () use ($project) {
            $handle = fopen('php://output', 'w');
            fputs($handle, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM
            fputcsv($handle, ['Date', 'Resource', 'Hours', 'Work Note']);

            $project->timeLogs()->with('user')->chunk(100, function ($logs) use ($handle) {
                foreach ($logs as $log) {
                    fputcsv($handle, [
                        $log->created_at->format('Y-m-d'),
                        $log->user->name,
                        $log->hours,
                        $log->note
                    ]);
                }
            });
            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
        ]);
    }

    public function archive(Project $project)
    {
        $project->update(['is_archived' => true]);

        $project->activities()->create([
            'description' => Auth::user()->name . ' moved project to archives.',
            'user_id' => Auth::id(),
            'type' => 'archive'
        ]);

        return redirect()->route('dashboard')->with('success', 'Project archived.');
    }

    public function destroy(Project $project)
    {
        if ($project->image_path) {
            Storage::disk('public')->delete($project->image_path);
        }
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Resource permanently purged.');
    }

    public function uploadImage(Request $request, Project $project)
    {
        $request->validate(['image' => 'required|image|max:2048']);

        if ($request->hasFile('image')) {
            if ($project->image_path) {
                Storage::disk('public')->delete($project->image_path);
            }
            $path = $request->file('image')->store('projects', 'public');
            $project->update(['image_path' => $path]);

            $project->activities()->create([
                'description' => Auth::user()->name . ' uploaded a technical asset.',
                'user_id' => Auth::id(),
                'type' => 'upload'
            ]);
        }

        return back()->with('success', 'Asset synchronized.');
    }

    public function downloadFolder(Project $project, Folder $folder)
    {
        $zip = new ZipArchive;
        $fileName = str_replace(' ', '_', $folder->name) . '_package.zip';
        $tempPath = storage_path('app/public/temp/' . $fileName);

        if (!File::exists(storage_path('app/public/temp'))) {
            File::makeDirectory(storage_path('app/public/temp'), 0755, true);
        }

        if ($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            $files = $project->images()->where('folder_id', $folder->id)->get();

            foreach ($files as $file) {
                $filePath = storage_path('app/public/' . $file->path);
                if (File::exists($filePath)) {
                    $zip->addFile($filePath, $file->original_name);
                }
            }
            $zip->close();
        }

        return response()->download($tempPath)->deleteFileAfterSend(true);
    }

    public function createFolder(Request $request, Project $project)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $project->folders()->create(['name' => $request->name]);
        return back()->with('success', 'Directory created.');
    }

    public function addComment(Request $request, Project $project)
    {
        $request->validate([
            'content' => 'required|string',
            'is_public' => 'nullable|boolean'
        ]);

        $project->comments()->create([
            'content' => $request->content,
            'user_id' => Auth::id(),
            'is_public' => $request->boolean('is_public', false)
        ]);

        $project->activities()->create([
            'description' => Auth::user()->name . ' added a communication note.',
            'user_id' => Auth::id(),
            'type' => 'comment'
        ]);

        return back()->with('success', 'Communication logged.');
    }
}
