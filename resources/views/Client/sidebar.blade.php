{{-- ============================================================
     resources/views/Client/side.blade.php
     Layout principal de l'espace client.
     Usage : @extends('Client.side') dans les pages enfants.
     ============================================================ --}}
@php
  $active = $active ?? (
      (request()->routeIs('projet.client')
        || request()->is('dashboard/projets*')
        || request()->is('client/projets*')) ? 'projects'  :
    ( request()->is('dashboard/factures*') || request()->is('client/factures*') ? 'invoices'  :
    ( request()->is('dashboard/messages*') || request()->is('client/messages*') ? 'messages'  :
    ( request()->is('dashboard/profil*')   || request()->is('client/profil*')   ? 'profile'   : 'dashboard' )))
  );
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<title>@yield('title', 'Espace client — DevTeam')</title>

<style>
/* ============================================================
   DASHBOARD LAYOUT (commun)
   ============================================================ */
body.dashboard-body{
  min-height:100vh;
  overflow-x:hidden;
}

.dash-layout{
  display:grid;
  grid-template-columns:260px 1fr;
  min-height:100vh;
}

/* Reset du padding global de style.css sur les <section> du dashboard */
.dash-main section{padding:0}
/* Restaure le padding interne (spécificité > .dash-main section) */
.dash-main .dash-welcome{padding:28px 30px}
.dash-main .dash-panel{padding:24px}

/* ============================================================
   SIDEBAR
   ============================================================ */
.dash-sidebar{
  position:fixed;
  top:0;left:0;bottom:0;
  width:260px;
  z-index:1100;
  display:flex;
  flex-direction:column;
  padding:26px 20px;
  background:rgba(15,21,35,.96);
  border-right:1px solid var(--border);
  backdrop-filter:blur(16px);
  -webkit-backdrop-filter:blur(16px);
  transition:transform .35s cubic-bezier(.4,0,.2,1);
  overflow:hidden;
}

.dash-logo{
  font-size:1.15rem;
  margin-bottom:36px;
  padding-left:6px;
  display:flex;
  align-items:center;
  gap:10px;
  font-weight:800;
  letter-spacing:-.02em;
  color:var(--text);
}
.dash-logo .logo-mark{
  width:32px;height:32px;
  border-radius:11px;
  background:var(--grad);
  display:grid;
  place-items:center;
  font-size:.9rem;
  font-weight:900;
  color:#fff;
  box-shadow:0 6px 18px rgba(108,92,231,.45);
  flex-shrink:0;
}

.dash-nav{
  display:flex;
  flex-direction:column;
  gap:4px;
  flex:1;
  overflow-y:auto;
  overflow-x:hidden;
  padding-right:4px;
  margin-right:-4px;
  scrollbar-width:thin;
  scrollbar-color:rgba(255,255,255,.12) transparent;
}
.dash-nav::-webkit-scrollbar{width:6px}
.dash-nav::-webkit-scrollbar-thumb{
  background:rgba(255,255,255,.12);
  border-radius:100px;
}
.dash-nav::-webkit-scrollbar-track{background:transparent}

.dash-nav-label{
  font-size:.68rem;
  font-weight:700;
  letter-spacing:.18em;
  text-transform:uppercase;
  color:var(--muted);
  padding:0 12px;
  margin-bottom:8px;
  margin-top:8px;
}

.dash-nav-link{
  display:flex;
  align-items:center;
  gap:12px;
  padding:11px 14px;
  border-radius:12px;
  font-size:.9rem;
  font-weight:500;
  color:var(--muted);
  transition:var(--trans);
  position:relative;
  flex-shrink:0;
  text-decoration:none;
}
.dash-nav-link i{
  width:18px;
  text-align:center;
  font-size:.95rem;
}
.dash-nav-link:hover{
  color:var(--text);
  background:rgba(255,255,255,.04);
}
.dash-nav-link.active{
  color:var(--text);
  background:linear-gradient(90deg,rgba(108,92,231,.18),rgba(0,212,255,.06));
}
.dash-nav-link.active::before{
  content:'';
  position:absolute;
  left:0;
  top:50%;
  transform:translateY(-50%);
  width:3px;
  height:20px;
  border-radius:0 3px 3px 0;
  background:var(--grad);
}

.dash-nav-badge{
  margin-left:auto;
  padding:2px 8px;
  border-radius:100px;
  font-size:.7rem;
  font-weight:700;
  background:rgba(108,92,231,.2);
  color:#b8aaff;
}
.dash-nav-badge.unread{
  background:rgba(255,107,157,.22);
  color:#ff8fb3;
}

.dash-sidebar-foot{
  padding-top:16px;
  margin-top:16px;
  border-top:1px solid var(--border);
  display:flex;
  flex-direction:column;
  gap:4px;
  flex-shrink:0;
}
.dash-nav-link.logout{color:var(--muted)}
.dash-nav-link.logout:hover{
  color:#ff8fb3;
  background:rgba(255,107,157,.08);
}

