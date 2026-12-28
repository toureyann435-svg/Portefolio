{{-- ============================================================
     resources/views/Client/factures.blade.php
     Liste et gestion des factures du client.
     ============================================================ --}}
@extends('Client.sidebar')

@section('title', 'Factures — DevTeam')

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
   STATS FINANCIÈRES (4 cartes)
   ============================================================ */
.inv-stats{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:16px;
  margin-bottom:24px;
}

.inv-stat{
  display:flex;
  align-items:center;
  gap:16px;
  padding:20px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  transition:var(--trans);
}
.inv-stat:hover{
  border-color:rgba(108,92,231,.4);
  transform:translateY(-3px);
  box-shadow:0 14px 34px rgba(0,0,0,.35);
}

.inv-stat-icon{
  width:48px;height:48px;
  border-radius:14px;
  display:grid;
  place-items:center;
  font-size:1.15rem;
  flex-shrink:0;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
}
.inv-stat:nth-child(2) .inv-stat-icon{
  background:linear-gradient(135deg,rgba(46,204,113,.22),rgba(0,212,255,.12));
  border-color:rgba(46,204,113,.28);
  color:#7ff0b0;
}
.inv-stat:nth-child(3) .inv-stat-icon{
  background:linear-gradient(135deg,rgba(255,193,7,.22),rgba(240,147,43,.14));
  border-color:rgba(255,193,7,.28);
  color:#ffd166;
}
.inv-stat:nth-child(4) .inv-stat-icon{
  background:linear-gradient(135deg,rgba(255,107,157,.22),rgba(196,69,105,.12));
  border-color:rgba(255,107,157,.28);
  color:#ff8fb3;
}

.inv-stat-body{min-width:0}
.inv-stat-label{
  display:block;
  font-size:.72rem;
  font-weight:600;
  letter-spacing:.08em;
  text-transform:uppercase;
  color:var(--muted);
  margin-bottom:6px;
}
.inv-stat-num{
  font-size:1.4rem;
  font-weight:800;
  line-height:1;
  background:var(--grad);
  -webkit-background-clip:text;
  background-clip:text;
  -webkit-text-fill-color:transparent;
}
.inv-stat-sub{
  display:block;
  font-size:.72rem;
  color:var(--muted);
  margin-top:4px;
}

/* ============================================================
   TOOLBAR (recherche + filtres)
   ============================================================ */
.inv-toolbar{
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
  outline:none;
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
   TABLE FACTURES
   ============================================================ */
.inv-table-card{
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  overflow:hidden;
  transition:var(--trans);
}

.inv-table-wrap{overflow-x:auto}

.inv-table{
  width:100%;
  border-collapse:collapse;
  min-width:820px;
}

.inv-table thead th{
  text-align:left;
  padding:14px 20px;
  font-size:.7rem;
  font-weight:700;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--muted);
  background:rgba(255,255,255,.02);
  border-bottom:1px solid var(--border);
  white-space:nowrap;
}

.inv-table tbody tr{
  transition:var(--trans);
  border-bottom:1px solid var(--border);
}
.inv-table tbody tr:last-child{border-bottom:none}
.inv-table tbody tr:hover{
  background:rgba(108,92,231,.04);
}
.inv-table tbody tr.hide{display:none}

.inv-table tbody td{
  padding:16px 20px;
  font-size:.86rem;
  color:var(--text);
  vertical-align:middle;
}

/* Colonne référence */
.inv-ref{
  display:flex;
  align-items:center;
  gap:12px;
}
.inv-ref-icon{
  width:38px;
  height:38px;
  border-radius:11px;
  display:grid;
  place-items:center;
  font-size:.86rem;
  flex-shrink:0;
  background:linear-gradient(135deg,rgba(108,92,231,.2),rgba(0,212,255,.12));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
}
.inv-ref-info{min-width:0}
.inv-ref-info strong{
  display:block;
  font-family:ui-monospace,'Courier New',monospace;
  font-size:.82rem;
  font-weight:700;
  color:var(--accent-2);
  line-height:1.2;
}
.inv-ref-info span{
  display:block;
  font-size:.72rem;
  color:var(--muted);
  margin-top:2px;
}

/* Colonne projet */
.inv-project strong{
  display:block;
  font-size:.86rem;
  font-weight:600;
  color:var(--text);
  line-height:1.3;
}
.inv-project span{
  display:block;
  font-size:.72rem;
  color:var(--muted);
  margin-top:2px;
}

/* Colonne montant */
.inv-amount{
  font-weight:700;
  font-size:.9rem;
  color:var(--text);
  white-space:nowrap;
}

