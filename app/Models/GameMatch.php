<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class GameMatch extends Model
{
    protected $table    = 'matches';
    protected $fillable = ['tournament_id','team_a_id','team_b_id','venue_id','round','scheduled_at','score_a','score_b','winner_id','status','notes'];
    protected $casts    = ['scheduled_at'=>'datetime'];

    public function tournament() { return $this->belongsTo(Tournament::class); }
    public function teamA()      { return $this->belongsTo(Team::class,'team_a_id'); }
    public function teamB()      { return $this->belongsTo(Team::class,'team_b_id'); }
    public function winner()     { return $this->belongsTo(Team::class,'winner_id'); }
    public function venue()      { return $this->belongsTo(Venue::class); }
}
