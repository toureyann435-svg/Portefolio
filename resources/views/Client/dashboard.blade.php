{{-- ============================================================
     resources/views/Client/dashboard.blade.php
     Vue d'ensemble de l'espace client.
     ============================================================ --}}
@extends('Client.sidebar')

@section('title', 'Tableau de bord — DevTeam')

@section('styles')
<style>
/* ============================================================
   WELCOME
   ============================================================ */
.dash-welcome{
  display:flex;
  align-items:flex-end;
  justify-content:space-between;
  gap:24px;
  flex-wrap:wrap;
  border-radius:var(--radius);
  background:linear-gradient(135deg,rgba(108,92,231,.15),rgba(0,212,255,.08));
  border:1px solid rgba(108,92,231,.28);
  margin-bottom:24px;
  position:relative;
  overflow:hidden;
}
.dash-welcome::before{
  content:'';
  position:absolute;
  top:-60px;right:-60px;
  width:220px;height:220px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(108,92,231,.35),transparent 70%);
  pointer-events:none;
}
.dash-welcome-text{position:relative;z-index:1}
.dash-welcome h2{
  font-size:clamp(1.3rem,2.2vw,1.75rem);
  font-weight:800;
  letter-spacing:-.02em;
  margin:12px 0 6px;
}
.dash-welcome p{color:var(--muted);font-size:.92rem}
.dash-welcome .btn{position:relative;z-index:1}

/* ============================================================
   STATS
   ============================================================ */
.dash-stats{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
  gap:18px;
  margin-bottom:24px;
}

.stat-card{
  display:flex;
  align-items:center;
  gap:16px;
  padding:20px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  transition:var(--trans);
}
.stat-card:hover{
  border-color:rgba(108,92,231,.4);
  transform:translateY(-3px);
  box-shadow:0 14px 34px rgba(0,0,0,.35);
}

.stat-card-icon{
  width:48px;height:48px;
  border-radius:14px;
  display:grid;
  place-items:center;
  font-size:1.15rem;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
  flex-shrink:0;
}
.stat-card:nth-child(2) .stat-card-icon{
  background:linear-gradient(135deg,rgba(0,212,255,.22),rgba(46,204,113,.12));
  border-color:rgba(0,212,255,.28);
  color:#7ee5ff;
}
.stat-card:nth-child(3) .stat-card-icon{
  background:linear-gradient(135deg,rgba(255,193,7,.22),rgba(240,147,43,.14));
  border-color:rgba(255,193,7,.28);
  color:#ffd166;
}
.stat-card:nth-child(4) .stat-card-icon{
  background:linear-gradient(135deg,rgba(255,107,157,.22),rgba(196,69,105,.12));
  border-color:rgba(255,107,157,.28);
  color:#ff8fb3;
}

.stat-card-body{min-width:0}
.stat-card-label{
  display:block;
  font-size:.76rem;
  font-weight:600;
  letter-spacing:.08em;
  text-transform:uppercase;
  color:var(--muted);
  margin-bottom:4px;
}
.stat-card-num{
  font-size:1.6rem;
  font-weight:800;
  line-height:1;
  background:var(--grad);
  -webkit-background-clip:text;
  background-clip:text;
  -webkit-text-fill-color:transparent;
}

/* ============================================================
   GRILLE 2 COLONNES
   ============================================================ */
.dash-grid-2{
  display:grid;
  grid-template-columns:1.35fr 1fr;
  gap:22px;
  margin-bottom:24px;
  align-items:stretch;
}

.dash-panel{
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  transition:var(--trans);
  margin-bottom:24px;
}

.dash-grid-2 .dash-panel{
  margin-bottom:0;
  display:flex;
  flex-direction:column;
}
.dash-grid-2 .dash-panel > .panel-head{flex-shrink:0}

.dash-grid-2 .project-list,
.dash-grid-2 .activity-list{
  flex:1;
  justify-content:space-between;
}