/* Colonne date */
.inv-date{
  font-size:.82rem;
  color:var(--muted);
  white-space:nowrap;
}
.inv-date strong{
  display:block;
  color:var(--text);
  font-weight:600;
  font-size:.84rem;
}
.inv-date span{
  display:block;
  font-size:.7rem;
  margin-top:2px;
}

/* Actions */
.inv-actions{
  display:flex;
  gap:6px;
  justify-content:flex-end;
}
.inv-action-btn{
  width:36px;
  height:36px;
  border-radius:10px;
  border:1px solid var(--border);
  background:rgba(255,255,255,.04);
  color:var(--muted);
  cursor:pointer;
  transition:var(--trans);
  display:grid;
  place-items:center;
  font-size:.82rem;
  text-decoration:none;
}
.inv-action-btn:hover{
  color:var(--text);
  border-color:rgba(108,92,231,.5);
  background:rgba(108,92,231,.08);
  transform:translateY(-2px);
}
.inv-action-btn.pay{
  background:var(--grad);
  border-color:transparent;
  color:#fff;
  width:auto;
  padding:0 14px;
  gap:6px;
  font-size:.78rem;
  font-weight:600;
  box-shadow:0 6px 18px rgba(108,92,231,.3);
}
.inv-action-btn.pay:hover{
  box-shadow:0 10px 24px rgba(108,92,231,.45);
  transform:translateY(-2px);
}

/* ============================================================
   EMPTY STATE
   ============================================================ */
