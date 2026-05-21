<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'sport_id'];
    protected $hidden   = ['password', 'remember_token'];
    protected $casts    = ['password' => 'hashed'];

    // Roles: admin | team_manager | spectator
    public function isAdmin(): bool       { return $this->role === 'admin'; }
    public function isTeamManager(): bool { return $this->role === 'team_manager'; }
    public function isSpectator(): bool   { return $this->role === 'spectator'; }

    // Kept for backward-compat with any view that still calls these
    public function isOrganizer(): bool   { return false; }

    // canManage: admin can manage everything
    public function canManage(): bool     { return $this->role === 'admin'; }

    public function teams()       { return $this->hasMany(Team::class, 'manager_id'); }
    public function tournaments() { return $this->hasMany(Tournament::class, 'organizer_id'); }
    public function sport()       { return $this->belongsTo(Sport::class); }

    // Get the manager's single team (enforced by unique constraint)
    public function team(): ?Team
    {
        return $this->isTeamManager() ? $this->teams()->first() : null;
    }
}
