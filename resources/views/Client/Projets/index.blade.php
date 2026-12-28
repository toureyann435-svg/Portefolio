{{-- ============================================================
     resources/views/Client/projects.blade.php
     Liste détaillée des projets du client.
     ============================================================ --}}
@extends('Client.sidebar')

@section('title', 'Mes projets — DevTeam')

@section('styles')
<style>
/* ============================================================
   PAGE HEADER
   ============================================================ */
.page-head{
  display:flex;
  align-items:flex-end;
  justify-content:space-between;
  gap:20px;
  flex-wrap:wrap;
  margin-bottom:24px;
}
.page-head-text{min-width:0}
.page-head-text .section-label{margin-bottom:10px}
.page-head-text h2{
  font-size:clamp(1.4rem,2.4vw,1.9rem);
  font-weight:800;
  letter-spacing:-.02em;
  line-height:1.2;
}
.page-head-text p{
  color:var(--muted);
  font-size:.92rem;
  margin-top:6px;
}

/* ============================================================
   MINI STATS (filtres rapides)
   ============================================================ */
.mini-stats{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:14px;
  margin-bottom:24px;
}

.mini-stat{
  display:flex;
  align-items:center;
  gap:14px;
  padding:16px 18px;
  border-radius:14px;
  background:var(--card);
  border:1px solid var(--border);
  transition:var(--trans);
  cursor:pointer;
  text-align:left;
}
.mini-stat:hover{
  border-color:rgba(108,92,231,.4);
  background:var(--card-hover);
  transform:translateY(-2px);
}
.mini-stat.active{
  border-color:rgba(108,92,231,.55);
  background:rgba(108,92,231,.08);
  box-shadow:0 0 0 1px rgba(108,92,231,.35);
}
.mini-stat-icon{
  width:42px;height:42px;
  border-radius:12px;
  display:grid;
  place-items:center;
  font-size:1rem;
  flex-shrink:0;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
}
.mini-stat:nth-child(2) .mini-stat-icon{
  background:linear-gradient(135deg,rgba(0,212,255,.22),rgba(46,204,113,.12));
  border-color:rgba(0,212,255,.28);
  color:#7ee5ff;
}
.mini-stat:nth-child(3) .mini-stat-icon{
  background:linear-gradient(135deg,rgba(255,193,7,.22),rgba(240,147,43,.14));
  border-color:rgba(255,193,7,.28);
  color:#ffd166;
}
.mini-stat:nth-child(4) .mini-stat-icon{
  background:linear-gradient(135deg,rgba(46,204,113,.22),rgba(0,212,255,.12));
  border-color:rgba(46,204,113,.28);
  color:#7ff0b0;
}
.mini-stat-body{min-width:0}
.mini-stat-label{
  display:block;
  font-size:.72rem;
  font-weight:600;
  letter-spacing:.08em;
  text-transform:uppercase;
  color:var(--muted);
  margin-bottom:2px;
}
.mini-stat-num{
  font-size:1.3rem;
  font-weight:800;
  line-height:1;
  color:var(--text);
}

/* ============================================================
   TOOLBAR (recherche + filtres)
   ============================================================ */
.projects-toolbar{
  display:flex;
  align-items:center;
  gap:14px;
  flex-wrap:wrap;
  margin-bottom:22px;
}

