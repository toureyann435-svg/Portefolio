{{-- ============================================================
     resources/views/Client/details_projet.blade.php
     Détails d'un projet côté client.
     ============================================================ --}}
@extends('Client.sidebar')

@section('title', 'HomeAccess — Détails — DevTeam')

@section('styles')
<style>
/* ============================================================
   BOUTON RETOUR
   ============================================================ */
.project-back{
  display:inline-flex;
  align-items:center;
  gap:8px;
  font-size:.86rem;
  color:var(--muted);
  margin-bottom:18px;
  transition:var(--trans);
  font-weight:600;
}
.project-back:hover{color:var(--text);gap:12px}
.project-back i{font-size:.78rem}

/* ============================================================
   HERO
   ============================================================ */
.project-hero{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:24px;
  flex-wrap:wrap;
  padding:28px;
  border-radius:var(--radius);
  background:linear-gradient(135deg,rgba(108,92,231,.15),rgba(0,212,255,.08));
  border:1px solid rgba(108,92,231,.28);
  margin-bottom:24px;
  position:relative;
  overflow:hidden;
}
.project-hero::before{
  content:'';
  position:absolute;
  top:-60px;right:-60px;
  width:240px;height:240px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(108,92,231,.35),transparent 70%);
  pointer-events:none;
}
.project-hero-left{
  display:flex;
  align-items:center;
  gap:18px;
  position:relative;
  z-index:1;
  min-width:0;
  flex:1;
}
.project-hero-icon{
  width:64px;height:64px;
  border-radius:18px;
  display:grid;
  place-items:center;
  font-size:1.6rem;
  flex-shrink:0;
  background:linear-gradient(135deg,rgba(108,92,231,.3),rgba(0,212,255,.18));
  border:1px solid rgba(108,92,231,.35);
  color:#b8aaff;
  box-shadow:0 10px 28px rgba(108,92,231,.28);
}
.project-hero-text{min-width:0}
.project-hero-text .section-label{margin-bottom:8px}
.project-hero-text h2{
  font-size:clamp(1.4rem,2.6vw,2rem);
  font-weight:800;
  letter-spacing:-.02em;
  line-height:1.15;
  margin-bottom:6px;
}
.project-hero-text p{
  color:var(--muted);
  font-size:.92rem;
}
.project-hero-actions{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  position:relative;
  z-index:1;
  flex-shrink:0;
}
.project-hero-actions .proj-btn{padding:10px 18px;font-size:.84rem}

/* Boutons projet (repris du style global) */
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
   CARTE PROGRESSION
   ============================================================ */
.project-progress-card{
  padding:22px 26px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  margin-bottom:24px;
}
.project-progress-top{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:16px;
  margin-bottom:14px;
}
.project-progress-top .pp-left{
  display:flex;
  align-items:center;
  gap:12px;
}
.project-progress-top .pp-label{
  font-size:.82rem;
  color:var(--muted);
  font-weight:600;
  letter-spacing:.04em;
  text-transform:uppercase;
}
.project-progress-pct{
  font-size:1.4rem;
  font-weight:800;
  color:var(--accent-2);
  line-height:1;
}
.project-progress-card .progress-bar{height:9px}

/* ============================================================
   GRILLE DÉTAILS (main + aside)
   ============================================================ */
.detail-grid{
  display:grid;
  grid-template-columns:1.5fr 1fr;
  gap:22px;
  margin-bottom:24px;
  align-items:start;
}
.detail-main,
.detail-aside{
  display:flex;
  flex-direction:column;
  gap:22px;
  min-width:0;
}

/* ============================================================
   CARTE GÉNÉRIQUE
   ============================================================ */
.detail-card{
  padding:24px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  transition:var(--trans);
}
.detail-card-head{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:14px;
  margin-bottom:18px;
}
.detail-card-head h3{
  font-size:1.02rem;
  font-weight:700;
  letter-spacing:-.01em;
}
.detail-card-head .h-count{
  font-size:.72rem;
  font-weight:700;
  padding:3px 9px;
  border-radius:100px;
  background:rgba(108,92,231,.18);
  color:#b8aaff;
}

