<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['sport_id','manager_id','name','coach','status','description'];

    public function sport()       { return $this->belongsTo(Sport::class); }
    public function manager()     { return $this->belongsTo(User::class,'manager_id'); }
    public function players()     { return $this->hasMany(Player::class); }
    public function tournaments() {
        return $this->belongsToMany(Tournament::class,'team_tournament')
                    ->withPivot('status')->withTimestamps();
    }
}