.search-box{
  position:relative;
  flex:1;
  min-width:220px;
}
.search-box i{
  position:absolute;
  left:14px;
  top:50%;
  transform:translateY(-50%);
  color:var(--muted);
  font-size:.9rem;
  pointer-events:none;
}
.search-box input{
  width:100%;
  padding:12px 16px 12px 40px;
  border-radius:12px;
  background:var(--card);
  border:1px solid var(--border);
  color:var(--text);
  font-size:.9rem;
  transition:var(--trans);
}
.search-box input::placeholder{color:#5c6880}
.search-box input:focus{
  border-color:var(--accent);
  background:rgba(108,92,231,.06);
  box-shadow:0 0 0 3px rgba(108,92,231,.15);
}

.filter-pills{
  display:flex;
  gap:8px;
  flex-wrap:wrap;
}
.filter-pill{
  display:inline-flex;
  align-items:center;
  gap:7px;
  padding:9px 16px;
  border-radius:100px;
  background:var(--card);
  border:1px solid var(--border);
  color:var(--muted);
  font-size:.84rem;
  font-weight:600;
  cursor:pointer;
  transition:var(--trans);
}
.filter-pill:hover{
  color:var(--text);
  border-color:rgba(108,92,231,.45);
}
.filter-pill.active{
  background:var(--grad);
  color:#fff;
  border-color:transparent;
  box-shadow:0 8px 20px rgba(108,92,231,.3);
}
.filter-pill .count{
  display:inline-block;
  font-size:.7rem;
  padding:2px 7px;
  border-radius:100px;
  background:rgba(255,255,255,.1);
  font-weight:700;
}
.filter-pill.active .count{
  background:rgba(255,255,255,.22);
}

/* ============================================================
   GRILLE PROJETS
   ============================================================ */
.projects-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(380px,1fr));
  gap:22px;
}

.project-card{
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  padding:24px;
  display:flex;
  flex-direction:column;
  gap:18px;
  transition:var(--trans);
  position:relative;
  overflow:hidden;
}
.project-card::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:3px;
  background:var(--grad);
  transform:scaleX(0);
  transform-origin:left;
  transition:transform .45s cubic-bezier(.4,0,.2,1);
}
.project-card:hover::before{transform:scaleX(1)}
.project-card:hover{
  border-color:rgba(108,92,231,.45);
  background:var(--card-hover);
  transform:translateY(-4px);
  box-shadow:0 22px 50px rgba(0,0,0,.4);
}
.project-card.hide{display:none}

/* Head */
.project-card-head{
  display:flex;
  align-items:flex-start;
  gap:14px;
}

.project-card-icon{
  width:48px;height:48px;
  border-radius:14px;
  display:grid;
  place-items:center;
  font-size:1.2rem;
  flex-shrink:0;
  background:linear-gradient(135deg,rgba(108,92,231,.25),rgba(0,212,255,.15));
  border:1px solid rgba(108,92,231,.3);
  color:#b8aaff;
}
.project-card:nth-child(2) .project-card-icon{
  background:linear-gradient(135deg,rgba(240,147,43,.25),rgba(225,112,85,.15));
  border-color:rgba(240,147,43,.3);
  color:#ffb066;
}
.project-card:nth-child(3) .project-card-icon{
  background:linear-gradient(135deg,rgba(0,184,148,.25),rgba(0,212,255,.15));
  border-color:rgba(0,184,148,.3);
  color:#7ff0b0;
}
.project-card:nth-child(4) .project-card-icon{
  background:linear-gradient(135deg,rgba(142,68,173,.25),rgba(95,39,205,.15));
  border-color:rgba(142,68,173,.3);
  color:#c8a8ff;
}
.project-card:nth-child(5) .project-card-icon{
  background:linear-gradient(135deg,rgba(255,107,157,.25),rgba(196,69,105,.15));
  border-color:rgba(255,107,157,.3);
  color:#ff8fb3;
}

.project-card-title{
  flex:1;
  min-width:0;
}
.project-card-title h3{
  font-size:1.02rem;
  font-weight:700;
  letter-spacing:-.01em;
  line-height:1.35;
  color:var(--text);
}
.project-card-cat{
  display:block;
  font-size:.76rem;
  font-weight:600;
  color:var(--accent-2);
  margin-top:4px;
}

/* Description */
.project-card-desc{
  color:var(--muted);
  font-size:.86rem;
  line-height:1.65;
}

/* Progression */
.project-progress-head{
  display:flex;
  align-items:center;
  justify-content:space-between;
  font-size:.78rem;
  color:var(--muted);
  margin-bottom:8px;
  font-weight:600;
  letter-spacing:.02em;
}
.project-progress-head strong{
  color:var(--accent-2);
  font-weight:800;
  font-size:.9rem;
}