/* ============================================================
   MAIN
   ============================================================ */
.dash-main{
  grid-column:2;
  padding:0 clamp(24px, 3vw, 48px) 60px;
  min-width:0;
}

/* ============================================================
   TOPBAR
   ============================================================ */
header.dash-topbar{
  position:sticky;
  top:0;
  left:auto;
  right:auto;
  padding:22px 0 18px;
  margin:0 0 28px;
  background:rgba(10,14,23,.85);
  border-bottom:1px solid var(--border);
  backdrop-filter:blur(14px);
  -webkit-backdrop-filter:blur(14px);
  box-shadow:none;
  z-index:50;

  display:flex;
  align-items:center;
  gap:20px;
}

.dash-burger{
  display:none;
  width:42px;height:42px;
  border-radius:12px;
  border:1px solid var(--border);
  background:rgba(255,255,255,.04);
  color:var(--text);
  font-size:1rem;
  cursor:pointer;
  transition:var(--trans);
}
.dash-burger:hover{background:rgba(255,255,255,.09)}

.dash-topbar-title{
  flex:1;
  min-width:0;
}
.dash-topbar-title h1{
  font-size:1.35rem;
  font-weight:800;
  letter-spacing:-.02em;
  line-height:1.2;
}
.dash-topbar-title p{
  font-size:.85rem;
  color:var(--muted);
  margin-top:2px;
}

.dash-topbar-actions{
  display:flex;
  align-items:center;
  gap:14px;
  flex-shrink:0;
}

.dash-icon-btn{
  position:relative;
  width:42px;height:42px;
  border-radius:12px;
  border:1px solid var(--border);
  background:rgba(255,255,255,.04);
  color:var(--muted);
  font-size:1rem;
  cursor:pointer;
  transition:var(--trans);
  display:grid;
  place-items:center;
}
.dash-icon-btn:hover{
  color:var(--text);
  border-color:rgba(108,92,231,.4);
  background:rgba(108,92,231,.08);
}
.dash-dot{
  position:absolute;
  top:9px;right:10px;
  width:8px;height:8px;
  border-radius:50%;
  background:#ff6b9d;
  border:2px solid var(--bg-2);
}

.dash-user{
  display:flex;
  align-items:center;
  gap:10px;
  padding:5px 12px 5px 5px;
  border-radius:100px;
  border:1px solid var(--border);
  background:rgba(255,255,255,.03);
  transition:var(--trans);
  cursor:pointer;
}
.dash-user:hover{border-color:rgba(108,92,231,.4)}

.dash-user-avatar{
  width:36px;height:36px;
  border-radius:50%;
  display:grid;
  place-items:center;
  background:var(--grad);
  color:#fff;
  font-weight:800;
  font-size:.82rem;
  letter-spacing:.02em;
  flex-shrink:0;
}
.dash-user-info{
  display:flex;
  flex-direction:column;
  line-height:1.2;
}
.dash-user-info strong{
  font-size:.84rem;
  font-weight:700;
  color:var(--text);
}
.dash-user-info span{
  font-size:.72rem;
  color:var(--muted);
}

/* ============================================================
   BADGES
   ============================================================ */
