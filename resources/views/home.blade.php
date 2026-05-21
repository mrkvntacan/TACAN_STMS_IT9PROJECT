@extends('layouts.home')
@section('title','STMS — School Sports & Esports')
@section('content')

{{-- ══════════════════════════════════════════════════════════
     HERO — true 100vh fullscreen
══════════════════════════════════════════════════════════ --}}
<section class="hero">

    {{-- Background layers --}}
    <div class="hero-bg"></div>
    <div class="hero-fade"></div>

    {{-- Content --}}
    <div class="hero-inner">
        <div class="container">
            <div class="row align-items-center" style="min-height:100vh;padding-top:80px;">

                {{-- ── Left: Text ── --}}
                <div class="col-lg-6 py-5">

                    <div class="hero-pill">
                        <span class="dot"></span>
                        STMS 2026
                    </div>

                    <h1 class="hero-h1">
                        Where<br>
                        <span class="gold-text">Champions</span><br>
                        Are Made
                    </h1>

                    <p class="hero-sub">
                        The complete tournament management platform for — Sports, Esports, Brackets, Standings, and More.
                    </p>

                    <div class="d-flex gap-3 flex-wrap">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-cta-gold">
                                <i class="bi bi-grid-fill"></i> Go to Dashboard
                            </a>
                            <a href="{{ route('tournaments.index') }}" class="btn-cta-ghost">
                                <i class="bi bi-trophy"></i> View Tournaments
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn-cta-gold">
                                <i class="bi bi-person-plus-fill"></i> Get Started
                            </a>
                            <a href="{{ route('login') }}" class="btn-cta-ghost">
                                <i class="bi bi-box-arrow-in-right"></i> Sign In
                            </a>
                        @endauth
                    </div>

                    <div class="hero-stats">
                        <div class="hero-stat"><div class="num">3</div><div class="lbl">User Roles</div></div>
                        <div class="stat-sep"></div>
                        <div class="hero-stat"><div class="num">9+</div><div class="lbl">Sports & Esports</div></div>
                        <div class="stat-sep"></div>
                        <div class="hero-stat"><div class="num">3</div><div class="lbl">Bracket Formats</div></div>
                        <div class="stat-sep"></div>
                        <div class="hero-stat"><div class="num">∞</div><div class="lbl">Tournaments</div></div>
                    </div>
                </div>

                {{-- ── Right: SVG Illustration ── --}}
                <div class="col-lg-6 hero-svg-wrap py-5">
                    <svg viewBox="0 0 580 560" xmlns="http://www.w3.org/2000/svg"
                         style="width:100%;max-width:580px;overflow:visible;">
                        <defs>
                            <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%"   stop-color="#fde68a"/>
                                <stop offset="35%"  stop-color="#f59e0b"/>
                                <stop offset="70%"  stop-color="#d97706"/>
                                <stop offset="100%" stop-color="#92400e"/>
                            </linearGradient>
                            <linearGradient id="trophySheen" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%"   stop-color="#92400e"/>
                                <stop offset="28%"  stop-color="#f59e0b"/>
                                <stop offset="52%"  stop-color="#fde68a"/>
                                <stop offset="76%"  stop-color="#f59e0b"/>
                                <stop offset="100%" stop-color="#78350f"/>
                            </linearGradient>
                            <radialGradient id="ballGrad" cx="33%" cy="28%" r="68%">
                                <stop offset="0%"   stop-color="#ffffff" stop-opacity=".97"/>
                                <stop offset="45%"  stop-color="#e2e8f0"/>
                                <stop offset="100%" stop-color="#94a3b8"/>
                            </radialGradient>
                            <filter id="dropShadow">
                                <feDropShadow dx="0" dy="14" stdDeviation="18" flood-color="#000" flood-opacity=".45"/>
                            </filter>
                            <filter id="glowFilter" x="-40%" y="-40%" width="180%" height="180%">
                                <feGaussianBlur stdDeviation="12" result="blur"/>
                                <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                            </filter>
                            <clipPath id="ballClip">
                                <circle cx="410" cy="360" r="92"/>
                            </clipPath>
                        </defs>

                        {{-- Background glow orbs --}}
                        <ellipse cx="260" cy="250" rx="210" ry="190"
                                 fill="rgba(245,158,11,.055)"
                                 style="animation:glow-pulse 4s ease-in-out infinite;"/>
                        <ellipse cx="410" cy="360" rx="120" ry="108"
                                 fill="rgba(59,130,246,.065)"
                                 style="animation:glow-pulse 3.2s ease-in-out infinite .6s;"/>

                        {{-- Decorative orbit rings --}}
                        <circle cx="255" cy="240" r="162" fill="none"
                                stroke="rgba(245,158,11,.07)" stroke-width="1.5"
                                stroke-dasharray="9 7"/>
                        <circle cx="255" cy="240" r="196" fill="none"
                                stroke="rgba(245,158,11,.035)" stroke-width="1"
                                stroke-dasharray="4 12"/>

                        {{-- ══ TROPHY ══ --}}
                        <g class="float-slow" style="transform-origin:255px 240px;">
                            <g filter="url(#dropShadow)">
                                {{-- Base plate --}}
                                <rect x="182" y="388" width="146" height="15" rx="7.5" fill="url(#goldGrad)"/>
                                <rect x="194" y="403" width="122" height="9"  rx="4.5" fill="#92400e" opacity=".55"/>
                                {{-- Stem --}}
                                <rect x="228" y="344" width="54" height="48" rx="5" fill="url(#trophySheen)"/>
                                <rect x="233" y="348" width="16" height="40" rx="4" fill="rgba(255,255,255,.18)"/>
                                {{-- Cup body --}}
                                <path d="M158 128 Q150 205 180 264 Q208 308 255 320 Q302 308 330 264 Q360 205 352 128 Z"
                                      fill="url(#trophySheen)"/>
                                {{-- Inner shadow --}}
                                <path d="M170 140 Q163 205 190 256 Q215 294 255 306 Q295 294 320 256 Q347 205 340 140 Z"
                                      fill="rgba(0,0,0,.14)"/>
                                {{-- Left sheen --}}
                                <path d="M170 140 Q163 200 185 248 Q202 278 224 292 Q202 268 190 226 Q178 188 182 148 Z"
                                      fill="rgba(255,255,255,.2)"/>
                                {{-- Top rim highlight --}}
                                <ellipse cx="255" cy="130" rx="97" ry="13" fill="rgba(255,255,255,.13)"/>
                                {{-- Rim --}}
                                <rect x="150" y="116" width="210" height="24" rx="12" fill="url(#goldGrad)"/>
                                <rect x="158" y="118" width="90"  height="9"  rx="4.5" fill="rgba(255,255,255,.28)"/>
                                {{-- Left handle --}}
                                <path d="M158 143 Q108 154 106 198 Q104 242 150 257"
                                      fill="none" stroke="url(#goldGrad)" stroke-width="20" stroke-linecap="round"/>
                                <path d="M158 143 Q108 154 106 198 Q104 242 150 257"
                                      fill="none" stroke="rgba(255,255,255,.18)" stroke-width="7" stroke-linecap="round"/>
                                {{-- Right handle --}}
                                <path d="M352 143 Q402 154 404 198 Q406 242 360 257"
                                      fill="none" stroke="url(#goldGrad)" stroke-width="20" stroke-linecap="round"/>
                                <path d="M352 143 Q402 154 404 198 Q406 242 360 257"
                                      fill="none" stroke="rgba(255,255,255,.18)" stroke-width="7" stroke-linecap="round"/>
                                {{-- Star --}}
                                <text x="255" y="258" text-anchor="middle" font-size="58"
                                      fill="rgba(255,255,255,.22)" font-family="serif">★</text>
                                <text x="255" y="256" text-anchor="middle" font-size="40"
                                      fill="rgba(255,255,255,.52)" font-family="serif">★</text>
                                {{-- Engraving --}}
                                <line x1="205" y1="210" x2="305" y2="210" stroke="rgba(255,255,255,.11)" stroke-width="1.5"/>
                                <line x1="210" y1="226" x2="300" y2="226" stroke="rgba(255,255,255,.07)" stroke-width="1"/>
                            </g>
                            {{-- Trophy glow halo --}}
                            <ellipse cx="255" cy="328" rx="88" ry="13"
                                     fill="rgba(245,158,11,.22)"
                                     style="animation:glow-pulse 3s ease-in-out infinite;"/>
                        </g>

                        {{-- ══ SOCCER BALL ══ --}}
                        <g class="float-med" style="transform-origin:410px 360px;">
                            {{-- Ground shadow --}}
                            <ellipse cx="410" cy="468" rx="74" ry="13" fill="rgba(0,0,0,.32)"/>
                            {{-- Ball --}}
                            <circle cx="410" cy="360" r="92" fill="url(#ballGrad)" filter="url(#dropShadow)"/>
                            {{-- Pentagon patches --}}
                            <g clip-path="url(#ballClip)" fill="#1e293b" opacity=".72">
                                <polygon points="410,312 436,330 427,360 393,360 384,330"/>
                                <polygon points="410,268 433,285 436,312 410,312 384,312 387,285"/>
                                <polygon points="452,278 473,300 468,330 442,338 436,312 433,285"/>
                                <polygon points="478,322 494,350 483,380 457,384 442,360 468,330"/>
                                <polygon points="468,392 478,422 454,440 428,429 427,400 457,384"/>
                                <polygon points="427,400 429,429 410,442 391,429 393,400 410,400"/>
                                <polygon points="393,400 391,429 366,440 342,422 352,392 383,384"/>
                                <polygon points="342,322 363,330 378,360 363,384 337,380 322,350"/>
                                <polygon points="368,278 387,285 384,312 358,338 332,330 352,300"/>
                            </g>
                            {{-- Specular highlight --}}
                            <ellipse cx="380" cy="326" rx="30" ry="21"
                                     fill="rgba(255,255,255,.52)" transform="rotate(-22,380,326)"/>
                            <ellipse cx="372" cy="319" rx="13" ry="9"
                                     fill="rgba(255,255,255,.78)" transform="rotate(-22,372,319)"/>
                            {{-- Rim light --}}
                            <circle cx="410" cy="360" r="92" fill="none"
                                    stroke="rgba(255,255,255,.1)" stroke-width="2"/>
                        </g>

                        {{-- ══ ACCENT ELEMENTS ══ --}}
                        {{-- Star badge top-right --}}
                        <g class="float-fast" style="transform-origin:478px 112px;">
                            <circle cx="478" cy="112" r="24" fill="rgba(245,158,11,.11)"
                                    stroke="rgba(245,158,11,.28)" stroke-width="1"/>
                            <text x="478" y="120" text-anchor="middle" font-size="20" fill="#f59e0b">★</text>
                        </g>
                        {{-- Trophy badge top-left --}}
                        <g class="float-fast" style="transform-origin:102px 168px;animation-delay:.9s;">
                            <circle cx="102" cy="168" r="20" fill="rgba(245,158,11,.09)"
                                    stroke="rgba(245,158,11,.22)" stroke-width="1"/>
                            <text x="102" y="176" text-anchor="middle" font-size="15" fill="#fbbf24">🏆</text>
                        </g>
                        {{-- Medal badge bottom-left --}}
                        <g class="float-med" style="transform-origin:96px 408px;animation-delay:1.3s;">
                            <circle cx="96" cy="408" r="28" fill="rgba(59,130,246,.09)"
                                    stroke="rgba(59,130,246,.2)" stroke-width="1"/>
                            <text x="96" y="417" text-anchor="middle" font-size="22" fill="#60a5fa">🥇</text>
                        </g>
                        {{-- Sparkle dots --}}
                        <g fill="#f59e0b" opacity=".55">
                            <circle cx="128" cy="96"  r="3.5"/>
                            <circle cx="500" cy="210" r="2.5"/>
                            <circle cx="520" cy="440" r="2"/>
                            <circle cx="78"  cy="310" r="2.5"/>
                            <circle cx="460" cy="480" r="3"/>
                            <circle cx="155" cy="468" r="2"/>
                            <circle cx="530" cy="155" r="1.5"/>
                            <circle cx="88"  cy="200" r="1.5"/>
                        </g>
                        <g fill="rgba(255,255,255,.25)">
                            <circle cx="142" cy="355" r="2"/>
                            <circle cx="508" cy="320" r="2.5"/>
                            <circle cx="365" cy="78"  r="1.5"/>
                            <circle cx="108" cy="248" r="1.5"/>
                        </g>
                        {{-- Horizontal light streak --}}
                        <rect x="60" y="220" width="460" height="90"
                              fill="rgba(245,158,11,.025)" rx="45"/>
                    </svg>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════════════
     BELOW HERO — light background
