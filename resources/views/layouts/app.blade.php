<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", "STMS 2026")</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@400;500;600;700&family=Fira+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --cp: #7C3AED; --cp-h: #6D28D9; --cp-l: #EDE9FE;
            --cs: #A78BFA; --cta: #F97316; --cta-h: #EA6C0A;
            --bg: #FAF5FF; --text: #1E1B4B; --muted: #6B7280;
            --border: #DDD6FE; --surface: #FFFFFF;
            --ok: #059669; --err: #DC2626; --warn: #D97706; --info: #2563EB;
            --sh-sm: 0 1px 2px rgba(0,0,0,.05);
            --sh-md: 0 4px 6px rgba(0,0,0,.07),0 2px 4px rgba(0,0,0,.05);
            --sh-lg: 0 10px 15px rgba(0,0,0,.08),0 4px 6px rgba(0,0,0,.05);
            --r: 10px; --r-sm: 6px; --r-lg: 14px;
            --tr: all 200ms ease;
        }
        *{box-sizing:border-box;}
        body{font-family:"Fira Sans",system-ui,sans-serif;background:var(--bg);color:var(--text);min-height:100vh;display:flex;flex-direction:column;}
        h1,h2,h3,h4,h5,h6,.font-heading{font-family:"Fira Code",monospace;font-weight:600;color:var(--text);}

        /* NAVBAR */
        .navbar{background:var(--cp);padding:.7rem 0;box-shadow:0 2px 8px rgba(124,58,237,.25);position:sticky;top:0;z-index:1030;}
        .navbar-brand{font-family:"Fira Code",monospace;font-weight:700;font-size:1.1rem;color:#fff!important;letter-spacing:-.3px;display:flex;align-items:center;gap:.5rem;cursor:pointer;}
        .brand-icon{width:30px;height:30px;background:var(--cta);border-radius:var(--r-sm);display:flex;align-items:center;justify-content:center;}
        .nav-link{color:rgba(255,255,255,.75)!important;font-size:.85rem;font-weight:500;padding:.4rem .7rem!important;border-radius:var(--r-sm);transition:var(--tr);display:flex;align-items:center;gap:.3rem;cursor:pointer;}
        .nav-link:hover{color:#fff!important;background:rgba(255,255,255,.12);}
        .nav-link.active{color:#fff!important;background:rgba(255,255,255,.18);font-weight:600;}
        .navbar-toggler{border:1px solid rgba(255,255,255,.3);padding:.3rem .55rem;cursor:pointer;}
        .navbar-toggler-icon{filter:invert(1);width:1em;height:1em;}
        .nav-avatar{width:28px;height:28px;background:var(--cta);color:#fff;border-radius:50%;font-size:.72rem;font-weight:700;display:flex;align-items:center;justify-content:center;}
        .dropdown-menu{border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--sh-lg);padding:.5rem;min-width:200px;}
        .dropdown-item{border-radius:var(--r-sm);font-size:.85rem;padding:.45rem .75rem;color:var(--text);font-weight:500;transition:var(--tr);cursor:pointer;}
        .dropdown-item:hover{background:var(--cp-l);color:var(--cp);}
        .dropdown-item.text-danger:hover{background:#FEF2F2;color:var(--err);}

        /* MAIN */
        main{flex:1;padding:1.75rem 0 3rem;}

        /* CARDS */
        .card{border:1px solid var(--border);border-radius:var(--r-lg);box-shadow:var(--sh-sm);background:var(--surface);transition:var(--tr);}
        .card:hover{box-shadow:var(--sh-md);}
        .card-hover:hover{box-shadow:var(--sh-lg);transform:translateY(-2px);cursor:pointer;}
        .card-header{background:transparent;border-bottom:1px solid var(--border);padding:.9rem 1.25rem;border-radius:var(--r-lg) var(--r-lg) 0 0!important;}
        .card-body{padding:1.25rem;}

        /* STAT CARDS */
        .stat-card{border-radius:var(--r-lg);padding:1.25rem;border:none;position:relative;overflow:hidden;cursor:pointer;transition:var(--tr);}
        .stat-card:hover{transform:translateY(-2px);box-shadow:var(--sh-lg);}
        .stat-card::after{content:"";position:absolute;right:-12px;top:-12px;width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,.12);}
        .stat-card .stat-icon{font-size:1.5rem;opacity:.9;}
        .stat-card .stat-num{font-family:"Fira Code",monospace;font-size:2rem;font-weight:700;line-height:1.1;color:#fff;}
        .stat-card .stat-lbl{font-size:.75rem;font-weight:600;color:rgba(255,255,255,.8);text-transform:uppercase;letter-spacing:.6px;}
        .stat-purple{background:linear-gradient(135deg,#7C3AED,#A78BFA);}
        .stat-orange{background:linear-gradient(135deg,#EA580C,#F97316);}
        .stat-green{background:linear-gradient(135deg,#059669,#10B981);}
        .stat-blue{background:linear-gradient(135deg,#1D4ED8,#3B82F6);}
        .stat-navy{background:linear-gradient(135deg,#1E1B4B,#312E81);}
        .stat-gold{background:linear-gradient(135deg,#D97706,#F59E0B);}

        /* BUTTONS */
        .btn{font-family:"Fira Sans",sans-serif;font-weight:600;font-size:.875rem;border-radius:var(--r-sm);padding:.5rem 1rem;transition:var(--tr);display:inline-flex;align-items:center;gap:.35rem;cursor:pointer;}
        .btn:focus-visible{outline:2px solid var(--cp);outline-offset:2px;}
        .btn-primary{background:var(--cta);border-color:var(--cta);color:#fff;}
        .btn-primary:hover{background:var(--cta-h);border-color:var(--cta-h);transform:translateY(-1px);}
        .btn-purple{background:var(--cp);border-color:var(--cp);color:#fff;}
        .btn-purple:hover{background:var(--cp-h);border-color:var(--cp-h);transform:translateY(-1px);}
        .btn-gold{background:#F59E0B;border-color:#F59E0B;color:#1E1B4B;}
        .btn-gold:hover{background:#D97706;border-color:#D97706;color:#1E1B4B;}
        .btn-success{background:var(--ok);border-color:var(--ok);color:#fff;}
        .btn-success:hover{background:#047857;border-color:#047857;}
        .btn-danger{background:var(--err);border-color:var(--err);color:#fff;}
        .btn-outline-primary{border-color:var(--cp);color:var(--cp);background:transparent;}
        .btn-outline-primary:hover{background:var(--cp);color:#fff;}
        .btn-outline-secondary{border-color:var(--border);color:var(--muted);background:transparent;}
        .btn-outline-secondary:hover{background:var(--cp-l);color:var(--cp);border-color:var(--cs);}
        .btn-outline-danger{border-color:#FCA5A5;color:var(--err);background:transparent;}
        .btn-outline-danger:hover{background:#FEF2F2;}
        .btn-sm{font-size:.8rem;padding:.35rem .75rem;}
        .btn-lg{font-size:1rem;padding:.7rem 1.5rem;border-radius:var(--r);}
        .btn-icon{padding:.35rem .5rem;}

        /* BADGES */
        .badge{font-family:"Fira Sans",sans-serif;font-size:.7rem;font-weight:700;padding:.3em .65em;border-radius:5px;letter-spacing:.2px;}
        .badge-upcoming{background:#EDE9FE;color:#5B21B6;}
        .badge-ongoing{background:#D1FAE5;color:#065F46;}
        .badge-completed{background:#F3F4F6;color:#374151;}
        .badge-cancelled{background:#FEE2E2;color:#991B1B;}
        .badge-approved{background:#D1FAE5;color:#065F46;}
        .badge-pending{background:#FEF3C7;color:#92400E;}
        .badge-rejected{background:#FEE2E2;color:#991B1B;}
        .badge-sports{background:#DBEAFE;color:#1D4ED8;}
        .badge-esports{background:#EDE9FE;color:#5B21B6;}
        .badge-active{background:#D1FAE5;color:#065F46;}
        .badge-inactive{background:#F3F4F6;color:#374151;}
        .badge-admin{background:#FEE2E2;color:#991B1B;}
        .badge-team_manager{background:#D1FAE5;color:#065F46;}
        .badge-spectator{background:#F3F4F6;color:#374151;}

        /* TABLES */
        .table{font-size:.875rem;}
        .table thead th{background:var(--cp-l);font-family:"Fira Code",monospace;font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.6px;color:var(--cp);border-bottom:2px solid var(--border);padding:.75rem 1rem;white-space:nowrap;}
        .table tbody td{padding:.85rem 1rem;vertical-align:middle;border-color:#F3F0FF;}
        .table tbody tr{transition:background 150ms ease;}
        .table tbody tr:hover{background:#F5F3FF;}

        /* FORMS */
        .form-label{font-size:.82rem;font-weight:600;color:var(--text);margin-bottom:.35rem;}
        .form-control,.form-select{border:1.5px solid var(--border);border-radius:var(--r-sm);font-family:"Fira Sans",sans-serif;font-size:.875rem;padding:.55rem .85rem;color:var(--text);transition:border-color 200ms ease,box-shadow 200ms ease;}
        .form-control:focus,.form-select:focus{border-color:var(--cp);box-shadow:0 0 0 3px rgba(124,58,237,.15);outline:none;}
        .form-control::placeholder{color:#9CA3AF;}
        .input-group-text{background:var(--cp-l);border:1.5px solid var(--border);color:var(--cp);font-size:.875rem;}

        /* ALERTS */
        .alert{border:none;border-radius:var(--r-sm);font-size:.875rem;padding:.85rem 1rem;}
        .alert-success{background:#D1FAE5;color:#065F46;}
        .alert-danger{background:#FEE2E2;color:#991B1B;}
        .alert-info{background:#EDE9FE;color:#5B21B6;}
        .alert-warning{background:#FEF3C7;color:#92400E;}
        .alert-secondary{background:#F3F4F6;color:#374151;}

        /* PAGE TITLE */
        .page-title{font-family:"Fira Code",monospace;font-size:1.5rem;font-weight:700;color:var(--text);letter-spacing:-.3px;margin:0;}
        .section-label{font-family:"Fira Code",monospace;font-size:.68rem;font-weight:600;text-transform:uppercase;letter-spacing:.8px;color:var(--cp);margin-bottom:.5rem;}

        /* MATCH CARD */
        .match-card{border:1.5px solid var(--border);border-radius:var(--r);padding:.75rem 1rem;background:var(--surface);transition:var(--tr);cursor:pointer;}
        .match-card:hover{border-color:var(--cs);background:#F5F3FF;}
        .match-card.ongoing{border-color:var(--ok);background:#F0FDF4;}

        /* TOURNAMENT CARD */
        .tournament-card{border:1.5px solid var(--border);border-radius:var(--r-lg);background:var(--surface);overflow:hidden;transition:var(--tr);cursor:pointer;}
        .tournament-card:hover{box-shadow:var(--sh-lg);transform:translateY(-3px);border-color:var(--cs);}
        .tournament-card .card-accent{height:4px;}
        .accent-upcoming{background:var(--cp);}
        .accent-ongoing{background:var(--ok);}
        .accent-completed{background:var(--muted);}
        .accent-cancelled{background:var(--err);}

        /* SPORT CARD */
        .sport-card{border:1.5px solid var(--border);border-radius:var(--r-lg);background:var(--surface);padding:1.25rem;transition:var(--tr);cursor:pointer;}
        .sport-card:hover{box-shadow:var(--sh-md);transform:translateY(-2px);border-color:var(--cs);}
        .sport-icon{width:48px;height:48px;border-radius:var(--r);display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:.75rem;}

        /* EMPTY STATE */
        .empty-state{text-align:center;padding:3rem 1rem;color:var(--muted);}
        .empty-state i{font-size:3rem;opacity:.3;display:block;margin-bottom:1rem;color:var(--cp);}
        .empty-state p{font-size:.9rem;margin:0;}

        /* FOOTER */
        footer{background:var(--text);color:rgba(255,255,255,.5);font-size:.8rem;padding:1.25rem 0;text-align:center;}

        /* QUICK ACTION */
        .quick-action{display:flex;align-items:center;gap:.75rem;padding:.75rem 1rem;border:1.5px solid var(--border);border-radius:var(--r);background:var(--surface);color:var(--text);text-decoration:none;font-weight:600;font-size:.875rem;transition:var(--tr);cursor:pointer;}
        .quick-action:hover{border-color:var(--cp);background:var(--cp-l);color:var(--cp);}
        .quick-action .qa-icon{width:36px;height:36px;border-radius:var(--r-sm);display:flex;align-items:center;justify-content:center;font-size:1rem;flex-shrink:0;}

        /* BREADCRUMB */
        .breadcrumb{font-size:.8rem;margin-bottom:0;}
        .breadcrumb-item a{color:var(--cp);text-decoration:none;transition:var(--tr);}
        .breadcrumb-item a:hover{color:var(--cp-h);}
        .breadcrumb-item.active{color:var(--text);font-weight:600;}
        .breadcrumb-item+.breadcrumb-item::before{color:var(--cs);}

        /* PASSWORD TOGGLE */
        .pw-toggle{cursor:pointer;background:var(--cp-l);border:1.5px solid var(--border);border-left:none;color:var(--cp);padding:0 .75rem;display:flex;align-items:center;border-radius:0 var(--r-sm) var(--r-sm) 0;transition:var(--tr);}
        .pw-toggle:hover{background:var(--cp);color:#fff;}

        /* REDUCED MOTION */
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important;animation:none!important;}}

        /* RESPONSIVE */
        @media(max-width:768px){
            main{padding:1.25rem 0 2rem;}
            .page-title{font-size:1.25rem;}
            .stat-card{padding:1rem;}
            .stat-card .stat-num{font-size:1.6rem;}
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-md">
    <div class="container">
        <a class="navbar-brand" href="{{ route("home") }}">
            <span class="brand-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="white" width="16" height="16"><path fill-rule="evenodd" d="M5.166 2.621v.858c-1.035.148-2.059.33-3.071.543a.75.75 0 0 0-.584.859 6.753 6.753 0 0 0 6.138 5.6 6.73 6.73 0 0 0 2.743 1.346A6.707 6.707 0 0 1 9.279 15H8.54c-1.036 0-1.875.84-1.875 1.875V19.5h-.75a2.25 2.25 0 0 0-2.25 2.25c0 .414.336.75.75.75h15a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-2.25-2.25h-.75v-2.625c0-1.036-.84-1.875-1.875-1.875h-.739a6.706 6.706 0 0 1-1.112-3.173 6.73 6.73 0 0 0 2.743-1.347 6.753 6.753 0 0 0 6.139-5.6.75.75 0 0 0-.585-.858 47.077 47.077 0 0 0-3.07-.543V2.62a.75.75 0 0 0-.658-.744 49.798 49.798 0 0 0-6.093-.377c-2.063 0-4.096.128-6.093.377a.75.75 0 0 0-.657.744Zm0 2.629c0 1.196.312 2.32.857 3.294A5.266 5.266 0 0 1 3.16 5.337a45.6 45.6 0 0 1 2.006-.343v.256Zm13.5 0v-.256c.674.1 1.343.214 2.006.343a5.265 5.265 0 0 1-2.863 3.207 6.72 6.72 0 0 0 .857-3.294Z" clip-rule="evenodd"/></svg>
            </span>
            <span>STMS</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-md-center gap-1 mt-2 mt-md-0">
                @auth
                @php $u = auth()->user(); @endphp
                @if($u->isAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("dashboard") ? "active" : "" }}" href="{{ route("dashboard") }}">
                        <i class="bi bi-grid-fill"></i> Dashboard
                    </a>
                </li>
                @endif
                @if($u->isTeamManager())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("manager.*") ? "active" : "" }}" href="{{ route("manager.dashboard") }}">
                        <i class="bi bi-grid-fill"></i> My Dashboard
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("matches.*") ? "active" : "" }}" href="{{ route("matches.index") }}">
                        <i class="bi bi-calendar-event"></i> Matches
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("tournaments.*") ? "active" : "" }}" href="{{ route("tournaments.index") }}">
                        <i class="bi bi-trophy-fill"></i> Tournaments
                    </a>
                </li>
                @if($u->isAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("teams.*") ? "active" : "" }}" href="{{ route("teams.index") }}">
                        <i class="bi bi-people-fill"></i> Teams
                    </a>
                </li>
                @endif
                @if($u->isTeamManager())
                    @if($u->team())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs("teams.players") ? "active" : "" }}" href="{{ route('teams.players', $u->team()) }}">
                            <i class="bi bi-people-fill"></i> Players
                        </a>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs("manager.team.create") ? "active" : "" }}" href="{{ route('manager.team.create') }}">
                            <i class="bi bi-plus-circle-fill"></i> Create Team
                        </a>
                    </li>
                    @endif
                @endif
                @if($u->isAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("sports.*") ? "active" : "" }}" href="{{ route("sports.index") }}">
                        <i class="bi bi-controller"></i> Sports
                    </a>
                </li>
                @endif
                @if($u->isAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("venues.*") ? "active" : "" }}" href="{{ route("venues.index") }}">
                        <i class="bi bi-geo-alt-fill"></i> Venues
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("users.*") ? "active" : "" }}" href="{{ route("users.index") }}">
                        <i class="bi bi-person-gear"></i> Users
                    </a>
                </li>
                @endif
                <li class="nav-item dropdown ms-md-2">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                        <span class="nav-avatar">{{ strtoupper(substr($u->name,0,1)) }}</span>
                        <span class="d-none d-lg-inline" style="color:rgba(255,255,255,.85);font-size:.85rem;">{{ $u->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2" style="border-bottom:1px solid var(--border);">
                            <div class="fw-bold" style="font-size:.85rem;color:var(--text);">{{ $u->name }}</div>
                            <div style="font-size:.75rem;color:var(--muted);">{{ $u->email }}</div>
                            <span class="badge badge-{{ $u->role }} mt-1">{{ ucfirst(str_replace("_"," ",$u->role)) }}</span>
                        </li>
                        <li class="mt-1">
                            <form method="POST" action="{{ route("logout") }}">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs("login") ? "active" : "" }}" href="{{ route("login") }}">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </a>
                </li>
                <li class="nav-item ms-1">
                    <a href="{{ route("register") }}" class="btn btn-gold btn-sm"><i class="bi bi-person-plus"></i> Register</a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    <div class="container">
        @if(session("success"))
        <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-check-circle-fill flex-shrink-0"></i>
            <span>{{ session("success") }}</span>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1"></i>
                <ul class="mb-0 ps-2">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @yield("content")
    </div>
</main>

<footer>
    <div class="container">
        &copy; {{ date("Y") }} &nbsp;&middot;&nbsp; STMS &nbsp;&middot;&nbsp; Sports &amp; Esports Tournament Management
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePw(inputId,iconId){
    const i=document.getElementById(inputId),ic=document.getElementById(iconId);
    if(i.type==="password"){i.type="text";ic.className="bi bi-eye-slash";}
    else{i.type="password";ic.className="bi bi-eye";}
}
</script>
</body>
</html>
