<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'due_date' => 'required|date',
        ]);

        Reminder::create([
            'title' => $request->title,
            'due_date' => $request->due_date,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Note pinned to calendar.');
    }
    public function complete(Reminder $reminder)
    {
        // Ensure only the owner can complete it
        if ($reminder->user_id !== Auth::id()) {
            abort(403);
        }

        $reminder->update(['is_completed' => true]);

        return back()->with('success', 'Reminder completed!');
    }
}