══════════════════════════════════════════════════════════ --}}
<div class="below-hero">
    <div class="container py-5">

        {{-- Section heading --}}
        <div class="text-center mb-5">
            <p style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.9px;color:var(--slate);">
                Everything you need
            </p>
            <h2 style="font-size:1.85rem;font-weight:800;color:var(--navy);letter-spacing:-.4px;">
                One for ALL for ONE 
            </h2>
        </div>

        {{-- Feature cards --}}
        <div class="row g-4 mb-5">
            @foreach([
                ['🏆','#fef3c7','Tournaments','Create single elimination, round robin, or double elimination brackets in seconds.'],
                ['👥','#d1fae5','Team Management','Register teams, assign coaches and managers, manage full player rosters.'],
                ['📊','#dbeafe','Live Standings','Standings auto-calculate after every match result — no manual updates needed.'],
                ['📅','#ede9fe','Match Scheduling','Schedule matches with venues, dates, and times. Automatic bracket generation.'],
                ['🎮','#fce7f3','Sports & Esports','Supports both traditional sports and esports like Valorant, Dota 2, and more.'],
                ['🔐','#f0fdf4','Role-Based Access','Admin, Team Manager, and Spectator roles with distinct permissions.'],
            ] as [$emoji,$bg,$title,$desc])
            <div class="col-md-4 col-sm-6">
                <div class="feature-card">
                    <div class="feature-icon" style="background:{{ $bg }};">{{ $emoji }}</div>
                    <h6 class="fw-bold mb-2" style="color:var(--navy);">{{ $title }}</h6>
                    <p class="mb-0" style="font-size:.875rem;line-height:1.6;color:var(--slate);">{{ $desc }}</p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- CTA banner --}}
        @guest
        <div class="rounded-4 p-5 text-center"
             style="background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%);position:relative;overflow:hidden;">
            <div style="position:absolute;inset:0;background:radial-gradient(ellipse 65% 80% at 50% 50%,rgba(245,158,11,.09),transparent);pointer-events:none;"></div>
            <div style="position:relative;z-index:1;">
                <div style="font-size:2.5rem;margin-bottom:.75rem;">🏆</div>
                <h3 style="font-weight:800;color:#fff;letter-spacing:-.4px;margin-bottom:.5rem;">
                    Ready to run your tournament?
                </h3>
                <p style="color:rgba(255,255,255,.55);margin-bottom:1.75rem;font-size:.95rem;">
                    Create your account in seconds. No setup required.
                </p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('register') }}" class="btn-cta-gold">
                        <i class="bi bi-person-plus-fill"></i> Create Account
                    </a>
                    <a href="{{ route('login') }}" class="btn-cta-ghost">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </a>
                </div>
            </div>
        </div>
        @endguest

    </div>
</div>

@endsection
