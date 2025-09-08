<?php
namespace App\Http\Controllers;

use App\Models\{Event, Candidate, Voter, Vote};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VotingController extends Controller
{
    public function show(Event $event)
    {
        if (!$event->is_active) {
            return view('voting.inactive');
        }

        return view('voting.show', compact('event'));
    }

    public function authenticate(Request $request, Event $event)
    {
        if ($event->voter_type === 'limited') {
            $request->validate(['token' => 'required|exists:voters,token']);

            $voter = Voter::where('token', $request->token)
                        ->where('event_id', $event->id)
                        ->firstOrFail();

            if ($voter->has_voted) {
                return back()->with('error', 'You have already voted');
            }

            session(['voter_id' => $voter->id]);
        }

        return redirect()->route('vote.candidates', $event->slug);
    }

    // Add other voting methods...
}