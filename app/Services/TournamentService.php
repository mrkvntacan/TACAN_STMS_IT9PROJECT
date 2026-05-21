<?php

namespace App\Services;

use App\Models\Sport;
use App\Models\Tournament;

class TournamentService
{
    /**
     * Check for conflicting tournaments.
     * Returns a conflicting tournament if found, null otherwise.
     */
    public function getConflictingTournament(array $data, ?int $excludeTournamentId = null, ?string $sportType = null): ?Tournament
    {
        $type = $sportType ?? Sport::find($data['sport_id'])?->type;

        if (!$type) {
            return null;
        }

        $query = Tournament::whereHas('sport', function ($q) use ($type) {
            $q->where('type', '!=', $type);
        })
        ->where('status', '!=', 'cancelled')
        ->where(function ($q) use ($data) {
            $q->whereBetween('start_date', [$data['start_date'], $data['end_date']])
              ->orWhereBetween('end_date',   [$data['start_date'], $data['end_date']])
              ->orWhere(function ($q2) use ($data) {
                  $q2->where('start_date', '<=', $data['start_date'])
                     ->where('end_date',   '>=', $data['end_date']);
              });
        });

        if ($excludeTournamentId) {
            $query->where('id', '!=', $excludeTournamentId);
        }

        return $query->first();
    }
}