.panel-head{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:16px;
  margin-bottom:20px;
  padding-bottom:2px;
}
.panel-head h3{
  font-size:1.05rem;
  font-weight:700;
  letter-spacing:-.01em;
}
.panel-link{
  font-size:.82rem;
  font-weight:600;
  color:var(--accent-2);
  transition:var(--trans);
}
.panel-link:hover{color:#7ee5ff}

/* ============================================================
   LISTE PROJETS (compacte)
   ============================================================ */
.project-list{
  display:flex;
  flex-direction:column;
  gap:16px;
}

.project-row{
  padding:16px 18px;
  border-radius:14px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  transition:var(--trans);
}
.project-row:hover{
  border-color:rgba(108,92,231,.4);
  background:rgba(108,92,231,.06);
}

.project-row-head{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:14px;
  margin-bottom:12px;
}

.project-row-title{
  display:flex;
  align-items:center;
  gap:12px;
  min-width:0;
}
.project-row-icon{
  width:38px;height:38px;
  border-radius:11px;
  display:grid;
  place-items:center;
  font-size:1rem;
  flex-shrink:0;
  background:linear-gradient(135deg,rgba(108,92,231,.25),rgba(0,212,255,.15));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
}
.project-row-title strong{
  display:block;
  font-size:.92rem;
  font-weight:700;
  line-height:1.3;
  color:var(--text);
}
.project-row-title span{
  display:block;
  font-size:.74rem;
  color:var(--muted);
  margin-top:2px;
}

.project-row-pct{
  font-size:.9rem;
  font-weight:800;
  color:var(--accent-2);
  flex-shrink:0;
}

.project-row .progress-bar{margin-bottom:10px}

.project-row-foot{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  font-size:.75rem;
  color:var(--muted);
}
.project-row-foot i{color:var(--accent-2);margin-right:4px}

/* ============================================================
   ACTIVITÉ (timeline)
   ============================================================ */
.activity-list{
  display:flex;
  flex-direction:column;
  gap:18px;
  position:relative;
  padding:4px 0;
}
.activity-list::before{
  content:'';
  position:absolute;
  left:16px;
  top:14px;
  bottom:14px;
  width:1px;
  background:var(--border);
}

.activity-item{
  display:flex;
  gap:14px;
  position:relative;
}
.activity-icon{
  width:32px;height:32px;
  border-radius:10px;
  display:grid;
  place-items:center;
  font-size:.82rem;
  flex-shrink:0;
  background:var(--card-hover);
  border:1px solid var(--border);
  position:relative;
  z-index:1;
}
.activity-item:nth-child(1) .activity-icon{color:#7ee5ff;border-color:rgba(0,212,255,.35)}
.activity-item:nth-child(2) .activity-icon{color:#7ff0b0;border-color:rgba(46,204,113,.35)}
.activity-item:nth-child(3) .activity-icon{color:#ffd166;border-color:rgba(255,193,7,.35)}
.activity-item:nth-child(4) .activity-icon{color:#b8aaff;border-color:rgba(108,92,231,.35)}

.activity-body{
  flex:1;
  min-width:0;
  padding-top:2px;
}
.activity-body p{
  font-size:.85rem;
  line-height:1.5;
  color:var(--text);
}
.activity-body p strong{color:#fff;font-weight:700}
.activity-body span{
  display:block;
  font-size:.72rem;
  color:var(--muted);
  margin-top:3px;
}

/* ============================================================
   TABLE FACTURES
   ============================================================ */
.invoice-table-wrap{overflow-x:auto}

.invoice-table{
  width:100%;
  border-collapse:collapse;
  min-width:600px;
}
.invoice-table thead th{
  text-align:left;
  padding:10px 14px;
  font-size:.7rem;
  font-weight:700;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--muted);
  border-bottom:1px solid var(--border);
  white-space:nowrap;
}
.invoice-table tbody tr{
  transition:var(--trans);
}
.invoice-table tbody tr:hover{
  background:rgba(255,255,255,.025);
}
.invoice-table tbody td{
  padding:14px;
  font-size:.88rem;
  color:var(--text);
  border-bottom:1px solid var(--border);
  white-space:nowrap;
}
.invoice-table tbody tr:last-child td{border-bottom:none}

.invoice-table thead th:first-child,
.invoice-table tbody td:first-child{padding-left:0}
.invoice-table thead th:last-child,
.invoice-table tbody td:last-child{padding-right:0}

.invoice-ref{
  font-family:ui-monospace,'Courier New',monospace;
  font-size:.82rem;
  color:var(--accent-2);
  font-weight:600;
}
.invoice-amount{
  font-weight:700;
  color:var(--text);
}
.invoice-action{
  display:inline-flex;
  align-items:center;
  gap:6px;
  font-size:.8rem;
  font-weight:600;
  color:var(--accent-2);
  transition:var(--trans);
}
.invoice-action:hover{color:#7ee5ff;gap:10px}

/* ============================================================
   ACTIONS RAPIDES
   ============================================================ */
.quick-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:16px;
}

.quick-action{
  display:flex;
  flex-direction:column;
  align-items:center;
  gap:10px;
  padding:22px 16px;
  border-radius:14px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  color:var(--text);
  text-align:center;
  transition:var(--trans);
  cursor:pointer;
}
.quick-action i{
  width:44px;height:44px;
  border-radius:12px;
  display:grid;
  place-items:center;
  font-size:1.1rem;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
  transition:var(--trans);
}
.quick-action span{
  font-size:.86rem;
  font-weight:600;
  line-height:1.3;
}
.quick-action:hover{
  transform:translateY(-4px);
  border-color:rgba(108,92,231,.45);
  background:rgba(108,92,231,.07);
}
.quick-action:hover i{
  transform:scale(1.08) rotate(-6deg);
  color:#fff;
  background:var(--grad);
  border-color:transparent;
}

/* ============================================================
   RESPONSIVE (dashboard-spécifique)
   ============================================================ */
@media (max-width:1100px){
  .dash-grid-2{grid-template-columns:1fr}
}

@media (max-width:600px){
  .dash-main .dash-welcome{
    flex-direction:column;
    align-items:stretch;
    gap:18px;
    padding:22px 20px;
  }
  .dash-welcome .btn{width:100%;justify-content:center}

  .dash-main .dash-panel{padding:20px 18px}

  .dash-stats{grid-template-columns:1fr 1fr;gap:14px}
  .stat-card{padding:16px}
  .stat-card-icon{width:42px;height:42px;font-size:1rem}
  .stat-card-num{font-size:1.3rem}

  .quick-grid{grid-template-columns:1fr 1fr;gap:12px}
}

@media (max-width:420px){
  .dash-stats{grid-template-columns:1fr}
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
    <h1>Tableau de bord</h1>
    <p>Vue d'ensemble de votre espace client</p>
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
     WELCOME
     ============================================================ -->
<section class="dash-welcome reveal">
  <div class="dash-welcome-text">
    <span class="section-label">Espace client</span>
    <h2 id="greeting">Bonjour, Jean 👋</h2>
    <p>Voici un aperçu de l'activité de vos projets en cours.</p>
  </div>
  <a href="#" class="btn btn-primary">
    <i class="fa-solid fa-plus"></i>
    Nouveau projet
  </a>
</section>


<!-- ============================================================
     STATS
     ============================================================ -->
<section class="dash-stats">

  <div class="stat-card reveal">
    <div class="stat-card-icon">
      <i class="fa-solid fa-diagram-project"></i>
    </div>
    <div class="stat-card-body">
      <span class="stat-card-label">Projets actifs</span>
      <strong class="stat-card-num"><span data-count="3">0</span></strong>
    </div>
  </div>

  <div class="stat-card reveal d1">
    <div class="stat-card-icon">
      <i class="fa-solid fa-circle-check"></i>
    </div>
    <div class="stat-card-body">
      <span class="stat-card-label">Projets livrés</span>
      <strong class="stat-card-num"><span data-count="8">0</span></strong>
    </div>
  </div>

  <div class="stat-card reveal d2">
    <div class="stat-card-icon">
      <i class="fa-solid fa-file-invoice"></i>
    </div>
    <div class="stat-card-body">
      <span class="stat-card-label">Factures en attente</span>
      <strong class="stat-card-num"><span data-count="2">0</span></strong>
    </div>
  </div>

  <div class="stat-card reveal d3">
    <div class="stat-card-icon">
      <i class="fa-solid fa-comments"></i>
    </div>
    <div class="stat-card-body">
      <span class="stat-card-label">Messages non lus</span>
      <strong class="stat-card-num"><span data-count="4">0</span></strong>
    </div>
  </div>

</section>


<!-- ============================================================
     GRILLE 2 COLONNES
     ============================================================ -->
<div class="dash-grid-2">

  <!-- PROJETS EN COURS -->
  <section class="dash-panel reveal">
    <div class="panel-head">
      <h3>Mes projets en cours</h3>
      <a href="{{ url('/dashboard/projets') }}" class="panel-link">Tout voir →</a>
    </div>

    <div class="project-list">

      <div class="project-row">
        <div class="project-row-head">
          <div class="project-row-title">
            <div class="project-row-icon">
              <i class="fa-solid fa-house"></i>
            </div>
            <div>
              <strong>HomeAccess — Pointage familial</strong>
              <span>Application Web &amp; Mobile</span>
            </div>
          </div>
          <span class="project-row-pct">75%</span>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" data-width="75"></div>
        </div>
        <div class="project-row-foot">
          <span class="badge badge-progress">En cours</span>
          <span><i class="fa-regular fa-calendar"></i>Livraison prévue : 15 mai</span>
        </div>
      </div>

      <div class="project-row">
        <div class="project-row-head">
          <div class="project-row-title">
            <div class="project-row-icon">
              <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <div>
              <strong>MarketPro — E-commerce</strong>
              <span>Application Web</span>
            </div>
          </div>
          <span class="project-row-pct">45%</span>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" data-width="45"></div>
        </div>
        <div class="project-row-foot">
          <span class="badge badge-review">En revue</span>
          <span><i class="fa-regular fa-calendar"></i>Livraison prévue : 30 juin</span>
        </div>
      </div>

      <div class="project-row">
        <div class="project-row-head">
          <div class="project-row-title">
            <div class="project-row-icon">
              <i class="fa-solid fa-mobile-screen-button"></i>
            </div>
            <div>
              <strong>App Sport — Suivi d'activité</strong>
              <span>Application Mobile</span>
            </div>
          </div>
          <span class="project-row-pct">20%</span>
        </div>
        <div class="progress-bar">
          <div class="progress-fill" data-width="20"></div>
        </div>
        <div class="project-row-foot">
          <span class="badge badge-progress">En cours</span>
          <span><i class="fa-regular fa-calendar"></i>Livraison prévue : 20 août</span>
        </div>
      </div>

    </div>
  </section>


  <!-- ACTIVITÉ RÉCENTE -->
  <section class="dash-panel reveal d1">
    <div class="panel-head">
      <h3>Activité récente</h3>
      <a href="#" class="panel-link">Tout voir →</a>
    </div>

    <div class="activity-list">

      <div class="activity-item">
        <div class="activity-icon"><i class="fa-solid fa-code"></i></div>
        <div class="activity-body">
          <p><strong>Nouvelle version</strong> déployée sur HomeAccess</p>
          <span>Il y a 2 heures</span>
        </div>
      </div>

      <div class="activity-item">
        <div class="activity-icon"><i class="fa-solid fa-check"></i></div>
        <div class="activity-body">
          <p><strong>MarketPro</strong> — validation de la phase 2</p>
          <span>Hier, 16:42</span>
        </div>
      </div>

      <div class="activity-item">
        <div class="activity-icon"><i class="fa-solid fa-comment"></i></div>
        <div class="activity-body">
          <p><strong>Nouveau message</strong> de l'équipe</p>
          <span>Hier, 11:20</span>
        </div>
      </div>

      <div class="activity-item">
        <div class="activity-icon"><i class="fa-solid fa-file-invoice"></i></div>
        <div class="activity-body">
          <p><strong>Facture #INV-2024-018</strong> émise</p>
          <span>Il y a 3 jours</span>
        </div>
      </div>

    </div>
  </section>

</div>


<!-- ============================================================
     FACTURES
     ============================================================ -->
<section class="dash-panel reveal">
  <div class="panel-head">
    <h3>Factures récentes</h3>
    <a href="#" class="panel-link">Tout voir →</a>
  </div>

  <div class="invoice-table-wrap">
    <table class="invoice-table">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Date</th>
          <th>Projet</th>
          <th>Montant</th>
          <th>Statut</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="invoice-ref">#INV-2024-021</td>
          <td>12 mai 2024</td>
          <td>HomeAccess</td>
          <td class="invoice-amount">1 250 000 FCFA</td>
          <td><span class="badge badge-pending">En attente</span></td>
          <td><a href="#" class="invoice-action">Voir <i class="fa-solid fa-arrow-right"></i></a></td>
        </tr>
        <tr>
          <td class="invoice-ref">#INV-2024-018</td>
          <td>28 avril 2024</td>
          <td>MarketPro</td>
          <td class="invoice-amount">850 000 FCFA</td>
          <td><span class="badge badge-pending">En attente</span></td>
          <td><a href="#" class="invoice-action">Voir <i class="fa-solid fa-arrow-right"></i></a></td>
        </tr>
        <tr>
          <td class="invoice-ref">#INV-2024-014</td>
          <td>15 avril 2024</td>
          <td>MarketPro</td>
          <td class="invoice-amount">1 500 000 FCFA</td>
          <td><span class="badge badge-done">Payée</span></td>
          <td><a href="#" class="invoice-action">Voir <i class="fa-solid fa-arrow-right"></i></a></td>
        </tr>
        <tr>
          <td class="invoice-ref">#INV-2024-009</td>
          <td>2 avril 2024</td>
          <td>App Sport</td>
          <td class="invoice-amount">650 000 FCFA</td>
          <td><span class="badge badge-done">Payée</span></td>
          <td><a href="#" class="invoice-action">Voir <i class="fa-solid fa-arrow-right"></i></a></td>
        </tr>
      </tbody>
    </table>
  </div>
</section>


<!-- ============================================================
     ACTIONS RAPIDES
     ============================================================ -->
<section class="dash-panel reveal">
  <div class="panel-head">
    <h3>Actions rapides</h3>
  </div>

  <div class="quick-grid">

    <a href="#" class="quick-action">
      <i class="fa-solid fa-plus"></i>
      <span>Demander un devis</span>
    </a>
    <a href="#" class="quick-action">
      <i class="fa-solid fa-comments"></i>
      <span>Contacter l'équipe</span>
    </a>
    <a href="#" class="quick-action">
      <i class="fa-solid fa-download"></i>
      <span>Télécharger mes factures</span>
    </a>
    <a href="#" class="quick-action">
      <i class="fa-solid fa-file-signature"></i>
      <span>Signer un contrat</span>
    </a>
    <a href="#" class="quick-action">
      <i class="fa-solid fa-clock-rotate-left"></i>
      <span>Historique</span>
    </a>
    <a href="#" class="quick-action">
      <i class="fa-solid fa-user-gear"></i>
      <span>Paramètres</span>
    </a>

  </div>
</section>

@endsection


@section('scripts')
<script>
/* ============================================================
   SCRIPTS SPÉCIFIQUES AU DASHBOARD
   (reveal + progress sont déjà dans le layout)
   ============================================================ */

/* Compteurs animés */
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    const el = entry.target;
    const target = parseInt(el.dataset.count, 10);
    const duration = 1400;
    const start = performance.now();

    function update(now) {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.floor(eased * target);
      if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
    counterObserver.unobserve(el);
  });
}, { threshold: 0.5 });

document.querySelectorAll('[data-count]').forEach(el => counterObserver.observe(el));

/* Salutation dynamique */
(function setGreeting() {
  const hour = new Date().getHours();
  let hello = 'Bonsoir';
  if (hour < 12) hello = 'Bonjour';
  else if (hour < 18) hello = 'Bon après-midi';

  const el = document.getElementById('greeting');
  if (el) el.textContent = `${hello}, Jean 👋`;
})();
</script>
@endsection