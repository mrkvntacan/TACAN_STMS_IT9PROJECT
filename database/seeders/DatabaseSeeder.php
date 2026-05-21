<?php
namespace Database\Seeders;
use App\Models\{Sport, User, Venue, Prize, Team, Tournament, GameMatch};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== USERS ====================
        $users = [
            ['name' => 'Admin User',      'email' => 'admin@sports.test',     'role' => 'admin',        'password' => 'password'],
            ['name' => 'Mike Manager',    'email' => 'manager@sports.test',   'role' => 'team_manager', 'password' => 'password'],
            ['name' => 'Sarah Spectator', 'email' => 'spectator@sports.test', 'role' => 'spectator',    'password' => 'password'],
            ['name' => 'John Coach',      'email' => 'coach@sports.test',     'role' => 'team_manager', 'password' => 'password'],
            ['name' => 'Emma Esports',    'email' => 'esports@sports.test',   'role' => 'team_manager', 'password' => 'password'],
        ];

        $createdUsers = [];
        foreach ($users as $u) {
            $pw = $u['password'];
            unset($u['password']);
            $createdUsers[$u['role']] = User::firstOrCreate(
                ['email' => $u['email']],
                array_merge($u, ['password' => Hash::make($pw)])
            );
        }

        // ==================== SPORTS ====================
        $sportsData = [
            ['name' => 'Basketball',        'type' => 'sports'],
            ['name' => 'Football',          'type' => 'sports'],
            ['name' => 'Volleyball',        'type' => 'sports'],
            ['name' => 'Badminton',         'type' => 'sports'],
            ['name' => 'Table Tennis',      'type' => 'sports'],
            ['name' => 'League of Legends', 'type' => 'esports'],
            ['name' => 'Dota 2',            'type' => 'esports'],
            ['name' => 'Valorant',          'type' => 'esports'],
            ['name' => 'Mobile Legends',    'type' => 'esports'],
        ];

        $sports = [];
        foreach ($sportsData as $s) {
            $sports[$s['name']] = Sport::firstOrCreate(['name' => $s['name']], $s);
        }

        // ==================== VENUES ====================
        $venuesData = [
            ['name' => 'Main Gymnasium',    'location' => 'Building A',      'capacity' => 500],
            ['name' => 'Court 1',           'location' => 'East Wing',       'capacity' => 100],
            ['name' => 'Court 2',           'location' => 'West Wing',       'capacity' => 100],
            ['name' => 'Online Platform',   'location' => 'Virtual',         'capacity' => null],
            ['name' => 'Sports Complex',    'location' => 'Campus Center',   'capacity' => 1000],
            ['name' => 'Gaming Arena',      'location' => 'Tech Building',   'capacity' => 200],
        ];

        $venues = [];
        foreach ($venuesData as $v) {
            $venues[$v['name']] = Venue::firstOrCreate(['name' => $v['name']], $v);
        }

        // ==================== PRIZES ====================
        $prizesData = [
            // Cash Prizes
            ['name' => '₱50,000 Cash',        'type' => 'cash',    'value' => 50000,  'description' => 'Fifty thousand pesos cash prize'],
            ['name' => '₱30,000 Cash',        'type' => 'cash',    'value' => 30000,  'description' => 'Thirty thousand pesos cash prize'],
            ['name' => '₱20,000 Cash',        'type' => 'cash',    'value' => 20000,  'description' => 'Twenty thousand pesos cash prize'],
            ['name' => '₱10,000 Cash',        'type' => 'cash',    'value' => 10000,  'description' => 'Ten thousand pesos cash prize'],
            ['name' => '₱5,000 Cash',         'type' => 'cash',    'value' => 5000,   'description' => 'Five thousand pesos cash prize'],
            ['name' => '₱2,500 Cash',         'type' => 'cash',    'value' => 2500,   'description' => 'Consolation cash prize'],
            
            // Trophy Prizes
            ['name' => 'Champions Trophy',    'type' => 'trophy',  'value' => null,   'description' => 'Grand championship trophy'],
            ['name' => 'Runner-up Trophy',    'type' => 'trophy',  'value' => null,   'description' => 'Runner-up trophy'],
            
            // Medal Prizes
            ['name' => 'Gold Medal',          'type' => 'medal',   'value' => null,   'description' => 'Gold medal for champion'],
            ['name' => 'Silver Medal',        'type' => 'medal',   'value' => null,   'description' => 'Silver medal for 1st runner-up'],
            ['name' => 'Bronze Medal',        'type' => 'medal',   'value' => null,   'description' => 'Bronze medal for 2nd runner-up'],
            
            // Item/Gaming Prizes
            ['name' => 'Gaming Mouse',        'type' => 'item',    'value' => null,   'description' => 'High-end gaming mouse'],
            ['name' => 'Gaming Keyboard',     'type' => 'item',    'value' => null,   'description' => 'Mechanical gaming keyboard'],
            ['name' => 'Gaming Headset',      'type' => 'item',    'value' => null,   'description' => 'Premium gaming headset'],
            ['name' => 'Mousepad',            'type' => 'item',    'value' => null,   'description' => 'Large gaming mousepad'],
            ['name' => 'Steam Gift Card',     'type' => 'item',    'value' => null,   'description' => 'Steam wallet gift card'],
            
            // Certificate
            ['name' => 'Certificate',         'type' => 'certificate', 'value' => null, 'description' => 'Participation certificate'],
        ];

        $prizes = [];
        foreach ($prizesData as $p) {
            $prizes[$p['name']] = Prize::firstOrCreate(['name' => $p['name']], $p);
        }

        // ==================== TEAMS ====================
        // Basketball Teams
        $basketballTeams = [
            ['name' => 'Lakers',         'sport_id' => $sports['Basketball']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Warriors',       'sport_id' => $sports['Basketball']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Celtics',        'sport_id' => $sports['Basketball']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Bulls',          'sport_id' => $sports['Basketball']->id, 'manager_id' => $createdUsers['team_manager']->id],
        ];

        // Volleyball Teams
        $volleyballTeams = [
            ['name' => 'Spikers A',      'sport_id' => $sports['Volleyball']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Spikers B',      'sport_id' => $sports['Volleyball']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Net Smashers',   'sport_id' => $sports['Volleyball']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Beach Volley',   'sport_id' => $sports['Volleyball']->id, 'manager_id' => $createdUsers['team_manager']->id],
        ];

        // Dota 2 Teams
        $dotaTeams = [
            ['name' => 'Team Secret',    'sport_id' => $sports['Dota 2']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Evil Geniuses',  'sport_id' => $sports['Dota 2']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'OG',             'sport_id' => $sports['Dota 2']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Fnatic',         'sport_id' => $sports['Dota 2']->id, 'manager_id' => $createdUsers['team_manager']->id],
        ];

        // Valorant Teams
        $valorantTeams = [
            ['name' => 'Sentinels',      'sport_id' => $sports['Valorant']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Cloud9',         'sport_id' => $sports['Valorant']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => 'Team Liquid',    'sport_id' => $sports['Valorant']->id, 'manager_id' => $createdUsers['team_manager']->id],
            ['name' => '100 Thieves',    'sport_id' => $sports['Valorant']->id, 'manager_id' => $createdUsers['team_manager']->id],
        ];

        $allTeams = array_merge($basketballTeams, $volleyballTeams, $dotaTeams, $valorantTeams);
        $teams = [];
        foreach ($allTeams as $t) {
            $teams[$t['name']] = Team::firstOrCreate(
                ['name' => $t['name']],
                array_merge($t, ['status' => 'active'])
            );
        }

        // ==================== TOURNAMENTS ====================
        $now = Carbon::now();

        // Basketball Tournament - Ongoing
        $bballTourney = Tournament::firstOrCreate(
            ['name' => 'Campus Basketball Championship'],
            [
                'sport_id' => $sports['Basketball']->id,
                'organizer_id' => $createdUsers['admin']->id,
                'status' => 'ongoing',
                'start_date' => $now->copy()->subDays(5),
                'end_date' => $now->copy()->addDays(10),
                'max_teams' => 8,
                'description' => 'Annual campus basketball championship tournament',
                'bracket_type' => 'single_elimination',
                'has_semifinals' => true,
                'has_finals' => true,
                'champion_prize_id' => $prizes['₱50,000 Cash']->id,
                'first_runner_up_prize_id' => $prizes['₱30,000 Cash']->id,
                'second_runner_up_prize_id' => $prizes['₱10,000 Cash']->id,
                'consolation_prize_id' => $prizes['Certificate']->id,
            ]
        );

        // Attach teams
        $bballTourney->teams()->sync([
            $teams['Lakers']->id => ['status' => 'approved'],
            $teams['Warriors']->id => ['status' => 'approved'],
            $teams['Celtics']->id => ['status' => 'approved'],
            $teams['Bulls']->id => ['status' => 'approved'],
        ]);

        // Volleyball Tournament - Upcoming
        $vballTourney = Tournament::firstOrCreate(
            ['name' => 'Inter-Collegiate Volleyball Cup'],
            [
                'sport_id' => $sports['Volleyball']->id,
                'organizer_id' => $createdUsers['admin']->id,
                'status' => 'upcoming',
                'start_date' => $now->copy()->addDays(15),
                'end_date' => $now->copy()->addDays(25),
                'max_teams' => 8,
                'description' => 'Inter-collegiate volleyball tournament',
                'bracket_type' => 'single_elimination',
                'has_semifinals' => true,
                'has_finals' => true,
                'champion_prize_id' => $prizes['Champions Trophy']->id,
                'first_runner_up_prize_id' => $prizes['Runner-up Trophy']->id,
                'consolation_prize_id' => $prizes['Certificate']->id,
            ]
        );

        // Attach teams
        $vballTourney->teams()->sync([
            $teams['Spikers A']->id => ['status' => 'approved'],
            $teams['Spikers B']->id => ['status' => 'approved'],
            $teams['Net Smashers']->id => ['status' => 'approved'],
            $teams['Beach Volley']->id => ['status' => 'approved'],
        ]);

        // Dota 2 Tournament - Completed
        $dotaTourney = Tournament::firstOrCreate(
            ['name' => 'Dota 2 Pro League Season 1'],
            [
                'sport_id' => $sports['Dota 2']->id,
                'organizer_id' => $createdUsers['admin']->id,
                'status' => 'completed',
                'start_date' => $now->copy()->subDays(30),
                'end_date' => $now->copy()->subDays(10),
                'max_teams' => 4,
                'description' => 'Professional Dota 2 tournament',
                'bracket_type' => 'single_elimination',
                'has_semifinals' => true,
                'has_finals' => true,
                'champion_prize_id' => $prizes['₱50,000 Cash']->id,
                'first_runner_up_prize_id' => $prizes['Gaming Keyboard']->id,
                'consolation_prize_id' => $prizes['Gaming Mouse']->id,
            ]
        );

        // Attach teams
        $dotaTourney->teams()->sync([
            $teams['Team Secret']->id => ['status' => 'approved'],
            $teams['Evil Geniuses']->id => ['status' => 'approved'],
            $teams['OG']->id => ['status' => 'approved'],
            $teams['Fnatic']->id => ['status' => 'approved'],
        ]);

        // Valorant Tournament - Ongoing
        $valTourney = Tournament::firstOrCreate(
            ['name' => 'Valorant Campus Series'],
            [
                'sport_id' => $sports['Valorant']->id,
                'organizer_id' => $createdUsers['admin']->id,
                'status' => 'ongoing',
                'start_date' => $now->copy()->subDays(2),
                'end_date' => $now->copy()->addDays(14),
                'max_teams' => 4,
                'description' => 'College Valorant esports tournament',
                'bracket_type' => 'single_elimination',
                'has_semifinals' => true,
                'has_finals' => true,
                'champion_prize_id' => $prizes['Gaming Headset']->id,
                'first_runner_up_prize_id' => $prizes['Gaming Mouse']->id,
                'consolation_prize_id' => $prizes['Mousepad']->id,
            ]
        );

        // Attach teams
        $valTourney->teams()->sync([
            $teams['Sentinels']->id => ['status' => 'approved'],
            $teams['Cloud9']->id => ['status' => 'approved'],
            $teams['Team Liquid']->id => ['status' => 'approved'],
            $teams['100 Thieves']->id => ['status' => 'approved'],
        ]);

        // ==================== SAMPLE MATCHES ====================
        // Basketball matches - use updateOrCreate with proper lookup criteria
        $match1 = GameMatch::updateOrCreate(
            [
                'tournament_id' => $bballTourney->id,
                'round' => 1,
                'team_a_id' => $teams['Lakers']->id,
                'team_b_id' => $teams['Warriors']->id
            ],
            [
                'scheduled_at' => $now->copy()->subDays(3),
                'venue_id' => $venues['Main Gymnasium']->id,
                'status' => 'completed',
                'score_a' => 85,
                'score_b' => 78,
                'winner_id' => $teams['Lakers']->id,
            ]
        );

        $match2 = GameMatch::updateOrCreate(
            [
                'tournament_id' => $bballTourney->id,
                'round' => 1,
                'team_a_id' => $teams['Celtics']->id,
                'team_b_id' => $teams['Bulls']->id
            ],
            [
                'scheduled_at' => $now->copy()->subDays(3),
                'venue_id' => $venues['Main Gymnasium']->id,
                'status' => 'completed',
                'score_a' => 92,
                'score_b' => 88,
                'winner_id' => $teams['Celtics']->id,
            ]
        );

        // Upcoming semifinal - Lakers vs Celtics
        $match3 = GameMatch::updateOrCreate(
            [
                'tournament_id' => $bballTourney->id,
                'round' => 2,
                'team_a_id' => $teams['Lakers']->id,
                'team_b_id' => $teams['Celtics']->id
            ],
            [
                'scheduled_at' => $now->copy()->addDays(2),
                'venue_id' => $venues['Main Gymnasium']->id,
                'status' => 'scheduled',
                'score_a' => null,
                'score_b' => null,
                'winner_id' => null,
            ]
        );

        // Dota 2 completed matches
        $match4 = GameMatch::updateOrCreate(
            [
                'tournament_id' => $dotaTourney->id,
                'round' => 1,
                'team_a_id' => $teams['Team Secret']->id,
                'team_b_id' => $teams['Fnatic']->id
            ],
            [
                'scheduled_at' => $now->copy()->subDays(25),
                'venue_id' => $venues['Online Platform']->id,
                'status' => 'completed',
                'score_a' => 2,
                'score_b' => 0,
                'winner_id' => $teams['Team Secret']->id,
            ]
        );

        $match5 = GameMatch::updateOrCreate(
            [
                'tournament_id' => $dotaTourney->id,
                'round' => 1,
                'team_a_id' => $teams['Evil Geniuses']->id,
                'team_b_id' => $teams['OG']->id
            ],
            [
                'scheduled_at' => $now->copy()->subDays(25),
                'venue_id' => $venues['Online Platform']->id,
                'status' => 'completed',
                'score_a' => 2,
                'score_b' => 1,
                'winner_id' => $teams['Evil Geniuses']->id,
            ]
        );

        // Dota 2 Finals
        $match6 = GameMatch::updateOrCreate(
            [
                'tournament_id' => $dotaTourney->id,
                'round' => 2,
                'team_a_id' => $teams['Team Secret']->id,
                'team_b_id' => $teams['Evil Geniuses']->id
            ],
            [
                'scheduled_at' => $now->copy()->subDays(20),
                'venue_id' => $venues['Online Platform']->id,
                'status' => 'completed',
                'score_a' => 3,
                'score_b' => 1,
                'winner_id' => $teams['Team Secret']->id,
            ]
        );

        // Valorant ongoing matches
        $match7 = GameMatch::updateOrCreate(
            [
                'tournament_id' => $valTourney->id,
                'round' => 1,
                'team_a_id' => $teams['Sentinels']->id,
                'team_b_id' => $teams['100 Thieves']->id
            ],
            [
                'scheduled_at' => $now->copy()->addDay(),
                'venue_id' => $venues['Gaming Arena']->id,
                'status' => 'scheduled',
                'score_a' => null,
                'score_b' => null,
                'winner_id' => null,
            ]
        );

        $this->command->info('Database seeded successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('  Admin: admin@sports.test / password');
        $this->command->info('  Manager: manager@sports.test / password');
        $this->command->info('  Spectator: spectator@sports.test / password');
    }
}
