<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DashboardController,SportController,TeamController,TournamentController,PlayerController,MatchController,VenueController,UserController,ManagerController,MatchesController};
use App\Http\Controllers\Auth\{LoginController,RegisterController};

// ── Public ────────────────────────────────────────────────────────────────────
Route::get('/', fn() => view('home'))->name('home');

// ── Guest only ────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [LoginController::class,   'create'])->name('login');
    Route::post('/login',    [LoginController::class,   'store']);
    Route::get('/register',  [RegisterController::class,'create'])->name('register');
    Route::post('/register', [RegisterController::class,'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ── Authenticated ─────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── SPORTS ── static before {sport} ──────────────────────────────────────
    Route::get('/sports',              [SportController::class, 'index'])->name('sports.index');
    Route::get('/sports/create',       [SportController::class, 'create'])->middleware('role:admin')->name('sports.create');
    Route::post('/sports',             [SportController::class, 'store'])->middleware('role:admin')->name('sports.store');
    Route::get('/sports/{sport}/edit', [SportController::class, 'edit'])->middleware('role:admin')->name('sports.edit');
    Route::put('/sports/{sport}',      [SportController::class, 'update'])->middleware('role:admin')->name('sports.update');
    Route::delete('/sports/{sport}',   [SportController::class, 'destroy'])->middleware('role:admin')->name('sports.destroy');

    // ── TEAMS ── static before {team} ────────────────────────────────────────
    Route::get('/teams',               [TeamController::class, 'index'])->name('teams.index');
    Route::get('/teams/create',        [TeamController::class, 'create'])->middleware('role:admin')->name('teams.create');
    Route::post('/teams',              [TeamController::class, 'store'])->middleware('role:admin')->name('teams.store');
    Route::get('/teams/{team}',        [TeamController::class, 'show'])->name('teams.show');
    Route::get('/teams/{team}/edit',   [TeamController::class, 'edit'])->middleware('role:admin')->name('teams.edit');
    Route::put('/teams/{team}',        [TeamController::class, 'update'])->middleware('role:admin')->name('teams.update');
    Route::delete('/teams/{team}',     [TeamController::class, 'destroy'])->middleware('role:admin')->name('teams.destroy');

    // ── PLAYERS ── static before {player} ────────────────────────────────────
    Route::get('/teams/{team}/players',               [PlayerController::class, 'index'])->name('teams.players');
    Route::get('/teams/{team}/players/create',        [PlayerController::class, 'create'])->middleware('role:admin,team_manager')->name('teams.players.create');
    Route::post('/teams/{team}/players',              [PlayerController::class, 'store'])->middleware('role:admin,team_manager')->name('teams.players.store');
    Route::get('/teams/{team}/players/{player}/edit', [PlayerController::class, 'edit'])->middleware('role:admin,team_manager')->name('teams.players.edit');
    Route::put('/teams/{team}/players/{player}',      [PlayerController::class, 'update'])->middleware('role:admin,team_manager')->name('teams.players.update');
    Route::delete('/teams/{team}/players/{player}',   [PlayerController::class, 'destroy'])->middleware('role:admin,team_manager')->name('teams.players.destroy');

    // ── TOURNAMENTS ── static before {tournament} ─────────────────────────────
    Route::get('/tournaments',              [TournamentController::class, 'index'])->name('tournaments.index');
    Route::get('/tournaments/create',       [TournamentController::class, 'create'])->middleware('role:admin')->name('tournaments.create');
    Route::post('/tournaments',             [TournamentController::class, 'store'])->middleware('role:admin')->name('tournaments.store');
    Route::get('/tournaments/{tournament}', [TournamentController::class, 'show'])->name('tournaments.show');
    Route::get('/tournaments/{tournament}/edit',    [TournamentController::class, 'edit'])->middleware('role:admin')->name('tournaments.edit');
    Route::put('/tournaments/{tournament}',         [TournamentController::class, 'update'])->middleware('role:admin')->name('tournaments.update');
    Route::delete('/tournaments/{tournament}',      [TournamentController::class, 'destroy'])->middleware('role:admin')->name('tournaments.destroy');

    // Tournament team management
    Route::post('/tournaments/{tournament}/teams',                [TournamentController::class, 'registerTeam'])->middleware('role:admin,team_manager')->name('tournaments.teams.register');
    Route::patch('/tournaments/{tournament}/teams/{team}/status', [TournamentController::class, 'updateRegistration'])->middleware('role:admin')->name('tournaments.teams.status');
    Route::delete('/tournaments/{tournament}/teams/{team}',       [TournamentController::class, 'removeTeam'])->middleware('role:admin')->name('tournaments.teams.remove');

    // Bracket + Standings
    Route::post('/tournaments/{tournament}/bracket',   [TournamentController::class, 'generateBracket'])->middleware('role:admin')->name('tournaments.bracket.generate');
    Route::get('/tournaments/{tournament}/bracket',   [TournamentController::class, 'showBracket'])->name('tournaments.bracket');
    Route::get('/standings',                           [\App\Http\Controllers\StandingsController::class, 'index'])->name('standings.index');
    Route::get('/tournaments/{tournament}/standings',  [\App\Http\Controllers\StandingsController::class, 'show'])->name('tournaments.standings');

    // ── MATCHES ───────────────────────────────────────────────────────────────
    Route::get('/tournaments/{tournament}/matches',            [MatchController::class, 'index'])->name('tournaments.matches');
    Route::post('/tournaments/{tournament}/matches',           [MatchController::class, 'store'])->middleware('role:admin')->name('tournaments.matches.store');
    Route::put('/tournaments/{tournament}/matches/{match}',    [MatchController::class, 'update'])->middleware('role:admin')->name('tournaments.matches.update');
    Route::delete('/tournaments/{tournament}/matches/{match}', [MatchController::class, 'destroy'])->middleware('role:admin')->name('tournaments.matches.destroy');

    // ── VENUES ────────────────────────────────────────────────────────────────
    Route::get('/venues',            [VenueController::class, 'index'])->name('venues.index');
    Route::post('/venues',           [VenueController::class, 'store'])->middleware('role:admin')->name('venues.store');
    Route::put('/venues/{venue}',    [VenueController::class, 'update'])->middleware('role:admin')->name('venues.update');
    Route::delete('/venues/{venue}', [VenueController::class, 'destroy'])->middleware('role:admin')->name('venues.destroy');

    // ── USERS (admin only) ────────────────────────────────────────────────────
    Route::get('/users',               [UserController::class, 'index'])->middleware('role:admin')->name('users.index');
    Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->middleware('role:admin')->name('users.role');
    Route::delete('/users/{user}',     [UserController::class, 'destroy'])->middleware('role:admin')->name('users.destroy');

    // ── MANAGER DASHBOARD (team_manager only) ─────────────────────────────────
    Route::middleware('role:team_manager')->group(function () {
        Route::get('/manager/dashboard', [ManagerController::class, 'dashboard'])->name('manager.dashboard');
        Route::get('/manager/team/create', [ManagerController::class, 'createTeam'])->name('manager.team.create');
        Route::post('/manager/team', [ManagerController::class, 'storeTeam'])->name('manager.team.store');
        Route::get('/manager/team/edit', [ManagerController::class, 'editTeam'])->name('manager.team.edit');
        Route::put('/manager/team', [ManagerController::class, 'updateTeam'])->name('manager.team.update');
        Route::post('/manager/tournaments/{tournament}/register', [ManagerController::class, 'registerToTournament'])->name('manager.tournaments.register');
    });

    // ── SPECTATOR VIEWS ────────────────────────────────────────────────────────
    Route::get('/matches', [MatchesController::class, 'index'])->name('matches.index');
    Route::get('/matches/{match}', [MatchesController::class, 'show'])->name('matches.show');
});
