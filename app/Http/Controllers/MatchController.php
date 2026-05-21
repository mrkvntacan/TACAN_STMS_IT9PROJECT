<?php
namespace App\Http\Controllers;
use App\Models\GameMatch;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class MatchController extends Controller
{
    public function index(Tournament $tournament)
    {
        $user = auth()->user();

        // Managers can only access matches from tournaments in their sport category
        if ($user->isTeamManager()) {
            if (!$user->sport_id || $tournament->sport_id !== $user->sport_id) {
                abort(403, 'You can only access matches from tournaments in your assigned sport category.');
            }
        }

        $matches  = $tournament->matches()->with('teamA','teamB','winner','venue')->orderBy('round')->get();
        $venues   = Venue::orderBy('name')->get();
        return view('matches.index', compact('tournament','matches','venues'));
    }

    public function store(Request $request, Tournament $tournament)
    {
        $data = $request->validate([
            'team_a_id'    => 'required|exists:teams,id|different:team_b_id',
            'team_b_id'    => 'required|exists:teams,id',
            'round'        => 'required|integer|min:1',
            'scheduled_at' => 'nullable|date|after_or_equal:today',
            'venue_id'     => 'nullable|exists:venues,id',
        ]);

        // Validate both teams belong to the tournament's sport
        $teamA = Team::find($data['team_a_id']);
        $teamB = Team::find($data['team_b_id']);
        if (!$teamA || $teamA->sport_id !== $tournament->sport_id) {
            return back()->withInput()->withErrors(['team_a_id' => 'Team A does not belong to the same sport as this tournament.']);
        }
        if (!$teamB || $teamB->sport_id !== $tournament->sport_id) {
            return back()->withInput()->withErrors(['team_b_id' => 'Team B does not belong to the same sport as this tournament.']);
        }

        $data['tournament_id'] = $tournament->id;

        try {
            GameMatch::create($data);
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to schedule match. Please try again.']);
        }

        return back()->with('success','Match scheduled!');
    }

    public function update(Request $request, Tournament $tournament, GameMatch $match)
    {
        $data = $request->validate([
            'score_a'      => 'nullable|integer|min:0',
            'score_b'      => 'nullable|integer|min:0',
            'status'       => 'required|in:scheduled,ongoing,completed,cancelled',
            'notes'        => 'nullable|string',
            'venue_id'     => 'nullable|exists:venues,id',
            'scheduled_at' => 'nullable|date',
        ]);

        // Prevent scheduling matches on past dates (only when date is being changed)
        if (!empty($data['scheduled_at'])) {
            $newDate = \Carbon\Carbon::parse($data['scheduled_at']);
            $oldDate = $match->scheduled_at;
            
            // Only validate if the date is being changed to a new value
            if (!$oldDate || $newDate->format('Y-m-d') !== $oldDate->format('Y-m-d')) {
                if ($newDate->isBefore(today())) {
                    return back()->withInput()->withErrors(['scheduled_at' => 'Cannot schedule matches on past dates.']);
                }
            }
        }

        // Logical validations for status transitions
        $oldStatus = $match->status;
        $newStatus = $data['status'];

        // Prevent invalid status transitions
        $finalStatuses = ['completed', 'cancelled'];
        if (in_array($oldStatus, $finalStatuses) && $oldStatus !== $newStatus) {
            return back()->withInput()->withErrors(['status' => "Cannot change status from '{$oldStatus}' to '{$newStatus}'. {$oldStatus} matches are final."]);
        }

        // Require scheduled_at for ongoing matches
        if ($newStatus === 'ongoing' && empty($data['scheduled_at']) && empty($match->scheduled_at)) {
            return back()->withInput()->withErrors(['scheduled_at' => 'A scheduled date/time is required to start a match.']);
        }

        // Cannot start matches scheduled for future dates (with 5 min buffer)
        if ($newStatus === 'ongoing') {
            $scheduledDate = $match->scheduled_at ?? ($data['scheduled_at'] ?? null);
            if ($scheduledDate) {
                $scheduled = \Carbon\Carbon::parse($scheduledDate);
                // Add 5 minute buffer to account for clock differences
                if ($scheduled->isFuture() && $scheduled->diffInMinutes(now()) > 5) {
                    return back()->withInput()->withErrors(['status' => 'Cannot start match. This match is scheduled for ' . $scheduled->format('M d, Y g:i A') . ' (in the future).']);
                }
            }
        }

        // Require scores when marking match as completed
        if ($newStatus === 'completed') {
            if (is_null($data['score_a']) || is_null($data['score_b'])) {
                return back()->withInput()->withErrors(['score_a' => 'Both scores are required when completing a match.']);
            }

            // Cannot complete matches scheduled far in the future (with 5 min buffer)
            $scheduledDate = $match->scheduled_at ?? ($data['scheduled_at'] ?? null);
            if ($scheduledDate) {
                $scheduled = \Carbon\Carbon::parse($scheduledDate);
                // Add 5 minute buffer to account for clock differences
                if ($scheduled->isFuture() && $scheduled->diffInMinutes(now()) > 5) {
                    return back()->withInput()->withErrors(['status' => 'Cannot mark as completed. This match is scheduled for ' . $scheduled->format('M d, Y g:i A') . ' (in the future).']);
                }
            }
        }

        // Determine winner only when completed
        if ($newStatus === 'completed' && isset($data['score_a']) && isset($data['score_b'])) {
            $data['winner_id'] = $data['score_a'] > $data['score_b']
                ? $match->team_a_id
                : ($data['score_b'] > $data['score_a'] ? $match->team_b_id : null);
        } else {
            // Clear winner if not completed
            $data['winner_id'] = null;
        }

        // Clear scores if moving away from completed (optional - remove if you want to keep scores)
        if ($oldStatus === 'completed' && in_array($newStatus, ['scheduled', 'ongoing'])) {
            // Scores are preserved but winner is cleared above
        }

        try {
            $match->update($data);
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['error' => 'Failed to update match. Please try again.']);
        }

        return back()->with('success','Match updated!');
    }

    public function destroy(Tournament $tournament, GameMatch $match)
    {
        try {
            $match->delete();
        } catch (QueryException $e) {
            return back()->withErrors(['error' => 'Failed to delete match. Please try again.']);
        }
        return back()->with('success','Match deleted.');
    }
}
