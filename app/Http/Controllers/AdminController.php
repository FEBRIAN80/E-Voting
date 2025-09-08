<?php
namespace App\Http\Controllers;

use App\Models\{Event, Candidate, Voter, Vote};
use App\Exports\EventResultsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $events = auth()->user()->events()->latest()->get();
        return view('admin.dashboard', compact('events'));
    }

    public function createEvent()
    {
        return view('admin.events.create');
    }

    public function storeEvent(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'voter_type' => 'required|in:limited,unlimited',
            'voter_limit' => 'required_if:voter_type,limited|integer|min:1',
            'template' => 'nullable|string'
        ]);

        $event = auth()->user()->events()->create($validated);
        $event->slug = $event->generateSlug();
        $event->save();

        return redirect()->route('admin.events.edit', $event);
    }

    // Add other methods for candidates, voters, results...
}