.inv-empty{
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
.inv-empty.show{display:flex}
.inv-empty i{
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
.inv-empty h3{
  font-size:1.05rem;
  font-weight:700;
  margin-bottom:6px;
}
.inv-empty p{
  color:var(--muted);
  font-size:.88rem;
  max-width:380px;
}

/* ============================================================
   BLOC INFOS / AIDE (bas de page)
   ============================================================ */
.inv-help{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:16px;
  margin-top:24px;
}
.inv-help-card{
  display:flex;
  gap:14px;
  padding:20px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  transition:var(--trans);
}
.inv-help-card:hover{
  border-color:rgba(108,92,231,.4);
  background:var(--card-hover);
}
.inv-help-icon{
  width:44px;
  height:44px;
  border-radius:12px;
  display:grid;
  place-items:center;
  font-size:1.05rem;
  flex-shrink:0;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
}
.inv-help-body{min-width:0}
.inv-help-body h4{
  font-size:.92rem;
  font-weight:700;
  color:var(--text);
  margin-bottom:4px;
}
.inv-help-body p{
  font-size:.82rem;
  color:var(--muted);
  line-height:1.55;
  margin-bottom:8px;
}
.inv-help-body a{
  font-size:.82rem;
  font-weight:600;
  color:var(--accent-2);
  transition:var(--trans);
}
.inv-help-body a:hover{color:#7ee5ff}

/* ============================================================
   MODAL DÉTAIL FACTURE
   ============================================================ */
.inv-modal-overlay{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.65);
  backdrop-filter:blur(4px);
  z-index:2000;
  display:none;
  align-items:center;
  justify-content:center;
  padding:20px;
  opacity:0;
  transition:opacity .3s ease;
}
.inv-modal-overlay.open{
  display:flex;
  opacity:1;
}

.inv-modal{
  width:100%;
  max-width:600px;
  max-height:90vh;
  overflow-y:auto;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  box-shadow:0 30px 80px rgba(0,0,0,.6);
  transform:translateY(20px) scale(.96);
  transition:transform .3s cubic-bezier(.4,0,.2,1);
}
.inv-modal-overlay.open .inv-modal{
  transform:translateY(0) scale(1);
}

.inv-modal-head{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:14px;
  padding:22px 24px;
  border-bottom:1px solid var(--border);
}
.inv-modal-head h3{
  font-size:1.15rem;
  font-weight:800;
  letter-spacing:-.01em;
  color:var(--text);
  margin-bottom:4px;
}
.inv-modal-head p{
  font-size:.82rem;
  color:var(--muted);
  font-family:ui-monospace,'Courier New',monospace;
}
.inv-modal-close{
  width:34px;
  height:34px;
  border-radius:10px;
  border:1px solid var(--border);
  background:rgba(255,255,255,.04);
  color:var(--muted);
  cursor:pointer;
  transition:var(--trans);
  display:grid;
  place-items:center;
  flex-shrink:0;
  font-size:.86rem;
}
.inv-modal-close:hover{
  color:var(--text);
  border-color:rgba(255,107,157,.5);
  background:rgba(255,107,157,.08);
}

.inv-modal-body{
  padding:22px 24px;
}

.inv-modal-meta{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:14px;
  margin-bottom:20px;
}
.inv-modal-meta > div{
  padding:12px 14px;
  border-radius:12px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
}
.inv-modal-meta small{
  display:block;
  font-size:.66rem;
  text-transform:uppercase;
  letter-spacing:.1em;
  color:var(--muted);
  margin-bottom:4px;
}
.inv-modal-meta span{
  font-size:.88rem;
  font-weight:600;
  color:var(--text);
}

.inv-modal-items{
  border-radius:12px;
  overflow:hidden;
  border:1px solid var(--border);
}
.inv-modal-item{
  display:flex;
  justify-content:space-between;
  gap:14px;
  padding:12px 14px;
  border-bottom:1px solid var(--border);
  font-size:.86rem;
}
.inv-modal-item:last-child{border-bottom:none}
.inv-modal-item span:first-child{
  color:var(--text);
  font-weight:500;
}
.inv-modal-item span:last-child{
  color:var(--text);
  font-weight:700;
  white-space:nowrap;
}
.inv-modal-item.total{
  background:rgba(108,92,231,.08);
  font-size:.92rem;
  padding:14px;
}
.inv-modal-item.total span:last-child{
  color:var(--accent-2);
  font-size:1rem;
}

.inv-modal-foot{
  display:flex;
  gap:10px;
  padding:18px 24px;
  border-top:1px solid var(--border);
}
.inv-modal-foot .btn{
  flex:1;
  padding:11px 18px;
  font-size:.86rem;
  justify-content:center;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width:900px){
  .inv-table thead{display:none}
  .inv-table,
  .inv-table tbody,
  .inv-table tr,
  .inv-table td{display:block}
  .inv-table{min-width:0}
  .inv-table tbody tr{
    padding:16px;
    margin-bottom:12px;
    border:1px solid var(--border);
    border-radius:var(--radius);
    background:rgba(255,255,255,.02);
  }
  .inv-table tbody tr:last-child{margin-bottom:0}
  .inv-table tbody td{
    padding:6px 0;
    border:none;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:14px;
  }
  .inv-table tbody td::before{
    content:attr(data-label);
    font-size:.68rem;
    font-weight:700;
    letter-spacing:.1em;
    text-transform:uppercase;
    color:var(--muted);
    flex-shrink:0;
  }
  .inv-table tbody td:first-child{padding-top:0}
  .inv-table tbody td:last-child{padding-bottom:0}
  .inv-ref{
    flex-direction:row-reverse;
    text-align:right;
  }
  .inv-project{text-align:right}
  .inv-actions{justify-content:flex-end}
}

@media (max-width:600px){
  .page-head{
    flex-direction:column;
    align-items:stretch;
  }
  .page-head .btn{width:100%;justify-content:center}

  .inv-stats{grid-template-columns:1fr 1fr;gap:12px}
  .inv-stat{padding:14px}
  .inv-stat-icon{width:40px;height:40px;font-size:1rem}
  .inv-stat-num{font-size:1.1rem}

  .inv-toolbar{
    flex-direction:column;
    align-items:stretch;
    gap:12px;
  }
  .search-box{min-width:0}
  .filter-pills{overflow-x:auto;flex-wrap:nowrap;padding-bottom:2px}
  .filter-pill{flex-shrink:0}

  .inv-modal{max-height:95vh}
  .inv-modal-meta{grid-template-columns:1fr}
  .inv-modal-foot{flex-wrap:wrap}
  .inv-modal-foot .btn{flex:1 1 100%}
}

@media (max-width:420px){
  .inv-stats{grid-template-columns:1fr}
  .inv-action-btn.pay{width:36px;padding:0;font-size:0}
  .inv-action-btn.pay i{font-size:.86rem;margin:0}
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
    <h1>Factures</h1>
    <p>Consultez, téléchargez et réglez vos factures</p>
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
    <span class="section-label">Facturation</span>
    <h2>Vos <span class="gradient-text">factures</span></h2>
    <p>Historique complet de vos paiements et de vos factures en cours.</p>
  </div>
  <a href="#" class="btn btn-primary">
    <i class="fa-solid fa-download"></i>
    Tout télécharger
  </a>
</div>


<!-- ============================================================
     STATS FINANCIÈRES
     ============================================================ -->
<section class="inv-stats">

  <div class="inv-stat reveal">
    <div class="inv-stat-icon">
      <i class="fa-solid fa-sack-dollar"></i>
    </div>
    <div class="inv-stat-body">
      <span class="inv-stat-label">Total facturé</span>
      <strong class="inv-stat-num">4 250 000 F</strong>
      <span class="inv-stat-sub">6 factures · 2024</span>
    </div>
  </div>

  <div class="inv-stat reveal d1">
    <div class="inv-stat-icon">
      <i class="fa-solid fa-circle-check"></i>
    </div>
    <div class="inv-stat-body">
      <span class="inv-stat-label">Total payé</span>
      <strong class="inv-stat-num">2 150 000 F</strong>
      <span class="inv-stat-sub">4 factures réglées</span>
    </div>
  </div>

  <div class="inv-stat reveal d2">
    <div class="inv-stat-icon">
      <i class="fa-solid fa-hourglass-half"></i>
    </div>
    <div class="inv-stat-body">
      <span class="inv-stat-label">En attente</span>
      <strong class="inv-stat-num">2 100 000 F</strong>
      <span class="inv-stat-sub">2 factures à régler</span>
    </div>
  </div>

  <div class="inv-stat reveal d3">
    <div class="inv-stat-icon">
      <i class="fa-solid fa-triangle-exclamation"></i>
    </div>
    <div class="inv-stat-body">
      <span class="inv-stat-label">En retard</span>
      <strong class="inv-stat-num">0 F</strong>
      <span class="inv-stat-sub">Aucune facture échue</span>
    </div>
  </div>

</section>


<!-- ============================================================
     TOOLBAR
     ============================================================ -->
<div class="inv-toolbar reveal d1">
  <div class="search-box">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input type="search" id="invSearch"
           placeholder="Rechercher une facture, un projet…"
           autocomplete="off">
  </div>

  <div class="filter-pills" id="filterPills">
    <button class="filter-pill active" data-status-filter="all">
      Toutes <span class="count">6</span>
    </button>
    <button class="filter-pill" data-status-filter="paid">
      Payées <span class="count">4</span>
    </button>
    <button class="filter-pill" data-status-filter="pending">
      En attente <span class="count">2</span>
    </button>
    <button class="filter-pill" data-status-filter="overdue">
      En retard <span class="count">0</span>
    </button>
  </div>
</div>


<!-- ============================================================
     TABLE FACTURES
     ============================================================ -->
<div class="inv-table-card reveal">

  <div class="inv-table-wrap">
    <table class="inv-table" id="invTable">
      <thead>
        <tr>
          <th>Référence</th>
          <th>Projet</th>
          <th>Date</th>
          <th>Montant</th>
          <th>Statut</th>
          <th style="text-align:right">Actions</th>
        </tr>
      </thead>
      <tbody>

        <!-- FACTURE 1 -->
        <tr class="inv-row" data-status="pending">
          <td data-label="Référence">
            <div class="inv-ref">
              <div class="inv-ref-icon">
                <i class="fa-solid fa-file-invoice"></i>
              </div>
              <div class="inv-ref-info">
                <strong>#INV-2024-021</strong>
                <span>Acompte 50%</span>
              </div>
            </div>
          </td>
          <td data-label="Projet">
            <div class="inv-project">
              <strong>HomeAccess</strong>
              <span>App Web &amp; Mobile</span>
            </div>
          </td>
          <td data-label="Date">
            <div class="inv-date">
              <strong>12 mai 2024</strong>
              <span>Échéance : 26 mai</span>
            </div>
          </td>
          <td data-label="Montant">
            <span class="inv-amount">1 250 000 FCFA</span>
          </td>
          <td data-label="Statut">
            <span class="badge badge-pending">En attente</span>
          </td>
          <td data-label="Actions">
            <div class="inv-actions">
              <button class="inv-action-btn" data-modal="inv1" aria-label="Voir la facture">
                <i class="fa-regular fa-eye"></i>
              </button>
              <a href="#" class="inv-action-btn" aria-label="Télécharger">
                <i class="fa-solid fa-download"></i>
              </a>
              <a href="#" class="inv-action-btn pay">
                <i class="fa-solid fa-credit-card"></i>
                Payer
              </a>
            </div>
          </td>
        </tr>

        <!-- FACTURE 2 -->
        <tr class="inv-row" data-status="pending">
          <td data-label="Référence">
            <div class="inv-ref">
              <div class="inv-ref-icon">
                <i class="fa-solid fa-file-invoice"></i>
              </div>
              <div class="inv-ref-info">
                <strong>#INV-2024-018</strong>
                <span>2<sup>e</sup> versement</span>
              </div>
            </div>
          </td>
          <td data-label="Projet">
            <div class="inv-project">
              <strong>MarketPro</strong>
              <span>App Web</span>
            </div>
          </td>
          <td data-label="Date">
            <div class="inv-date">
              <strong>28 avril 2024</strong>
              <span>Échéance : 12 mai</span>
            </div>
          </td>
          <td data-label="Montant">
            <span class="inv-amount">850 000 FCFA</span>
          </td>
          <td data-label="Statut">
            <span class="badge badge-pending">En attente</span>
          </td>
          <td data-label="Actions">
            <div class="inv-actions">
              <button class="inv-action-btn" data-modal="inv2" aria-label="Voir la facture">
                <i class="fa-regular fa-eye"></i>
              </button>
              <a href="#" class="inv-action-btn" aria-label="Télécharger">
                <i class="fa-solid fa-download"></i>
              </a>
              <a href="#" class="inv-action-btn pay">
                <i class="fa-solid fa-credit-card"></i>
                Payer
              </a>
            </div>
          </td>
        </tr>

        <!-- FACTURE 3 -->
        <tr class="inv-row" data-status="paid">
          <td data-label="Référence">
            <div class="inv-ref">
              <div class="inv-ref-icon">
                <i class="fa-solid fa-file-invoice"></i>
              </div>
              <div class="inv-ref-info">
                <strong>#INV-2024-014</strong>
                <span>Acompte 30%</span>
              </div>
            </div>
          </td>
          <td data-label="Projet">
            <div class="inv-project">
              <strong>MarketPro</strong>
              <span>App Web</span>
            </div>
          </td>
          <td data-label="Date">
            <div class="inv-date">
              <strong>15 avril 2024</strong>
              <span>Payée le 18 avril</span>
            </div>
          </td>
          <td data-label="Montant">
            <span class="inv-amount">1 500 000 FCFA</span>
          </td>
          <td data-label="Statut">
            <span class="badge badge-done">Payée</span>
          </td>
          <td data-label="Actions">
            <div class="inv-actions">
              <button class="inv-action-btn" data-modal="inv3" aria-label="Voir la facture">
                <i class="fa-regular fa-eye"></i>
              </button>
              <a href="#" class="inv-action-btn" aria-label="Télécharger">
                <i class="fa-solid fa-download"></i>
              </a>
            </div>
          </td>
        </tr>

        <!-- FACTURE 4 -->
        <tr class="inv-row" data-status="paid">
          <td data-label="Référence">
            <div class="inv-ref">
              <div class="inv-ref-icon">
                <i class="fa-solid fa-file-invoice"></i>
              </div>
              <div class="inv-ref-info">
                <strong>#INV-2024-009</strong>
                <span>Solde</span>
              </div>
            </div>
          </td>
          <td data-label="Projet">
            <div class="inv-project">
              <strong>App Sport</strong>
              <span>App Mobile</span>
            </div>
          </td>
          <td data-label="Date">
            <div class="inv-date">
              <strong>2 avril 2024</strong>
              <span>Payée le 5 avril</span>
            </div>
          </td>
          <td data-label="Montant">
            <span class="inv-amount">650 000 FCFA</span>
          </td>
          <td data-label="Statut">
            <span class="badge badge-done">Payée</span>
          </td>
          <td data-label="Actions">
            <div class="inv-actions">
              <button class="inv-action-btn" data-modal="inv4" aria-label="Voir la facture">
                <i class="fa-regular fa-eye"></i>
              </button>
              <a href="#" class="inv-action-btn" aria-label="Télécharger">
                <i class="fa-solid fa-download"></i>
              </a>
            </div>
          </td>
        </tr>

        <!-- FACTURE 5 -->
        <tr class="inv-row" data-status="paid">
          <td data-label="Référence">
            <div class="inv-ref">
              <div class="inv-ref-icon">
                <i class="fa-solid fa-file-invoice"></i>
              </div>
              <div class="inv-ref-info">
                <strong>#INV-2024-005</strong>
                <span>1<sup>er</sup> versement</span>
              </div>
            </div>
          </td>
          <td data-label="Projet">
            <div class="inv-project">
              <strong>MediBook</strong>
              <span>App Web</span>
            </div>
          </td>
          <td data-label="Date">
            <div class="inv-date">
              <strong>10 mars 2024</strong>
              <span>Payée le 12 mars</span>
            </div>
          </td>
          <td data-label="Montant">
            <span class="inv-amount">900 000 FCFA</span>
          </td>
          <td data-label="Statut">
            <span class="badge badge-done">Payée</span>
          </td>
          <td data-label="Actions">
            <div class="inv-actions">
              <button class="inv-action-btn" data-modal="inv5" aria-label="Voir la facture">
                <i class="fa-regular fa-eye"></i>
              </button>
              <a href="#" class="inv-action-btn" aria-label="Télécharger">
                <i class="fa-solid fa-download"></i>
              </a>
            </div>
          </td>
        </tr>

        <!-- FACTURE 6 -->
        <tr class="inv-row" data-status="paid">
          <td data-label="Référence">
            <div class="inv-ref">
              <div class="inv-ref-icon">
                <i class="fa-solid fa-file-invoice"></i>
              </div>
              <div class="inv-ref-info">
                <strong>#INV-2024-002</strong>
                <span>Solde</span>
              </div>
            </div>
          </td>
          <td data-label="Projet">
            <div class="inv-project">
              <strong>ChatApp</strong>
              <span>App Web</span>
            </div>
          </td>
          <td data-label="Date">
            <div class="inv-date">
              <strong>18 février 2024</strong>
              <span>Payée le 20 février</span>
            </div>
          </td>
          <td data-label="Montant">
            <span class="inv-amount">600 000 FCFA</span>
          </td>
          <td data-label="Statut">
            <span class="badge badge-done">Payée</span>
          </td>
          <td data-label="Actions">
            <div class="inv-actions">
              <button class="inv-action-btn" data-modal="inv6" aria-label="Voir la facture">
                <i class="fa-regular fa-eye"></i>
              </button>
              <a href="#" class="inv-action-btn" aria-label="Télécharger">
                <i class="fa-solid fa-download"></i>
              </a>
            </div>
          </td>
        </tr>

      </tbody>
    </table>
  </div>

</div>


<!-- ============================================================
     EMPTY STATE
     ============================================================ -->
<div class="inv-empty" id="invEmpty">
  <i class="fa-solid fa-file-invoice"></i>
  <h3>Aucune facture ne correspond</h3>
  <p>Essayez de modifier votre recherche ou de changer de filtre.</p>
</div>


<!-- ============================================================
     BLOC AIDE / INFOS
     ============================================================ -->
<section class="inv-help">

  <div class="inv-help-card reveal">
    <div class="inv-help-icon">
      <i class="fa-solid fa-credit-card"></i>
    </div>
    <div class="inv-help-body">
      <h4>Moyens de paiement</h4>
      <p>Réglez vos factures par carte bancaire, Mobile Money ou virement.</p>
      <a href="#">Configurer un moyen de paiement →</a>
    </div>
  </div>

  <div class="inv-help-card reveal d1">
    <div class="inv-help-icon">
      <i class="fa-solid fa-file-signature"></i>
    </div>
    <div class="inv-help-body">
      <h4>Informations de facturation</h4>
      <p>Vérifiez votre raison sociale, votre adresse et votre N° de TVA.</p>
      <a href="#">Modifier mes informations →</a>
    </div>
  </div>

  <div class="inv-help-card reveal d2">
    <div class="inv-help-icon">
      <i class="fa-solid fa-circle-question"></i>
    </div>
    <div class="inv-help-body">
      <h4>Une question sur une facture ?</h4>
      <p>Notre équipe comptable vous répond sous 24 h ouvrées.</p>
      <a href="{{ url('/dashboard/messages') }}">Contacter le support →</a>
    </div>
  </div>

</section>


<!-- ============================================================
     MODALES DÉTAIL FACTURE
     ============================================================ -->

<!-- Modal 1 : HomeAccess -->
<div class="inv-modal-overlay" id="inv1">
  <div class="inv-modal">
    <div class="inv-modal-head">
      <div>
        <h3>Facture #INV-2024-021</h3>
        <p>Émise le 12 mai 2024</p>
      </div>
      <button class="inv-modal-close" data-close-modal aria-label="Fermer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="inv-modal-body">
      <div class="inv-modal-meta">
        <div><small>Projet</small><span>HomeAccess</span></div>
        <div><small>Échéance</small><span>26 mai 2024</span></div>
        <div><small>Type</small><span>Acompte 50%</span></div>
        <div><small>Statut</small><span style="color:#ff8fb3">En attente</span></div>
      </div>
      <div class="inv-modal-items">
        <div class="inv-modal-item">
          <span>Développement API Laravel</span>
          <span>600 000 FCFA</span>
        </div>
        <div class="inv-modal-item">
          <span>Application mobile Flutter</span>
          <span>500 000 FCFA</span>
        </div>
        <div class="inv-modal-item">
          <span>Intégration QR Code</span>
          <span>100 000 FCFA</span>
        </div>
        <div class="inv-modal-item">
          <span>Tests &amp; déploiement</span>
          <span>50 000 FCFA</span>
        </div>
        <div class="inv-modal-item total">
          <span>Total TTC</span>
          <span>1 250 000 FCFA</span>
        </div>
      </div>
    </div>
    <div class="inv-modal-foot">
      <a href="#" class="btn btn-ghost">
        <i class="fa-solid fa-download"></i>
        Télécharger PDF
      </a>
      <a href="#" class="btn btn-primary">
        <i class="fa-solid fa-credit-card"></i>
        Payer maintenant
      </a>
    </div>
  </div>
</div>

<!-- Modal 2 : MarketPro (pending) -->
<div class="inv-modal-overlay" id="inv2">
  <div class="inv-modal">
    <div class="inv-modal-head">
      <div>
        <h3>Facture #INV-2024-018</h3>
        <p>Émise le 28 avril 2024</p>
      </div>
      <button class="inv-modal-close" data-close-modal aria-label="Fermer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="inv-modal-body">
      <div class="inv-modal-meta">
        <div><small>Projet</small><span>MarketPro</span></div>
        <div><small>Échéance</small><span>12 mai 2024</span></div>
        <div><small>Type</small><span>2ᵉ versement</span></div>
        <div><small>Statut</small><span style="color:#ff8fb3">En attente</span></div>
      </div>
      <div class="inv-modal-items">
        <div class="inv-modal-item">
          <span>Développement back-office</span>
          <span>500 000 FCFA</span>
        </div>
        <div class="inv-modal-item">
          <span>Intégration paiement</span>
          <span>350 000 FCFA</span>
        </div>
        <div class="inv-modal-item total">
          <span>Total TTC</span>
          <span>850 000 FCFA</span>
        </div>
      </div>
    </div>
    <div class="inv-modal-foot">
      <a href="#" class="btn btn-ghost">
        <i class="fa-solid fa-download"></i>
        Télécharger PDF
      </a>
      <a href="#" class="btn btn-primary">
        <i class="fa-solid fa-credit-card"></i>
        Payer maintenant
      </a>
    </div>
  </div>
</div>

<!-- Modal 3 : MarketPro (paid) -->
<div class="inv-modal-overlay" id="inv3">
  <div class="inv-modal">
    <div class="inv-modal-head">
      <div>
        <h3>Facture #INV-2024-014</h3>
        <p>Émise le 15 avril 2024</p>
      </div>
      <button class="inv-modal-close" data-close-modal aria-label="Fermer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="inv-modal-body">
      <div class="inv-modal-meta">
        <div><small>Projet</small><span>MarketPro</span></div>
        <div><small>Payée le</small><span>18 avril 2024</span></div>
        <div><small>Type</small><span>Acompte 30%</span></div>
        <div><small>Statut</small><span style="color:#7ff0b0">Payée</span></div>
      </div>
      <div class="inv-modal-items">
        <div class="inv-modal-item">
          <span>Cadrage &amp; spécifications</span>
          <span>400 000 FCFA</span>
        </div>
        <div class="inv-modal-item">
          <span>Design UI/UX complet</span>
          <span>600 000 FCFA</span>
        </div>
        <div class="inv-modal-item">
          <span>Architecture technique</span>
          <span>500 000 FCFA</span>
        </div>
        <div class="inv-modal-item total">
          <span>Total TTC</span>
          <span>1 500 000 FCFA</span>
        </div>
      </div>
    </div>
    <div class="inv-modal-foot">
      <a href="#" class="btn btn-ghost">
        <i class="fa-solid fa-download"></i>
        Télécharger PDF
      </a>
    </div>
  </div>
</div>

<!-- Modal 4 : App Sport (paid) -->
<div class="inv-modal-overlay" id="inv4">
  <div class="inv-modal">
    <div class="inv-modal-head">
      <div>
        <h3>Facture #INV-2024-009</h3>
        <p>Émise le 2 avril 2024</p>
      </div>
      <button class="inv-modal-close" data-close-modal aria-label="Fermer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="inv-modal-body">
      <div class="inv-modal-meta">
        <div><small>Projet</small><span>App Sport</span></div>
        <div><small>Payée le</small><span>5 avril 2024</span></div>
        <div><small>Type</small><span>Solde</span></div>
        <div><small>Statut</small><span style="color:#7ff0b0">Payée</span></div>
      </div>
      <div class="inv-modal-items">
        <div class="inv-modal-item">
          <span>Développement Flutter</span>
          <span>650 000 FCFA</span>
        </div>
        <div class="inv-modal-item total">
          <span>Total TTC</span>
          <span>650 000 FCFA</span>
        </div>
      </div>
    </div>
    <div class="inv-modal-foot">
      <a href="#" class="btn btn-ghost">
        <i class="fa-solid fa-download"></i>
        Télécharger PDF
      </a>
    </div>
  </div>
</div>

<!-- Modal 5 : MediBook (paid) -->
<div class="inv-modal-overlay" id="inv5">
  <div class="inv-modal">
    <div class="inv-modal-head">
      <div>
        <h3>Facture #INV-2024-005</h3>
        <p>Émise le 10 mars 2024</p>
      </div>
      <button class="inv-modal-close" data-close-modal aria-label="Fermer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="inv-modal-body">
      <div class="inv-modal-meta">
        <div><small>Projet</small><span>MediBook</span></div>
        <div><small>Payée le</small><span>12 mars 2024</span></div>
        <div><small>Type</small><span>1ᵉʳ versement</span></div>
        <div><small>Statut</small><span style="color:#7ff0b0">Payée</span></div>
      </div>
      <div class="inv-modal-items">
        <div class="inv-modal-item">
          <span>Modélisation MERISE</span>
          <span>300 000 FCFA</span>
        </div>
        <div class="inv-modal-item">
          <span>Développement Laravel</span>
          <span>600 000 FCFA</span>
        </div>
        <div class="inv-modal-item total">
          <span>Total TTC</span>
          <span>900 000 FCFA</span>
        </div>
      </div>
    </div>
    <div class="inv-modal-foot">
      <a href="#" class="btn btn-ghost">
        <i class="fa-solid fa-download"></i>
        Télécharger PDF
      </a>
    </div>
  </div>
</div>

<!-- Modal 6 : ChatApp (paid) -->
<div class="inv-modal-overlay" id="inv6">
  <div class="inv-modal">
    <div class="inv-modal-head">
      <div>
        <h3>Facture #INV-2024-002</h3>
        <p>Émise le 18 février 2024</p>
      </div>
      <button class="inv-modal-close" data-close-modal aria-label="Fermer">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="inv-modal-body">
      <div class="inv-modal-meta">
        <div><small>Projet</small><span>ChatApp</span></div>
        <div><small>Payée le</small><span>20 février 2024</span></div>
        <div><small>Type</small><span>Solde</span></div>
        <div><small>Statut</small><span style="color:#7ff0b0">Payée</span></div>
      </div>
      <div class="inv-modal-items">
        <div class="inv-modal-item">
          <span>Développement API chat</span>
          <span>600 000 FCFA</span>
        </div>
        <div class="inv-modal-item total">
          <span>Total TTC</span>
          <span>600 000 FCFA</span>
        </div>
      </div>
    </div>
    <div class="inv-modal-foot">
      <a href="#" class="btn btn-ghost">
        <i class="fa-solid fa-download"></i>
        Télécharger PDF
      </a>
    </div>
  </div>
</div>

@endsection


@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

  /* ============================================================
     1. FILTRES + RECHERCHE
     ============================================================ */
  const invRows    = Array.from(document.querySelectorAll('.inv-row'));
  const filterPills = Array.from(document.querySelectorAll('.filter-pill'));
  const searchInput = document.getElementById('invSearch');
  const emptyState  = document.getElementById('invEmpty');
  const tableCard   = document.querySelector('.inv-table-card');

  let activeStatus = 'all';
  let searchQuery  = '';

  function applyFilters() {
    let visibleCount = 0;

    invRows.forEach(row => {
      const status = row.dataset.status;
      const text   = row.textContent.toLowerCase();

      const matchesStatus = activeStatus === 'all' || status === activeStatus;
      const matchesSearch = !searchQuery || text.includes(searchQuery);

      const show = matchesStatus && matchesSearch;
      row.classList.toggle('hide', !show);
      if (show) visibleCount++;
    });

    // Cache la table si aucun résultat
    if (tableCard) tableCard.style.display = visibleCount === 0 ? 'none' : '';
    if (emptyState) emptyState.classList.toggle('show', visibleCount === 0);
  }

  function setActiveStatus(status) {
    activeStatus = status;
    filterPills.forEach(p => p.classList.toggle('active', p.dataset.statusFilter === status));
    applyFilters();
  }

  filterPills.forEach(pill => {
    pill.addEventListener('click', () => setActiveStatus(pill.dataset.statusFilter));
  });

  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      searchQuery = e.target.value.trim().toLowerCase();
      applyFilters();
    });
  }

  /* ============================================================
     2. MODALES DE DÉTAIL
     ============================================================ */
  const modalTriggers = document.querySelectorAll('[data-modal]');
  const modalCloses   = document.querySelectorAll('[data-close-modal]');

  function openModal(id) {
    const overlay = document.getElementById(id);
    if (!overlay) return;
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeAllModals() {
    document.querySelectorAll('.inv-modal-overlay.open').forEach(el => {
      el.classList.remove('open');
    });
    document.body.style.overflow = '';
  }

  modalTriggers.forEach(btn => {
    btn.addEventListener('click', () => openModal(btn.dataset.modal));
  });

  modalCloses.forEach(btn => {
    btn.addEventListener('click', closeAllModals);
  });

  // Fermer en cliquant sur l'overlay
  document.querySelectorAll('.inv-modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', (e) => {
      if (e.target === overlay) closeAllModals();
    });
  });

  // Fermer avec Escape
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeAllModals();
  });

});
</script>
@endsection