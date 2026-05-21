<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = ['team_id','name','position','jersey_number','status'];
    public function team() { return $this->belongsTo(Team::class); }
}