/* Overrides de couleur de barre selon la carte */
.project-card:nth-child(2) .progress-fill{
  background:linear-gradient(90deg,#f0932b,#e17055);
}
.project-card:nth-child(3) .progress-fill{
  background:linear-gradient(90deg,#00b894,#00d4ff);
}

/* Milestones */
.milestones{
  display:flex;
  gap:6px;
}
.milestone{
  flex:1;
  text-align:center;
  padding:8px 6px;
  border-radius:10px;
  font-size:.68rem;
  font-weight:700;
  letter-spacing:.02em;
  text-transform:uppercase;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  color:var(--muted);
  position:relative;
  transition:var(--trans);
}
.milestone.done{
  background:rgba(46,204,113,.1);
  border-color:rgba(46,204,113,.3);
  color:#7ff0b0;
}
.milestone.active{
  background:rgba(0,212,255,.1);
  border-color:rgba(0,212,255,.35);
  color:#7ee5ff;
}
.milestone.active::after{
  content:'';
  position:absolute;
  bottom:-1px;
  left:20%;
  right:20%;
  height:2px;
  border-radius:2px;
  background:var(--grad);
}

/* Meta */
.project-meta{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:10px;
  padding:14px 0;
  border-top:1px solid var(--border);
  border-bottom:1px solid var(--border);
}
.project-meta > div small{
  display:block;
  font-size:.66rem;
  text-transform:uppercase;
  letter-spacing:.1em;
  color:var(--muted);
  margin-bottom:4px;
}
.project-meta > div span{
  font-size:.82rem;
  font-weight:600;
  color:var(--text);
}

/* Footer */
.project-card-foot{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
}

.project-team{
  display:flex;
  align-items:center;
}
.team-avatar{
  width:32px;height:32px;
  border-radius:50%;
  display:grid;
  place-items:center;
  font-size:.68rem;
  font-weight:800;
  color:#fff;
  border:2px solid var(--card);
  margin-left:-8px;
  flex-shrink:0;
}
.team-avatar:first-child{margin-left:0}
.ta-1{background:linear-gradient(135deg,#6c5ce7,#a29bfe)}
.ta-2{background:linear-gradient(135deg,#00b4d8,#0077b6)}
.ta-3{background:linear-gradient(135deg,#ff6b9d,#c44569)}
.ta-4{background:linear-gradient(135deg,#f0932b,#e17055)}
.team-more{
  width:32px;height:32px;
  border-radius:50%;
  display:grid;
  place-items:center;
  font-size:.68rem;
  font-weight:700;
  color:var(--muted);
  background:rgba(255,255,255,.06);
  border:2px solid var(--card);
  margin-left:-8px;
}

.project-actions{
  display:flex;
  gap:8px;
}
.proj-btn{
  display:inline-flex;
  align-items:center;
  gap:6px;
  padding:8px 14px;
  border-radius:100px;
  font-size:.78rem;
  font-weight:600;
  transition:var(--trans);
  cursor:pointer;
  border:1px solid var(--border);
  background:rgba(255,255,255,.04);
  color:var(--text);
  white-space:nowrap;
}
.proj-btn:hover{
  background:rgba(255,255,255,.09);
  border-color:rgba(108,92,231,.5);
  transform:translateY(-2px);
}
.proj-btn.primary{
  background:var(--grad);
  border-color:transparent;
  color:#fff;
  box-shadow:0 8px 22px rgba(108,92,231,.32);
}
.proj-btn.primary:hover{
  box-shadow:0 12px 30px rgba(108,92,231,.45);
}

/* ============================================================
   EMPTY STATE
   ============================================================ */
.empty-state{
  grid-column:1 / -1;
  display:none;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  text-align:center;
  padding:60px 30px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px dashed var(--border);
}
.empty-state.show{display:flex}
.empty-state i{
  width:64px;height:64px;
  border-radius:18px;
  display:grid;
  place-items:center;
  font-size:1.6rem;
  color:var(--muted);
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  margin-bottom:18px;
}
.empty-state h3{
  font-size:1.05rem;
  font-weight:700;
  margin-bottom:6px;
}
.empty-state p{
  color:var(--muted);
  font-size:.88rem;
  max-width:380px;
}

/* ============================================================
   LOAD MORE
   ============================================================ */
.load-more-wrap{
  display:flex;
  justify-content:center;
  margin-top:28px;
}
.load-more{
  display:inline-flex;
  align-items:center;
  gap:8px;
  padding:11px 22px;
  border-radius:100px;
  background:var(--card);
  border:1px solid var(--border);
  color:var(--text);
  font-size:.86rem;
  font-weight:600;
  cursor:pointer;
  transition:var(--trans);
}
.load-more:hover{
  border-color:rgba(108,92,231,.5);
  background:rgba(108,92,231,.06);
  transform:translateY(-2px);
}

/* ============================================================
   RESPONSIVE (projects-spécifique)
   ============================================================ */
@media (max-width:1100px){
  .projects-grid{grid-template-columns:1fr}
}

@media (max-width:600px){
  .page-head{
    flex-direction:column;
    align-items:stretch;
  }
  .page-head .btn{width:100%;justify-content:center}

  .mini-stats{grid-template-columns:1fr 1fr;gap:12px}
  .mini-stat{padding:14px}
  .mini-stat-num{font-size:1.15rem}

  .projects-toolbar{
    flex-direction:column;
    align-items:stretch;
    gap:12px;
  }
  .search-box{min-width:0}
  .filter-pills{overflow-x:auto;flex-wrap:nowrap;padding-bottom:2px}
  .filter-pill{flex-shrink:0}

  .project-card{padding:20px}
  .project-meta{grid-template-columns:1fr 1fr}
  .project-meta > div:last-child{grid-column:1 / -1}
  .project-card-foot{flex-wrap:wrap;gap:14px}
  .project-actions{width:100%}
  .project-actions .proj-btn{flex:1;justify-content:center}
}

@media (max-width:420px){
  .mini-stats{grid-template-columns:1fr}
  .milestones{flex-wrap:wrap}
  .milestone{flex:1 1 45%}
}
</style>
@endsection


@section('content')

<!-- ============================================================
     TOPBAR
     ============================================================ -->
<header class="dash-topbar">
  <button class="dash-burger" id="dashBurger" aria-label="Ouvrir le menu" aria-expanded="false">
    <i class="fa-solid fa-bars"></i>
  </button>

  <div class="dash-topbar-title">
    <h1>Mes projets</h1>
    <p>Suivez l'avancement de tous vos projets en cours</p>
  </div>

  <div class="dash-topbar-actions">
    <button class="dash-icon-btn" aria-label="Notifications">
      <i class="fa-regular fa-bell"></i>
      <span class="dash-dot"></span>
    </button>
    <div class="dash-user">
      <div class="dash-user-avatar">JD</div>
      <div class="dash-user-info">
        <strong>Jean Dupont</strong>
        <span>Client</span>
      </div>
    </div>
  </div>
</header>


<!-- ============================================================
     PAGE HEADER
     ============================================================ -->
<div class="page-head reveal">
  <div class="page-head-text">
    <span class="section-label">Projets</span>
    <h2>Vos <span class="gradient-text">réalisations en cours</span></h2>
    <p>5 projets actifs — suivez chaque étape et échangez avec l'équipe.</p>
  </div>
  <a href="#" class="btn btn-primary">
    <i class="fa-solid fa-plus"></i>
    Nouveau projet
  </a>
</div>


<!-- ============================================================
     MINI STATS (filtres rapides)
     ============================================================ -->
<section class="mini-stats reveal">

  <button class="mini-stat active" data-status-filter="all">
    <div class="mini-stat-icon">
      <i class="fa-solid fa-layer-group"></i>
    </div>
    <div class="mini-stat-body">
      <span class="mini-stat-label">Tous</span>
      <strong class="mini-stat-num">5</strong>
    </div>
  </button>

  <button class="mini-stat" data-status-filter="progress">
    <div class="mini-stat-icon">
      <i class="fa-solid fa-bolt"></i>
    </div>
    <div class="mini-stat-body">
      <span class="mini-stat-label">En cours</span>
      <strong class="mini-stat-num">3</strong>
    </div>
  </button>

  <button class="mini-stat" data-status-filter="review">
    <div class="mini-stat-icon">
      <i class="fa-solid fa-magnifying-glass-chart"></i>
    </div>
    <div class="mini-stat-body">
      <span class="mini-stat-label">En revue</span>
      <strong class="mini-stat-num">1</strong>
    </div>
  </button>

  <button class="mini-stat" data-status-filter="done">
    <div class="mini-stat-icon">
      <i class="fa-solid fa-circle-check"></i>
    </div>
    <div class="mini-stat-body">
      <span class="mini-stat-label">Livrés</span>
      <strong class="mini-stat-num">1</strong>
    </div>
  </button>

</section>


<!-- ============================================================
     TOOLBAR
     ============================================================ -->
<div class="projects-toolbar reveal d1">
  <div class="search-box">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input type="search" id="projectSearch"
           placeholder="Rechercher un projet, une techno…"
           autocomplete="off">
  </div>

  <div class="filter-pills" id="filterPills">
    <button class="filter-pill active" data-status-filter="all">
      Tous <span class="count">5</span>
    </button>
    <button class="filter-pill" data-status-filter="progress">
      En cours <span class="count">3</span>
    </button>
    <button class="filter-pill" data-status-filter="review">
      En revue <span class="count">1</span>
    </button>
    <button class="filter-pill" data-status-filter="done">
      Livrés <span class="count">1</span>
    </button>
  </div>
</div>


<!-- ============================================================
     GRILLE PROJETS
     ============================================================ -->
<div class="projects-grid" id="projectsGrid">

  <!-- PROJET 1 -->
  <article class="project-card reveal" data-status="progress">
    <div class="project-card-head">
      <div class="project-card-icon">
        <i class="fa-solid fa-house"></i>
      </div>
      <div class="project-card-title">
        <h3>HomeAccess — Pointage familial</h3>
        <span class="project-card-cat">Application Web &amp; Mobile</span>
      </div>
      <span class="badge badge-progress">En cours</span>
    </div>

    <p class="project-card-desc">
      Système de pointage familial par QR Code : API Laravel robuste
      et application mobile Flutter pour les parents et les responsables.
    </p>

    <div>
      <div class="project-progress-head">
        <span>Avancement global</span>
        <strong>75%</strong>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" data-width="75"></div>
      </div>
    </div>

    <div class="milestones">
      <div class="milestone done">Cadrage</div>
      <div class="milestone done">Design</div>
      <div class="milestone active">Développement</div>
      <div class="milestone">Livraison</div>
    </div>

    <div class="project-meta">
      <div><small>Début</small><span>12 janv. 2024</span></div>
      <div><small>Livraison</small><span>15 mai 2024</span></div>
      <div><small>Budget</small><span>3 500 000 F</span></div>
    </div>

    <div class="project-card-foot">
      <div class="project-team">
        <div class="team-avatar ta-1">TS</div>
        <div class="team-avatar ta-2">KM</div>
        <div class="team-avatar ta-3">SB</div>
        <div class="team-more">+1</div>
      </div>
      <div class="project-actions">
        <a href="#" class="proj-btn">
          <i class="fa-solid fa-comment"></i>
          Messages
        </a>
        <a href="{{ route('details.projet.client') }}" class="proj-btn primary">
          Détails
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </article>

  <!-- PROJET 2 -->
  <article class="project-card reveal d1" data-status="review">
    <div class="project-card-head">
      <div class="project-card-icon">
        <i class="fa-solid fa-bag-shopping"></i>
      </div>
      <div class="project-card-title">
        <h3>MarketPro — E-commerce</h3>
        <span class="project-card-cat">Application Web</span>
      </div>
      <span class="badge badge-review">En revue</span>
    </div>

    <p class="project-card-desc">
      Plateforme e-commerce multi-vendeurs : gestion des boutiques,
      abonnements, rôles utilisateurs et administration centralisée.
    </p>

    <div>
      <div class="project-progress-head">
        <span>Avancement global</span>
        <strong>45%</strong>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" data-width="45"></div>
      </div>
    </div>

    <div class="milestones">
      <div class="milestone done">Cadrage</div>
      <div class="milestone done">Design</div>
      <div class="milestone active">Développement</div>
      <div class="milestone">Livraison</div>
    </div>

    <div class="project-meta">
      <div><small>Début</small><span>20 févr. 2024</span></div>
      <div><small>Livraison</small><span>30 juin 2024</span></div>
      <div><small>Budget</small><span>2 800 000 F</span></div>
    </div>

    <div class="project-card-foot">
      <div class="project-team">
        <div class="team-avatar ta-1">TS</div>
        <div class="team-avatar ta-4">AD</div>
        <div class="team-more">+2</div>
      </div>
      <div class="project-actions">
        <a href="#" class="proj-btn">
          <i class="fa-solid fa-comment"></i>
          Messages
        </a>
        <a href="#" class="proj-btn primary">
          Détails
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </article>

  <!-- PROJET 3 -->
  <article class="project-card reveal d2" data-status="progress">
    <div class="project-card-head">
      <div class="project-card-icon">
        <i class="fa-solid fa-mobile-screen-button"></i>
      </div>
      <div class="project-card-title">
        <h3>App Sport — Suivi d'activité</h3>
        <span class="project-card-cat">Application Mobile</span>
      </div>
      <span class="badge badge-progress">En cours</span>
    </div>

    <p class="project-card-desc">
      Application Flutter de suivi d'activités sportives avec
      statistiques, objectifs personnalisés et synchronisation cloud.
    </p>

    <div>
      <div class="project-progress-head">
        <span>Avancement global</span>
        <strong>20%</strong>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" data-width="20"></div>
      </div>
    </div>

    <div class="milestones">
      <div class="milestone done">Cadrage</div>
      <div class="milestone active">Design</div>
      <div class="milestone">Développement</div>
      <div class="milestone">Livraison</div>
    </div>

    <div class="project-meta">
      <div><small>Début</small><span>5 avr. 2024</span></div>
      <div><small>Livraison</small><span>20 août 2024</span></div>
      <div><small>Budget</small><span>2 200 000 F</span></div>
    </div>

    <div class="project-card-foot">
      <div class="project-team">
        <div class="team-avatar ta-3">SB</div>
        <div class="team-avatar ta-2">KM</div>
      </div>
      <div class="project-actions">
        <a href="#" class="proj-btn">
          <i class="fa-solid fa-comment"></i>
          Messages
        </a>
        <a href="#" class="proj-btn primary">
          Détails
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </article>

  <!-- PROJET 4 -->
  <article class="project-card reveal" data-status="progress">
    <div class="project-card-head">
      <div class="project-card-icon">
        <i class="fa-solid fa-calendar-check"></i>
      </div>
      <div class="project-card-title">
        <h3>MediBook — Rendez-vous médicaux</h3>
        <span class="project-card-cat">Application Web</span>
      </div>
      <span class="badge badge-progress">En cours</span>
    </div>

    <p class="project-card-desc">
      Plateforme de gestion des rendez-vous en ligne pour un cabinet
      médical : modélisation MERISE et développement Laravel complet.
    </p>

    <div>
      <div class="project-progress-head">
        <span>Avancement global</span>
        <strong>60%</strong>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" data-width="60"></div>
      </div>
    </div>

    <div class="milestones">
      <div class="milestone done">Cadrage</div>
      <div class="milestone done">Design</div>
      <div class="milestone active">Développement</div>
      <div class="milestone">Livraison</div>
    </div>

    <div class="project-meta">
      <div><small>Début</small><span>18 mars 2024</span></div>
      <div><small>Livraison</small><span>10 juil. 2024</span></div>
      <div><small>Budget</small><span>1 900 000 F</span></div>
    </div>

    <div class="project-card-foot">
      <div class="project-team">
        <div class="team-avatar ta-1">TS</div>
        <div class="team-avatar ta-4">AD</div>
        <div class="team-more">+1</div>
      </div>
      <div class="project-actions">
        <a href="#" class="proj-btn">
          <i class="fa-solid fa-comment"></i>
          Messages
        </a>
        <a href="#" class="proj-btn primary">
          Détails
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </article>

  <!-- PROJET 5 -->
  <article class="project-card reveal d1" data-status="done">
    <div class="project-card-head">
      <div class="project-card-icon">
        <i class="fa-solid fa-comments"></i>
      </div>
      <div class="project-card-title">
        <h3>ChatApp — Messagerie temps réel</h3>
        <span class="project-card-cat">Application Web</span>
      </div>
      <span class="badge badge-done">Livré</span>
    </div>

    <p class="project-card-desc">
      Application de messagerie avec gestion des conversations,
      messages, contacts et indicateurs de lecture.
    </p>

    <div>
      <div class="project-progress-head">
        <span>Avancement global</span>
        <strong>100%</strong>
      </div>
      <div class="progress-bar">
        <div class="progress-fill" data-width="100"></div>
      </div>
    </div>

    <div class="milestones">
      <div class="milestone done">Cadrage</div>
      <div class="milestone done">Design</div>
      <div class="milestone done">Développement</div>
      <div class="milestone done">Livraison</div>
    </div>

    <div class="project-meta">
      <div><small>Début</small><span>10 nov. 2023</span></div>
      <div><small>Livraison</small><span>28 févr. 2024</span></div>
      <div><small>Budget</small><span>1 500 000 F</span></div>
    </div>

    <div class="project-card-foot">
      <div class="project-team">
        <div class="team-avatar ta-2">KM</div>
        <div class="team-avatar ta-3">SB</div>
      </div>
      <div class="project-actions">
        <a href="#" class="proj-btn">
          <i class="fa-solid fa-file-arrow-down"></i>
          Livrables
        </a>
        <a href="#" class="proj-btn primary">
          Détails
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </article>

  <!-- EMPTY STATE -->
  <div class="empty-state" id="emptyState">
    <i class="fa-solid fa-folder-open"></i>
    <h3>Aucun projet ne correspond</h3>
    <p>Essayez de modifier votre recherche ou de changer de filtre.</p>
  </div>

</div>


<!-- ============================================================
     LOAD MORE
     ============================================================ -->
<div class="load-more-wrap reveal">
  <button class="load-more" type="button">
    <i class="fa-solid fa-rotate"></i>
    Charger plus de projets
  </button>
</div>

@endsection


@section('scripts')
<script>
/* ============================================================
   SCRIPTS SPÉCIFIQUES À LA PAGE PROJETS
   (reveal + progress + sidebar toggle sont dans le layout)
   ============================================================ */
const projectCards = Array.from(document.querySelectorAll('.project-card'));
const filterPills  = Array.from(document.querySelectorAll('.filter-pill'));
const miniStats    = Array.from(document.querySelectorAll('.mini-stat'));
const searchInput  = document.getElementById('projectSearch');
const emptyState   = document.getElementById('emptyState');

let activeStatus = 'all';
let searchQuery  = '';

function applyFilters() {
  let visibleCount = 0;

  projectCards.forEach(card => {
    const status = card.dataset.status;
    const text   = card.textContent.toLowerCase();

    const matchesStatus = activeStatus === 'all' || status === activeStatus;
    const matchesSearch = !searchQuery || text.includes(searchQuery);

    const show = matchesStatus && matchesSearch;
    card.classList.toggle('hide', !show);
    if (show) visibleCount++;
  });

  if (emptyState) emptyState.classList.toggle('show', visibleCount === 0);
}

function setActiveStatus(status) {
  activeStatus = status;

  filterPills.forEach(p => p.classList.toggle('active', p.dataset.statusFilter === status));
  miniStats.forEach(s   => s.classList.toggle('active', s.dataset.statusFilter === status));

  applyFilters();
}

filterPills.forEach(pill => {
  pill.addEventListener('click', () => setActiveStatus(pill.dataset.statusFilter));
});

miniStats.forEach(stat => {
  stat.addEventListener('click', () => setActiveStatus(stat.dataset.statusFilter));
});

if (searchInput) {
  searchInput.addEventListener('input', (e) => {
    searchQuery = e.target.value.trim().toLowerCase();
    applyFilters();
  });
}
</script>
@endsection