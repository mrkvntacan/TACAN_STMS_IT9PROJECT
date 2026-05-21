<?php

namespace App\Services;

use App\Models\Tournament;
use App\Models\GameMatch;
use App\Models\Team;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BracketService
{
    /**
     * Generate bracket based on tournament configuration
     */
    public function generate(Tournament $tournament): array
    {
        $teams = $tournament->teams()->wherePivot('status', 'approved')->get();
        
        if ($teams->count() < 2) {
            throw new \Exception('Need at least 2 approved teams to generate a bracket.');
        }

        // Clear existing scheduled matches
        $tournament->matches()->where('status', 'scheduled')->delete();

        $bracketType = $tournament->bracket_type ?? 'single_elimination';
        
        return match($bracketType) {
            'double_elimination' => $this->generateDoubleElimination($tournament, $teams),
            'round_robin' => $this->generateRoundRobin($tournament, $teams),
            'custom' => $this->generateCustomBracket($tournament, $teams),
            default => $this->generateSingleElimination($tournament, $teams),
        };
    }

    /**
     * Generate Single Elimination Bracket
     */
    private function generateSingleElimination(Tournament $tournament, Collection $teams): array
    {
        $matches = [];
        $teamCount = $teams->count();
        
        // Calculate total rounds needed
        $totalRounds = ceil(log($teamCount, 2));
        $bracketSize = pow(2, $totalRounds);
        
        // Shuffle and pad teams to bracket size
        $teams = $teams->shuffle();
        while ($teams->count() < $bracketSize) {
            $teams->push(null); // Bye slots
        }

        DB::transaction(function () use ($tournament, $teams, $bracketSize, $totalRounds, &$matches) {
            // Round 1: Initial matches
            $round1Matches = [];
            for ($i = 0; $i < $bracketSize; $i += 2) {
                $teamA = $teams[$i];
                $teamB = $teams[$i + 1];
                
                // Skip if both are null (shouldn't happen with proper seeding)
                if (!$teamA && !$teamB) continue;
                
                // Auto-advance if bye
                if ($teamA && !$teamB) {
                    $round1Matches[] = ['team_a' => $teamA, 'team_b' => null, 'winner' => $teamA];
                    continue;
                }
                if (!$teamA && $teamB) {
                    $round1Matches[] = ['team_a' => null, 'team_b' => $teamB, 'winner' => $teamB];
                    continue;
                }
                
                $match = $tournament->matches()->create([
                    'team_a_id' => $teamA->id,
                    'team_b_id' => $teamB->id,
                    'round' => 1,
                    'status' => 'scheduled',
                    'notes' => $this->getStageName(1, $totalRounds, $tournament),
                ]);
                
                $round1Matches[] = ['match' => $match, 'team_a' => $teamA, 'team_b' => $teamB, 'winner' => null];
                $matches[] = $match;
            }
            
            // Generate subsequent rounds (placeholder matches)
            $previousRoundMatches = array_filter($round1Matches, fn($m) => isset($m['match']));
            $currentRound = 2;
            
            while ($currentRound <= $totalRounds) {
                $currentRoundMatches = [];
                $matchCount = count($previousRoundMatches);
                
                for ($i = 0; $i < $matchCount; $i += 2) {
                    $match = $tournament->matches()->create([
                        'team_a_id' => null, // To be filled by winner of previous match
                        'team_b_id' => null,
                        'round' => $currentRound,
                        'status' => 'scheduled',
                        'notes' => $this->getStageName($currentRound, $totalRounds, $tournament),
                    ]);
                    
                    $currentRoundMatches[] = $match;
                    $matches[] = $match;
                }
                
                $previousRoundMatches = $currentRoundMatches;
                $currentRound++;
            }
        });

        return [
            'type' => 'single_elimination',
            'total_rounds' => $totalRounds,
            'matches_created' => count($matches),
            'matches' => $matches,
        ];
    }

    /**
     * Generate Double Elimination Bracket
     */
    private function generateDoubleElimination(Tournament $tournament, Collection $teams): array
    {
        $matches = [];
        $teamCount = $teams->count();
        
        // Upper bracket (same as single elimination)
        $upperRounds = ceil(log($teamCount, 2));
        $bracketSize = pow(2, $upperRounds);
        
        $teams = $teams->shuffle();
        while ($teams->count() < $bracketSize) {
            $teams->push(null);
        }

        DB::transaction(function () use ($tournament, $teams, $bracketSize, $upperRounds, &$matches) {
            // Upper Bracket - Winners Bracket
            $round = 1;
            $upperMatches = [];
            
            // Round 1
            for ($i = 0; $i < $bracketSize; $i += 2) {
                $teamA = $teams[$i];
                $teamB = $teams[$i + 1];
                
                if (!$teamA && !$teamB) continue;
                
                $match = $tournament->matches()->create([
                    'team_a_id' => $teamA?->id,
                    'team_b_id' => $teamB?->id,
                    'round' => $round,
                    'status' => 'scheduled',
                    'notes' => 'Upper Bracket - Round 1',
                ]);
                
                $upperMatches[$round][] = $match;
                $matches[] = $match;
            }
            
            // Subsequent upper bracket rounds
            for ($round = 2; $round <= $upperRounds; $round++) {
                $prevRoundCount = count($upperMatches[$round - 1] ?? []);
                $matchesThisRound = ceil($prevRoundCount / 2);
                
                for ($i = 0; $i < $matchesThisRound; $i++) {
                    $match = $tournament->matches()->create([
                        'team_a_id' => null,
                        'team_b_id' => null,
                        'round' => $round,
                        'status' => 'scheduled',
                        'notes' => "Upper Bracket - Round {$round}",
                    ]);
                    
                    $upperMatches[$round][] = $match;
                    $matches[] = $match;
                }
            }
            
            // Lower Bracket - Losers Bracket (if enabled)
            if ($tournament->has_lower_bracket) {
                $lowerRounds = ($upperRounds - 1) * 2;
                
                for ($round = 1; $round <= $lowerRounds; $round++) {
                    $matchesThisRound = ceil($bracketSize / pow(2, ceil($round / 2) + 1));
                    
                    for ($i = 0; $i < $matchesThisRound; $i++) {
                        $match = $tournament->matches()->create([
                            'team_a_id' => null,
                            'team_b_id' => null,
                            'round' => $upperRounds + $round, // Offset by upper bracket rounds
                            'status' => 'scheduled',
                            'notes' => "Lower Bracket - Round {$round}",
                        ]);
                        
                        $matches[] = $match;
                    }
                }
            }
            
            // Grand Finals (if we have both upper and lower brackets)
            if ($tournament->has_lower_bracket) {
                $match = $tournament->matches()->create([
                    'team_a_id' => null, // Upper bracket winner
                    'team_b_id' => null, // Lower bracket winner
                    'round' => $upperRounds + $lowerRounds + 1,
                    'status' => 'scheduled',
                    'notes' => 'Grand Finals',
                ]);
                
                $matches[] = $match;
            }
        });

        return [
            'type' => 'double_elimination',
            'upper_rounds' => $upperRounds,
            'matches_created' => count($matches),
            'matches' => $matches,
        ];
    }

    /**
     * Generate Round Robin
     */
    private function generateRoundRobin(Tournament $tournament, Collection $teams): array
    {
        $matches = [];
        $teamList = $teams->shuffle()->values();
        $n = $teamList->count();
        
        // If odd number of teams, add a bye
        if ($n % 2 !== 0) {
            $teamList->push(null);
            $n++;
        }
        
        $rounds = $n - 1;
        
        DB::transaction(function () use ($tournament, $teamList, $n, $rounds, &$matches) {
            for ($round = 1; $round <= $rounds; $round++) {
                for ($i = 0; $i < $n / 2; $i++) {
                    $teamA = $teamList[$i];
                    $teamB = $teamList[$n - 1 - $i];
                    
                    // Skip if bye
                    if (!$teamA || !$teamB) continue;
                    
                    $match = $tournament->matches()->create([
                        'team_a_id' => $teamA->id,
                        'team_b_id' => $teamB->id,
                        'round' => $round,
                        'status' => 'scheduled',
                        'notes' => "Round Robin - Round {$round}",
                    ]);
                    
                    $matches[] = $match;
                }
                
                // Rotate teams (keep first team fixed)
                $last = $teamList->pop();
                $teamList->splice(1, 0, [$last]);
            }
        });

        return [
            'type' => 'round_robin',
            'rounds' => $rounds,
            'matches_created' => count($matches),
            'matches' => $matches,
        ];
    }

    /**
     * Generate Custom Bracket based on tournament configuration
     */
    private function generateCustomBracket(Tournament $tournament, Collection $teams): array
    {
        $matches = [];
        $teamCount = $teams->count();
        
        // Calculate rounds based on enabled stages
        $rounds = [];
        $roundNum = 1;
        
        if ($tournament->has_quarterfinals && $teamCount >= 8) {
            $rounds[$roundNum++] = 'Quarterfinals';
        }
        if ($tournament->has_semifinals && $teamCount >= 4) {
            $rounds[$roundNum++] = 'Semifinals';
        }
        if ($tournament->has_finals) {
            $rounds[$roundNum++] = 'Finals';
        }
        
        // Add extra rounds if needed to accommodate all teams
        $minRounds = ceil(log($teamCount, 2));
        while (count($rounds) < $minRounds) {
            array_unshift($rounds, 'Round ' . (count($rounds) + 1));
        }
        
        $totalRounds = count($rounds);
        $bracketSize = pow(2, $totalRounds);
        
        $teams = $teams->shuffle();
        while ($teams->count() < $bracketSize) {
            $teams->push(null);
        }
        
        DB::transaction(function () use ($tournament, $teams, $totalRounds, $rounds, &$matches) {
            for ($round = 1; $round <= $totalRounds; $round++) {
                $matchesInRound = pow(2, $totalRounds - $round);
                
                for ($i = 0; $i < $matchesInRound; $i++) {
                    $match = $tournament->matches()->create([
                        'team_a_id' => null,
                        'team_b_id' => null,
                        'round' => $round,
                        'status' => 'scheduled',
                        'notes' => $rounds[$round] ?? "Round {$round}",
                    ]);
                    
                    $matches[] = $match;
                }
            }
        });

        return [
            'type' => 'custom',
            'total_rounds' => $totalRounds,
            'matches_created' => count($matches),
            'matches' => $matches,
        ];
    }

    /**
     * Advance winner to next round
     */
    public function advanceWinner(GameMatch $match): ?GameMatch
    {
        if ($match->status !== 'completed' || !$match->winner_id) {
            return null;
        }
        
        $tournament = $match->tournament;
        $currentRound = $match->round;
        
        // Find the next round match for this winner
        $nextRound = $currentRound + 1;
        $nextMatch = $tournament->matches()
            ->where('round', $nextRound)
            ->where(function ($q) use ($match) {
                // This is simplified - in a real implementation you'd track match positions
                $q->whereNull('team_a_id')->orWhereNull('team_b_id');
            })
            ->first();
        
        if (!$nextMatch) {
            return null;
        }
        
        // Assign winner to next match
        if (!$nextMatch->team_a_id) {
            $nextMatch->team_a_id = $match->winner_id;
        } elseif (!$nextMatch->team_b_id) {
            $nextMatch->team_b_id = $match->winner_id;
        }
        
        $nextMatch->save();
        
        return $nextMatch;
    }

    /**
     * Get bracket structure for display
     */
    public function getBracketStructure(Tournament $tournament): array
    {
        $matches = $tournament->matches()
            ->with(['teamA', 'teamB', 'winner'])
            ->orderBy('round')
            ->orderBy('id')
            ->get();
        
        $structure = [];
        
        foreach ($matches as $match) {
            $round = $match->round;
            if (!isset($structure[$round])) {
                $structure[$round] = [];
            }
            
            $structure[$round][] = [
                'id' => $match->id,
                'team_a' => $match->teamA?->name ?? 'TBD',
                'team_b' => $match->teamB?->name ?? 'TBD',
                'score_a' => $match->score_a,
                'score_b' => $match->score_b,
                'winner' => $match->winner?->name,
                'status' => $match->status,
                'notes' => $match->notes,
                'scheduled_at' => $match->scheduled_at?->format('M d, Y g:i A'),
            ];
        }
        
        return $structure;
    }

    /**
     * Get stage name based on round and total rounds
     */
    private function getStageName(int $currentRound, int $totalRounds, Tournament $tournament): string
    {
        $roundsFromEnd = $totalRounds - $currentRound + 1;
        
        return match($roundsFromEnd) {
            1 => 'Finals',
            2 => 'Semifinals',
            3 => 'Quarterfinals',
            default => "Round {$currentRound}",
        };
    }

    /**
     * Calculate standings for round robin
     */
    public function calculateRoundRobinStandings(Tournament $tournament): Collection
    {
        $teams = $tournament->teams()->wherePivot('status', 'approved')->get();
        $matches = $tournament->matches()->where('status', 'completed')->get();
        
        $standings = $teams->map(function ($team) use ($matches) {
            $teamMatches = $matches->filter(fn($m) => $m->team_a_id === $team->id || $m->team_b_id === $team->id);
            
            $wins = 0;
            $losses = 0;
            $draws = 0;
            $pointsFor = 0;
            $pointsAgainst = 0;
            
            foreach ($teamMatches as $match) {
                if ($match->winner_id === $team->id) {
                    $wins++;
                } elseif ($match->winner_id === null) {
                    $draws++;
                } else {
                    $losses++;
                }
                
                if ($match->team_a_id === $team->id) {
                    $pointsFor += $match->score_a ?? 0;
                    $pointsAgainst += $match->score_b ?? 0;
                } else {
                    $pointsFor += $match->score_b ?? 0;
                    $pointsAgainst += $match->score_a ?? 0;
                }
            }
            
            return [
                'team' => $team,
                'played' => $teamMatches->count(),
                'wins' => $wins,
                'losses' => $losses,
                'draws' => $draws,
                'points' => ($wins * 3) + $draws, // 3 points for win, 1 for draw
                'points_for' => $pointsFor,
                'points_against' => $pointsAgainst,
                'point_diff' => $pointsFor - $pointsAgainst,
            ];
        });
        
        return $standings->sortByDesc('points')->sortByDesc('point_diff');
    }
}