/* Lien "Tout voir" (repris du dashboard) */
.panel-link{
  font-size:.82rem;
  font-weight:600;
  color:var(--accent-2);
  transition:var(--trans);
}
.panel-link:hover{color:#7ee5ff}

/* ============================================================
   DESCRIPTION
   ============================================================ */
.detail-desc{
  color:var(--muted);
  font-size:.92rem;
  line-height:1.7;
}
.detail-desc + .detail-desc{margin-top:12px}
.detail-desc strong{color:var(--text);font-weight:600}

/* ============================================================
   TIMELINE DES ÉTAPES
   ============================================================ */
.milestone-timeline{
  display:flex;
  flex-direction:column;
  gap:4px;
  position:relative;
}
.milestone-timeline::before{
  content:'';
  position:absolute;
  left:13px;
  top:14px;
  bottom:14px;
  width:2px;
  background:var(--border);
}
.milestone-step{
  display:flex;
  gap:16px;
  position:relative;
  padding:10px 0;
}
.milestone-step:first-child{padding-top:0}
.milestone-step:last-child{padding-bottom:0}

.milestone-dot{
  width:28px;height:28px;
  border-radius:50%;
  display:grid;
  place-items:center;
  font-size:.72rem;
  flex-shrink:0;
  position:relative;
  z-index:1;
  background:var(--bg-2);
  border:2px solid var(--border);
  color:var(--muted);
}
.milestone-step.done .milestone-dot{
  background:rgba(46,204,113,.15);
  border-color:rgba(46,204,113,.5);
  color:#7ff0b0;
}
.milestone-step.active .milestone-dot{
  background:rgba(0,212,255,.15);
  border-color:rgba(0,212,255,.5);
  color:#7ee5ff;
  box-shadow:0 0 0 4px rgba(0,212,255,.12);
}
.milestone-step.active .milestone-dot::after{
  content:'';
  position:absolute;
  inset:-6px;
  border-radius:50%;
  border:1px solid rgba(0,212,255,.3);
  animation:pulseDot 2s ease-out infinite;
}
@keyframes pulseDot{
  0%{transform:scale(1);opacity:.6}
  100%{transform:scale(1.6);opacity:0}
}

.milestone-info{flex:1;min-width:0;padding-top:2px}
.milestone-info h4{
  font-size:.92rem;
  font-weight:700;
  color:var(--text);
  margin-bottom:3px;
}
.milestone-step.done .milestone-info h4{color:#fff}
.milestone-info p{
  font-size:.78rem;
  color:var(--muted);
  line-height:1.5;
}
.milestone-info .m-date{
  display:inline-block;
  font-size:.72rem;
  color:var(--accent-2);
  font-weight:600;
  margin-top:4px;
}

/* ============================================================
   FICHIERS / LIVRABLES
   ============================================================ */
.files-list{
  display:flex;
  flex-direction:column;
  gap:10px;
}
.file-row{
  display:flex;
  align-items:center;
  gap:14px;
  padding:14px 16px;
  border-radius:12px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  transition:var(--trans);
  color:inherit;
}
.file-row:hover{
  border-color:rgba(108,92,231,.4);
  background:rgba(108,92,231,.06);
}
.file-icon{
  width:40px;height:40px;
  border-radius:10px;
  display:grid;
  place-items:center;
  font-size:1rem;
  flex-shrink:0;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
}
.file-info{flex:1;min-width:0}
.file-info strong{
  display:block;
  font-size:.86rem;
  font-weight:600;
  color:var(--text);
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}
.file-info span{
  display:block;
  font-size:.72rem;
  color:var(--muted);
  margin-top:2px;
}
.file-dl{
  width:36px;height:36px;
  border-radius:10px;
  display:grid;
  place-items:center;
  color:var(--accent-2);
  background:rgba(0,212,255,.08);
  border:1px solid rgba(0,212,255,.22);
  transition:var(--trans);
  flex-shrink:0;
}
.file-row:hover .file-dl{
  background:var(--grad);
  color:#fff;
  border-color:transparent;
  transform:translateY(-2px);
}

/* ============================================================
   LISTE INFOS (aside)
   ============================================================ */
.info-list{
  display:flex;
  flex-direction:column;
  gap:0;
}
.info-row{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:14px;
  padding:12px 0;
  border-bottom:1px solid var(--border);
}
.info-row:first-child{padding-top:0}
.info-row:last-child{border-bottom:none;padding-bottom:0}
.info-row-left{
  display:flex;
  align-items:center;
  gap:10px;
  color:var(--muted);
  font-size:.84rem;
}
.info-row-left i{
  width:18px;
  text-align:center;
  color:var(--accent-2);
  font-size:.88rem;
}
.info-row-right{
  font-size:.86rem;
  font-weight:600;
  color:var(--text);
  text-align:right;
}
.info-ref{
  font-family:ui-monospace,'Courier New',monospace;
  color:var(--accent-2);
}

/* ============================================================
   ÉQUIPE ASSIGNÉE
   ============================================================ */
.team-list{
  display:flex;
  flex-direction:column;
  gap:12px;
}
.team-member{
  display:flex;
  align-items:center;
  gap:12px;
  padding:10px 12px;
  border-radius:12px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  transition:var(--trans);
}
.team-member:hover{
  border-color:rgba(108,92,231,.4);
  background:rgba(108,92,231,.06);
}
.team-member-avatar{
  width:38px;height:38px;
  border-radius:50%;
  display:grid;
  place-items:center;
  font-size:.8rem;
  font-weight:800;
  color:#fff;
  flex-shrink:0;
  border:2px solid var(--card);
}
/* Couleurs avatars (identiques à la page projets) */
.ta-1{background:linear-gradient(135deg,#6c5ce7,#a29bfe)}
.ta-2{background:linear-gradient(135deg,#00b4d8,#0077b6)}
.ta-3{background:linear-gradient(135deg,#ff6b9d,#c44569)}
.ta-4{background:linear-gradient(135deg,#f0932b,#e17055)}

.team-member-info{flex:1;min-width:0}
.team-member-info strong{
  display:block;
  font-size:.86rem;
  font-weight:700;
  color:var(--text);
  line-height:1.2;
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}
.team-member-info span{
  display:block;
  font-size:.72rem;
  color:var(--muted);
  margin-top:2px;
}
.team-member-tag{
  font-size:.68rem;
  padding:3px 8px;
  border-radius:100px;
  background:rgba(108,92,231,.18);
  color:#b8aaff;
  font-weight:600;
  flex-shrink:0;
}
.team-member-tag.lead{
  background:rgba(0,212,255,.16);
  color:#7ee5ff;
}

/* ============================================================
   ACTIONS RAPIDES
   ============================================================ */
.actions-list{
  display:flex;
  flex-direction:column;
  gap:8px;
}
.action-row{
  display:flex;
  align-items:center;
  gap:12px;
  padding:12px 14px;
  border-radius:12px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  color:var(--text);
  font-size:.86rem;
  font-weight:600;
  transition:var(--trans);
  text-align:left;
  cursor:pointer;
  text-decoration:none;
}
.action-row:hover{
  border-color:rgba(108,92,231,.45);
  background:rgba(108,92,231,.08);
  transform:translateX(4px);
}
.action-row i{
  width:32px;height:32px;
  border-radius:9px;
  display:grid;
  place-items:center;
  font-size:.86rem;
  flex-shrink:0;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
}

/* ============================================================
   ACTIVITÉ RÉCENTE
   ============================================================ */
.detail-activity{
  padding:24px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  margin-bottom:24px;
}
.detail-activity-list{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:16px;
  margin-top:4px;
}
.act-item{
  display:flex;
  gap:12px;
  padding:12px 14px;
  border-radius:12px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  transition:var(--trans);
}
.act-item:hover{border-color:rgba(108,92,231,.4)}
.act-icon{
  width:32px;height:32px;
  border-radius:10px;
  display:grid;
  place-items:center;
  font-size:.82rem;
  flex-shrink:0;
  background:var(--card-hover);
  border:1px solid var(--border);
  color:#7ee5ff;
}
.act-item:nth-child(2) .act-icon{color:#7ff0b0;border-color:rgba(46,204,113,.35)}
.act-item:nth-child(3) .act-icon{color:#ffd166;border-color:rgba(255,193,7,.35)}
.act-item:nth-child(4) .act-icon{color:#b8aaff;border-color:rgba(108,92,231,.35)}

.act-body{flex:1;min-width:0}
.act-body p{
  font-size:.82rem;
  line-height:1.45;
  color:var(--text);
}
.act-body p strong{color:#fff;font-weight:700}
.act-body span{
  display:block;
  font-size:.7rem;
  color:var(--muted);
  margin-top:3px;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width:1100px){
  .detail-grid{grid-template-columns:1fr}
}

@media (max-width:600px){
  .project-hero{padding:22px 20px}
  .project-hero-left{gap:14px}
  .project-hero-icon{width:52px;height:52px;font-size:1.3rem;border-radius:14px}
  .project-hero-text h2{font-size:1.3rem}
  .project-hero-actions{width:100%}
  .project-hero-actions .proj-btn{flex:1;justify-content:center}

  .project-progress-card{padding:18px 20px}
  .project-progress-top{flex-wrap:wrap}
  .project-progress-pct{font-size:1.2rem}

  .detail-card{padding:20px 18px}
  .detail-activity{padding:20px 18px}

  .milestone-timeline::before{left:12px}
  .milestone-dot{width:26px;height:26px}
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
    <h1>Détails du projet</h1>
    <p>Suivez l'avancement détaillé de votre projet</p>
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
     RETOUR
     ============================================================ -->
<a href="{{ url('/dashboard/projets') }}" class="project-back reveal">
  <i class="fa-solid fa-arrow-left"></i>
  Retour aux projets
</a>


<!-- ============================================================
     HERO PROJET
     ============================================================ -->
<div class="project-hero reveal">
  <div class="project-hero-left">
    <div class="project-hero-icon">
      <i class="fa-solid fa-house"></i>
    </div>
    <div class="project-hero-text">
      <span class="section-label">Application Web &amp; Mobile</span>
      <h2>HomeAccess — Pointage familial</h2>
      <p>Réf. PRJ-2024-001 · Démarré le 12 janvier 2024</p>
    </div>
  </div>

  <div class="project-hero-actions">
    <a href="#" class="proj-btn">
      <i class="fa-solid fa-comment"></i>
      Contacter l'équipe
    </a>
    <a href="#" class="proj-btn primary">
      <i class="fa-solid fa-download"></i>
      Livrables
    </a>
  </div>
</div>


<!-- ============================================================
     PROGRESSION GLOBALE
     ============================================================ -->
<div class="project-progress-card reveal">
  <div class="project-progress-top">
    <div class="pp-left">
      <span class="pp-label">Avancement global</span>
      <span class="badge badge-progress">En cours</span>
    </div>
    <span class="project-progress-pct">75%</span>
  </div>
  <div class="progress-bar">
    <div class="progress-fill" data-width="75"></div>
  </div>
</div>


<!-- ============================================================
     GRILLE DÉTAILS
     ============================================================ -->
<div class="detail-grid">

  <!-- ==================== MAIN ==================== -->
  <div class="detail-main">

    <!-- Description -->
    <div class="detail-card reveal">
      <div class="detail-card-head">
        <h3>Description du projet</h3>
      </div>

      <p class="detail-desc">
        Système de pointage familial permettant aux parents de suivre les
        entrées et sorties des enfants à l'aide de QR Codes. L'application
        mobile Flutter communique avec une <strong>API Laravel</strong> robuste
        qui centralise les données et gère les notifications en temps réel.
      </p>

      <p class="detail-desc">
        Le projet couvre la conception, le développement, les tests et le
        déploiement. La phase de développement est en cours et l'équipe
        travaille actuellement sur l'intégration des QR Codes et la
        synchronisation temps réel.
      </p>
    </div>

    <!-- Étapes -->
    <div class="detail-card reveal">
      <div class="detail-card-head">
        <h3>Étapes du projet</h3>
        <span class="h-count">2/4 terminées</span>
      </div>

      <div class="milestone-timeline">

        <div class="milestone-step done">
          <div class="milestone-dot">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="milestone-info">
            <h4>Cadrage</h4>
            <p>Définition du périmètre, des objectifs et du cahier des charges</p>
            <span class="m-date">Terminé le 24 janv. 2024</span>
          </div>
        </div>

        <div class="milestone-step done">
          <div class="milestone-dot">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="milestone-info">
            <h4>Design &amp; Conception</h4>
            <p>Maquettes UI, modélisation des données et architecture technique</p>
            <span class="m-date">Terminé le 18 févr. 2024</span>
          </div>
        </div>

        <div class="milestone-step active">
          <div class="milestone-dot">
            <i class="fa-solid fa-code"></i>
          </div>
          <div class="milestone-info">
            <h4>Développement</h4>
            <p>API Laravel + application mobile Flutter (en cours)</p>
            <span class="m-date">En cours — livraison prévue le 15 mai</span>
          </div>
        </div>

        <div class="milestone-step">
          <div class="milestone-dot">
            <i class="fa-solid fa-rocket"></i>
          </div>
          <div class="milestone-info">
            <h4>Livraison</h4>
            <p>Tests finaux, déploiement et formation à l'outil</p>
            <span class="m-date">Prévu pour mai 2024</span>
          </div>
        </div>

      </div>
    </div>

    <!-- Livrables -->
    <div class="detail-card reveal">
      <div class="detail-card-head">
        <h3>Livrables &amp; fichiers</h3>
        <span class="h-count">4</span>
      </div>

      <div class="files-list">

        <a href="#" class="file-row">
          <div class="file-icon">
            <i class="fa-solid fa-file-pdf"></i>
          </div>
          <div class="file-info">
            <strong>Cahier des charges — HomeAccess.pdf</strong>
            <span>PDF · 2,4 Mo · 12 janv. 2024</span>
          </div>
          <div class="file-dl">
            <i class="fa-solid fa-download"></i>
          </div>
        </a>

        <a href="#" class="file-row">
          <div class="file-icon">
            <i class="fa-solid fa-file-zipper"></i>
          </div>
          <div class="file-info">
            <strong>Maquettes UI (Figma export)</strong>
            <span>ZIP · 8,1 Mo · 18 févr. 2024</span>
          </div>
          <div class="file-dl">
            <i class="fa-solid fa-download"></i>
          </div>
        </a>

        <a href="#" class="file-row">
          <div class="file-icon">
            <i class="fa-solid fa-file-lines"></i>
          </div>
          <div class="file-info">
            <strong>Documentation API v1.2</strong>
            <span>PDF · 1,1 Mo · 4 mars 2024</span>
          </div>
          <div class="file-dl">
            <i class="fa-solid fa-download"></i>
          </div>
        </a>

        <a href="#" class="file-row">
          <div class="file-icon">
            <i class="fa-solid fa-file-archive"></i>
          </div>
          <div class="file-info">
            <strong>Build Flutter — beta 0.8</strong>
            <span>APK · 24 Mo · 28 avril 2024</span>
          </div>
          <div class="file-dl">
            <i class="fa-solid fa-download"></i>
          </div>
        </a>

      </div>
    </div>

  </div>


  <!-- ==================== ASIDE ==================== -->
  <div class="detail-aside">

    <!-- Informations -->
    <div class="detail-card reveal">
      <div class="detail-card-head">
        <h3>Informations</h3>
      </div>

      <div class="info-list">
        <div class="info-row">
          <span class="info-row-left">
            <i class="fa-regular fa-calendar"></i>
            Début
          </span>
          <span class="info-row-right">12 janv. 2024</span>
        </div>

        <div class="info-row">
          <span class="info-row-left">
            <i class="fa-regular fa-calendar-check"></i>
            Livraison prévue
          </span>
          <span class="info-row-right">15 mai 2024</span>
        </div>

        <div class="info-row">
          <span class="info-row-left">
            <i class="fa-solid fa-coins"></i>
            Budget
          </span>
          <span class="info-row-right">3 500 000 FCFA</span>
        </div>

        <div class="info-row">
          <span class="info-row-left">
            <i class="fa-solid fa-layer-group"></i>
            Type
          </span>
          <span class="info-row-right">App Web &amp; Mobile</span>
        </div>

        <div class="info-row">
          <span class="info-row-left">
            <i class="fa-solid fa-hashtag"></i>
            Référence
          </span>
          <span class="info-row-right info-ref">PRJ-2024-001</span>
        </div>
      </div>
    </div>

    <!-- Équipe -->
    <div class="detail-card reveal">
      <div class="detail-card-head">
        <h3>Équipe assignée</h3>
        <span class="h-count">4</span>
      </div>

      <div class="team-list">

        <div class="team-member">
          <div class="team-member-avatar ta-1">TS</div>
          <div class="team-member-info">
            <strong>TOURE Salomon</strong>
            <span>Développeur Backend</span>
          </div>
          <span class="team-member-tag lead">Lead</span>
        </div>

        <div class="team-member">
          <div class="team-member-avatar ta-2">KM</div>
          <div class="team-member-info">
            <strong>Kouassi Marc</strong>
            <span>Développeur Full-Stack</span>
          </div>
        </div>

        <div class="team-member">
          <div class="team-member-avatar ta-3">SB</div>
          <div class="team-member-info">
            <strong>Sarah Bamba</strong>
            <span>Développeuse Mobile</span>
          </div>
        </div>

        <div class="team-member">
          <div class="team-member-avatar ta-4">AD</div>
          <div class="team-member-info">
            <strong>Aïcha Doumbia</strong>
            <span>Cheffe de projet</span>
          </div>
        </div>

      </div>
    </div>

    <!-- Actions -->
    <div class="detail-card reveal">
      <div class="detail-card-head">
        <h3>Actions rapides</h3>
      </div>

      <div class="actions-list">
        <a href="#" class="action-row">
          <i class="fa-solid fa-comment"></i>
          Envoyer un message à l'équipe
        </a>
        <a href="#" class="action-row">
          <i class="fa-solid fa-file-signature"></i>
          Valider une étape
        </a>
        <a href="#" class="action-row">
          <i class="fa-solid fa-file-invoice"></i>
          Voir les factures du projet
        </a>
        <a href="#" class="action-row">
          <i class="fa-solid fa-download"></i>
          Télécharger le rapport
        </a>
      </div>
    </div>

  </div>

</div>


<!-- ============================================================
     ACTIVITÉ RÉCENTE
     ============================================================ -->
<div class="detail-activity reveal">
  <div class="detail-card-head">
    <h3>Activité récente du projet</h3>
    <a href="#" class="panel-link">Tout voir →</a>
  </div>

  <div class="detail-activity-list">

    <div class="act-item">
      <div class="act-icon"><i class="fa-solid fa-code"></i></div>
      <div class="act-body">
        <p><strong>Nouvelle version</strong> déployée sur l'environnement de test</p>
        <span>Il y a 2 heures</span>
      </div>
    </div>

    <div class="act-item">
      <div class="act-icon"><i class="fa-solid fa-check"></i></div>
      <div class="act-body">
        <p><strong>Étape Design</strong> validée par l'équipe</p>
        <span>Hier, 16:42</span>
      </div>
    </div>

    <div class="act-item">
      <div class="act-icon"><i class="fa-solid fa-comment"></i></div>
      <div class="act-body">
        <p><strong>Nouveau message</strong> de l'équipe sur le canal projet</p>
        <span>Hier, 11:20</span>
      </div>
    </div>

    <div class="act-item">
      <div class="act-icon"><i class="fa-solid fa-file-arrow-up"></i></div>
      <div class="act-body">
        <p><strong>Nouveau fichier</strong> : Documentation API v1.2</p>
        <span>Il y a 3 jours</span>
      </div>
    </div>

  </div>
</div>

@endsection


@section('scripts')
{{-- Rien de spécifique ici : reveal, progress et sidebar mobile
     sont déjà gérés par le layout Client.side --}}
@endsection