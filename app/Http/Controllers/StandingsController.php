<?php
namespace App\Http\Controllers;

use App\Models\Tournament;

class StandingsController extends Controller
{
    /**
     * Show all tournaments with quick standings access
     */
    public function index()
    {
        $user = auth()->user();

        $query = Tournament::with(['sport', 'organizer', 'teams'])
            ->where('status', '!=', 'cancelled');

        // Managers can only see tournaments in their assigned sport category
        if ($user->isTeamManager() && $user->sport_id) {
            $query->where('sport_id', $user->sport_id);
        }

        $tournaments = $query->orderByDesc('start_date')->paginate(12);

        // Preload match counts for standings indicator
        $tournaments->getCollection()->transform(function ($t) {
            $t->completed_matches = $t->matches()->where('status', 'completed')->count();
            $t->total_matches = $t->matches()->count();
            return $t;
        });

        return view('standings.index', compact('tournaments'));
    }

    public function show(Tournament $tournament)
    {
        $user = auth()->user();

        // Managers can only view standings for tournaments in their sport category
        if ($user->isTeamManager()) {
            if (!$user->sport_id || $tournament->sport_id !== $user->sport_id) {
                abort(403, 'You can only access standings for tournaments in your assigned sport category.');
            }
        }

        $tournament->load('sport','organizer');

        // Build standings from completed matches
        $matches = $tournament->matches()
            ->with('teamA','teamB','winner')
            ->where('status','completed')
            ->get();

        $standings = [];

        // Initialize all approved teams
        $teams = $tournament->teams()->wherePivot('status','approved')->get();
        foreach ($teams as $team) {
            $standings[$team->id] = [
                'team'   => $team,
                'played' => 0,
                'wins'   => 0,
                'losses' => 0,
                'draws'  => 0,
                'gf'     => 0,  // goals/points for
                'ga'     => 0,  // goals/points against
                'pts'    => 0,
            ];
        }

        // Tally results
        foreach ($matches as $m) {
            $aid = $m->team_a_id;
            $bid = $m->team_b_id;

            if (!isset($standings[$aid])) continue;
            if (!isset($standings[$bid])) continue;

            $standings[$aid]['played']++;
            $standings[$bid]['played']++;
            $standings[$aid]['gf'] += $m->score_a ?? 0;
            $standings[$aid]['ga'] += $m->score_b ?? 0;
            $standings[$bid]['gf'] += $m->score_b ?? 0;
            $standings[$bid]['ga'] += $m->score_a ?? 0;

            if ($m->score_a > $m->score_b) {
                $standings[$aid]['wins']++;   $standings[$aid]['pts'] += 3;
                $standings[$bid]['losses']++;
            } elseif ($m->score_b > $m->score_a) {
                $standings[$bid]['wins']++;   $standings[$bid]['pts'] += 3;
                $standings[$aid]['losses']++;
            } else {
                $standings[$aid]['draws']++;  $standings[$aid]['pts']++;
                $standings[$bid]['draws']++;  $standings[$bid]['pts']++;
            }
        }

        // Sort by points desc, then goal difference
        usort($standings, function($a, $b) {
            if ($b['pts'] !== $a['pts']) return $b['pts'] - $a['pts'];
            return ($b['gf'] - $b['ga']) - ($a['gf'] - $a['ga']);
        });

        return view('standings.show', compact('tournament','standings','matches'));
    }
}
