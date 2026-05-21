<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sport extends Model
{
    protected $fillable = ['name','type','description'];

    // Sports and Esports cannot coexist in the same tournament.
    // A tournament is for ONE type only (sports OR esports).
    // Within the same type, all sports are compatible.
    // This map defines specific cross-type conflicts for clarity.
    public static function conflictsWith(Sport $a, Sport $b): bool
    {
        // Different types always conflict (sports vs esports)
        if ($a->type !== $b->type) return true;
        return false;
    }

    public function teams()       { return $this->hasMany(Team::class); }
    public function tournaments() { return $this->hasMany(Tournament::class); }
}
