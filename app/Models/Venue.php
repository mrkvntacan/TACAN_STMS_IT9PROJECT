<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    protected $fillable = ['name','location','capacity'];
    public function matches() { return $this->hasMany(GameMatch::class,'venue_id'); }
}
