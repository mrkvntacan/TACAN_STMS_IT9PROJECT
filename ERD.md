# Tournament Management System - ERD

```mermaid
erDiagram
    USER ||--o{ TEAM : "manages"
    USER ||--o{ TOURNAMENT : "organizes"
    USER }o--|| SPORT : "specializes_in"
    
    SPORT ||--o{ TEAM : "has"
    SPORT ||--o{ TOURNAMENT : "hosts"
    
    TEAM ||--o{ PLAYER : "has"
    TEAM }o--|| VENUE : ""
    TEAM }o--o{ TOURNAMENT : "participates_in"
    
    TOURNAMENT ||--o{ GAMEMATCH : "contains"
    TOURNAMENT }o--|| PRIZE : "champion_prize"
    TOURNAMENT }o--|| PRIZE : "first_runner_up_prize"
    TOURNAMENT }o--|| PRIZE : "second_runner_up_prize"
    TOURNAMENT }o--|| PRIZE : "third_runner_up_prize"
    TOURNAMENT }o--|| PRIZE : "consolation_prize"
    
    GAMEMATCH }o--|| TEAM : "team_a"
    GAMEMATCH }o--|| TEAM : "team_b"
    GAMEMATCH }o--|| TEAM : "winner"
    GAMEMATCH }o--|| VENUE : "plays_at"
    
    VENUE ||--o{ GAMEMATCH : "hosts"
    
    USER {
        int id PK
        string name
        string email UK
        string password
        enum role "admin, team_manager, spectator"
        int sport_id FK
        timestamp created_at
        timestamp updated_at
    }
    
    SPORT {
        int id PK
        string name
        enum type "sports, esports"
        text description
        timestamp created_at
        timestamp updated_at
    }
    
    TEAM {
        int id PK
        int sport_id FK
        int manager_id FK
        string name
        string coach
        enum status
        text description
        timestamp created_at
        timestamp updated_at
    }
    
    PLAYER {
        int id PK
        int team_id FK
        string name
        string position
        int jersey_number
        enum status
        timestamp created_at
        timestamp updated_at
    }
    
    TOURNAMENT {
        int id PK
        int sport_id FK
        int organizer_id FK
        string name
        enum status
        date start_date
        date end_date
        int max_teams
        text description
        string bracket_type
        boolean has_quarterfinals
        boolean has_semifinals
        boolean has_finals
        boolean has_lower_bracket
        boolean has_upper_bracket
        int champion_prize_id FK
        int first_runner_up_prize_id FK
        int second_runner_up_prize_id FK
        int third_runner_up_prize_id FK
        int consolation_prize_id FK
        decimal prize_pool
        timestamp created_at
        timestamp updated_at
    }
    
    GAMEMATCH {
        int id PK
        int tournament_id FK
        int team_a_id FK
        int team_b_id FK
        int venue_id FK
        string round
        datetime scheduled_at
        int score_a
        int score_b
        int winner_id FK
        enum status
        text notes
        timestamp created_at
        timestamp updated_at
    }
    
    VENUE {
        int id PK
        string name
        string location
        int capacity
        timestamp created_at
        timestamp updated_at
    }
    
    PRIZE {
        int id PK
        string name
        text description
        enum type "cash, trophy, medal, other"
        decimal value
        string image
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }
    
    TEAM_TOURNAMENT {
        int team_id FK
        int tournament_id FK
        string status
        timestamp created_at
        timestamp updated_at
    }
```

## Key Relationships:

- **User → Team** (1:N): Managers create and manage teams
- **User → Tournament** (1:N): Organizers create tournaments
- **User → Sport** (N:1): Users specialize in one sport
- **Sport → Team** (1:N): Teams belong to a sport
- **Sport → Tournament** (1:N): Tournaments are for one sport
- **Team → Player** (1:N): Teams have many players
- **Team ↔ Tournament** (M:N): Pivot table `team_tournament` - teams participate in multiple tournaments
- **Tournament → GameMatch** (1:N): Tournaments contain multiple matches
- **Tournament → Prize** (N:1): Multiple prize relationships for different placements
- **GameMatch → Team** (N:1): Matches involve two teams (team_a, team_b) and a winner
- **GameMatch → Venue** (N:1): Matches are played at venues
- **Venue → GameMatch** (1:N): Venues host multiple matches
