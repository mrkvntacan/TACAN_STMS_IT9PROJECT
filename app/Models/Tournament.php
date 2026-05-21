<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    protected $fillable = [
        'sport_id','organizer_id','name','status','start_date','end_date','max_teams','description',
        'bracket_type','has_quarterfinals','has_semifinals','has_finals','has_lower_bracket','has_upper_bracket',
        'champion_prize_id','first_runner_up_prize_id','second_runner_up_prize_id','third_runner_up_prize_id','consolation_prize_id',
    ];
    protected $casts    = ['start_date'=>'date','end_date'=>'date'];

    public function sport()     { return $this->belongsTo(Sport::class); }
    public function organizer() { return $this->belongsTo(User::class,'organizer_id'); }
    public function teams() {
        return $this->belongsToMany(Team::class,'team_tournament')
                    ->withPivot('status')->withTimestamps();
    }
    public function matches()   { return $this->hasMany(GameMatch::class); }

    // Prize relationships
    public function championPrize()       { return $this->belongsTo(Prize::class, 'champion_prize_id'); }
    public function firstRunnerUpPrize()  { return $this->belongsTo(Prize::class, 'first_runner_up_prize_id'); }
    public function secondRunnerUpPrize() { return $this->belongsTo(Prize::class, 'second_runner_up_prize_id'); }
    public function thirdRunnerUpPrize()  { return $this->belongsTo(Prize::class, 'third_runner_up_prize_id'); }
    public function consolationPrize()    { return $this->belongsTo(Prize::class, 'consolation_prize_id'); }
}