.badge{
  display:inline-flex;
  align-items:center;
  gap:5px;
  padding:4px 10px;
  border-radius:100px;
  font-size:.7rem;
  font-weight:700;
  letter-spacing:.04em;
  text-transform:uppercase;
  flex-shrink:0;
}
.badge::before{
  content:'';
  width:6px;height:6px;
  border-radius:50%;
}
.badge-progress{
  background:rgba(0,212,255,.12);
  color:#7ee5ff;
  border:1px solid rgba(0,212,255,.3);
}
.badge-progress::before{background:#00d4ff}
.badge-review{
  background:rgba(255,193,7,.12);
  color:#ffd166;
  border:1px solid rgba(255,193,7,.3);
}
.badge-review::before{background:#ffc107}
.badge-done{
  background:rgba(46,204,113,.12);
  color:#7ff0b0;
  border:1px solid rgba(46,204,113,.3);
}
.badge-done::before{background:#2ecc71}
.badge-pending{
  background:rgba(255,107,157,.12);
  color:#ff8fb3;
  border:1px solid rgba(255,107,157,.3);
}
.badge-pending::before{background:#ff6b9d}

/* ============================================================
   BARRES DE PROGRESSION
   ============================================================ */
.progress-bar{
  height:7px;
  border-radius:100px;
  background:rgba(255,255,255,.07);
  overflow:hidden;
}
.progress-fill{
  height:100%;
  width:0;
  border-radius:100px;
  background:var(--grad);
  transition:width 1.4s cubic-bezier(.4,0,.2,1);
}

/* ============================================================
   RESPONSIVE (commun)
   ============================================================ */
@media (max-width:900px){
  .dash-layout{grid-template-columns:1fr}
  .dash-main{
    grid-column:1;
    padding:0 clamp(18px, 3vw, 28px) 50px;
  }

  header.dash-topbar{
    padding:16px 0 14px;
    gap:14px;
    margin-bottom:22px;
  }

  .dash-sidebar{
    transform:translateX(-100%);
    box-shadow:20px 0 60px rgba(0,0,0,.5);
  }
  .dash-sidebar.open{transform:translateX(0)}
  .dash-burger{display:grid}

  .dash-topbar-title h1{font-size:1.15rem}
  .dash-user-info{display:none}
  .dash-user{padding:4px;border-radius:50%}

  body.sidebar-open::after{
    content:'';
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.55);
    backdrop-filter:blur(3px);
    z-index:999;
  }
}

@media (max-width:600px){
  .dash-main{padding:0 18px 44px}
  header.dash-topbar{padding:14px 0 12px;margin-bottom:18px}
}

@media (max-width:420px){
  .dash-main{padding:0 14px 40px}
}
</style>

{{-- Styles spécifiques à la page --}}
@yield('styles')
</head>

<body class="dashboard-body">

<div class="dash-layout">

  {{-- ============================================================
       SIDEBAR
       ============================================================ --}}
  <aside class="dash-sidebar" id="sidebar">

    <a href="{{ url('/') }}" class="logo dash-logo">
      <span class="logo-mark">D</span>
      <span>Dev<span class="gradient-text">Team</span></span>
    </a>

    <nav class="dash-nav">
      <span class="dash-nav-label">Mon espace</span>

      <a href="{{ route('dashboard.client') }}"
         class="dash-nav-link {{ $active === 'dashboard' ? 'active' : '' }}">
        <i class="fa-solid fa-gauge-high"></i>
        Vue d'ensemble
      </a>

      <a href="{{ route('projet.client') }}"
         class="dash-nav-link {{ $active === 'projects' ? 'active' : '' }}">
        <i class="fa-solid fa-diagram-project"></i>
        Mes projets
        <span class="dash-nav-badge">5</span>
      </a>

      <a href="{{ route('factures.client') }}"
         class="dash-nav-link {{ $active === 'invoices' ? 'active' : '' }}">
        <i class="fa-solid fa-file-invoice"></i>
        Factures
        <span class="dash-nav-badge">2</span>
      </a>

      <a href="{{ route('messages.client') }}"
         class="dash-nav-link {{ $active === 'messages' ? 'active' : '' }}">
        <i class="fa-solid fa-comments"></i>
        Messages
        <span class="dash-nav-badge unread">4</span>
      </a>

      <a href=""
         class="dash-nav-link {{ $active === 'profile' ? 'active' : '' }}">
        <i class="fa-solid fa-user"></i>
        Mon profil
      </a>
    </nav>

    <div class="dash-sidebar-foot">
      <a href="#" class="dash-nav-link">
        <i class="fa-solid fa-circle-question"></i>
        Centre d'aide
      </a>
      <a href="{{ url('/logout') }}" class="dash-nav-link logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        Déconnexion
      </a>
    </div>
  </aside>


  {{-- ============================================================
       CONTENU DE LA PAGE
       ============================================================ --}}
  <main class="dash-main">
    @yield('content')
  </main>

</div>

<script>
/* ============================================================
   SCRIPTS COMMUNS (sidebar mobile + reveal + barres de progression)
   ============================================================ */
document.addEventListener('DOMContentLoaded', () => {
  /* 1. Sidebar mobile */
  const dashBurger = document.getElementById('dashBurger');
  const sidebar    = document.getElementById('sidebar');

  if (dashBurger && sidebar) {
    function openSidebar() {
      sidebar.classList.add('open');
      document.body.classList.add('sidebar-open');
      document.body.style.overflow = 'hidden';
      dashBurger.setAttribute('aria-expanded', 'true');
    }
    function closeSidebar() {
      sidebar.classList.remove('open');
      document.body.classList.remove('sidebar-open');
      document.body.style.overflow = '';
      dashBurger.setAttribute('aria-expanded', 'false');
    }

    dashBurger.addEventListener('click', () => {
      sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
    });
    document.addEventListener('click', (e) => {
      if (!document.body.classList.contains('sidebar-open')) return;
      if (sidebar.contains(e.target) || dashBurger.contains(e.target)) return;
      closeSidebar();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && sidebar.classList.contains('open')) closeSidebar();
    });
    sidebar.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        if (window.innerWidth <= 900) closeSidebar();
      });
    });
  }

  /* 2. Reveal au scroll */
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

  document.querySelectorAll('.reveal:not(.visible)').forEach(el => revealObserver.observe(el));

  /* 3. Barres de progression */
  const progressObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const bar = entry.target;
        bar.style.width = bar.dataset.width + '%';
        progressObserver.unobserve(bar);
      }
    });
  }, { threshold: 0.35 });

  document.querySelectorAll('.progress-fill').forEach(bar => progressObserver.observe(bar));
});
</script>

{{-- Scripts spécifiques à la page --}}
@yield('scripts')

</body>
</html>