<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<title>Nos projets — DevTeam | Portfolio de l'équipe</title>
<meta name="description" content="Découvrez les projets réalisés par l'équipe DevTeam : applications web, mobiles, API REST et gestion de projet.">
<style>
/* ============================================================
   VARIABLES & RESET — identiques aux autres pages
   ============================================================ */
:root{
  --bg:#0a0e17;
  --bg-2:#0f1523;
  --card:#141b2b;
  --card-hover:#1a2336;
  --border:rgba(255,255,255,.08);
  --text:#e8edf7;
  --muted:#93a0b8;
  --accent:#6c5ce7;
  --accent-2:#00d4ff;
  --accent-3:#ff6b9d;
  --grad:linear-gradient(120deg,#6c5ce7,#00d4ff);
  --radius:18px;
  --shadow:0 18px 45px rgba(0,0,0,.45);
  --trans:.35s cubic-bezier(.4,0,.2,1);
}

*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:85px}
body{
  font-family:'Segoe UI',system-ui,-apple-system,'Helvetica Neue',sans-serif;
  background:var(--bg);
  color:var(--text);
  line-height:1.7;
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}
body::before{
  content:'';
  position:fixed;
  inset:0;
  background:
    radial-gradient(650px circle at 12% 8%,rgba(108,92,231,.16),transparent 55%),
    radial-gradient(650px circle at 88% 85%,rgba(0,212,255,.12),transparent 55%);
  pointer-events:none;
  z-index:-1;
}
img{max-width:100%;display:block}
a{text-decoration:none;color:inherit}
ul{list-style:none}
button,input,textarea,select{font-family:inherit;font-size:inherit;outline:none}

/* ============================================================
   UTILITAIRES
   ============================================================ */
.container{width:100%;max-width:1160px;margin:0 auto;padding:0 24px}
section{padding:105px 0;position:relative}

.gradient-text{
  background:var(--grad);
  -webkit-background-clip:text;
  background-clip:text;
  -webkit-text-fill-color:transparent;
  color:transparent;
}

.section-head{text-align:center;max-width:680px;margin:0 auto 60px}

.section-label{
  display:inline-block;
  font-size:.78rem;
  font-weight:700;
  letter-spacing:.22em;
  text-transform:uppercase;
  color:var(--accent-2);
  margin-bottom:12px;
  padding:6px 16px;
  border:1px solid rgba(0,212,255,.25);
  border-radius:100px;
  background:rgba(0,212,255,.06);
}

.section-head h2{
  font-size:clamp(1.9rem,4.2vw,2.75rem);
  font-weight:800;
  line-height:1.2;
  margin-bottom:16px;
  letter-spacing:-.02em;
}
.section-head p{color:var(--muted);font-size:1.02rem}

/* Boutons */
.btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:9px;
  padding:14px 30px;
  border-radius:100px;
  font-weight:600;
  font-size:.95rem;
  cursor:pointer;
  border:1px solid transparent;
  transition:var(--trans);
  white-space:nowrap;
}
.btn-primary{
  background:var(--grad);
  color:#fff;
  box-shadow:0 10px 30px rgba(108,92,231,.35);
}
.btn-primary:hover{transform:translateY(-3px);box-shadow:0 16px 40px rgba(108,92,231,.5)}
.btn-ghost{
  background:rgba(255,255,255,.04);
  border-color:var(--border);
  color:var(--text);
}
.btn-ghost:hover{
  background:rgba(255,255,255,.09);
  border-color:rgba(108,92,231,.5);
  transform:translateY(-3px);
}

/* Reveal */
.reveal{opacity:0;transform:translateY(38px);transition:opacity .8s ease,transform .8s cubic-bezier(.4,0,.2,1)}
.reveal.visible{opacity:1;transform:translateY(0)}
.reveal.d1{transition-delay:.1s}
.reveal.d2{transition-delay:.2s}
.reveal.d3{transition-delay:.3s}
.reveal.d4{transition-delay:.4s}

/* ============================================================
   NAVIGATION
   ============================================================ */
header{
  position:fixed;
  top:0;left:0;right:0;
  z-index:1000;
  transition:var(--trans);
  padding:18px 0;
}
header.scrolled{
  padding:10px 0;
  background:rgba(10,14,23,.82);
  backdrop-filter:blur(16px);
  -webkit-backdrop-filter:blur(16px);
  border-bottom:1px solid var(--border);
}
.nav{display:flex;align-items:center;justify-content:space-between}

.logo{
  font-size:1.28rem;
  font-weight:800;
  letter-spacing:-.02em;
  display:flex;
  align-items:center;
  gap:10px;
}
.logo-mark{
  width:36px;height:36px;
  border-radius:11px;
  background:var(--grad);
  display:grid;
  place-items:center;
  font-size:1rem;
  font-weight:900;
  color:#fff;
  box-shadow:0 6px 18px rgba(108,92,231,.45);
}

.nav-links{display:flex;align-items:center;gap:6px}
.nav-links a{
  padding:9px 15px;
  border-radius:100px;
  font-size:.9rem;
  font-weight:500;
  color:var(--muted);
  transition:var(--trans);
  position:relative;
}
.nav-links a:hover{color:var(--text);background:rgba(255,255,255,.05)}
.nav-links a.active{color:var(--text);background:rgba(108,92,231,.16)}

.nav-cta{
  margin-left:10px;
  padding:10px 22px !important;
  background:var(--grad) !important;
  color:#fff !important;
  font-weight:600;
  box-shadow:0 8px 22px rgba(108,92,231,.35);
}
.nav-cta:hover{transform:translateY(-2px)}

.burger{
  display:none;
  flex-direction:column;
  gap:5px;
  background:none;
  border:none;
  cursor:pointer;
  padding:8px;
  z-index:1100;
}
.burger span{display:block;width:25px;height:2.5px;border-radius:3px;background:var(--text);transition:var(--trans)}
.burger.open span:nth-child(1){transform:translateY(7.5px) rotate(45deg)}
.burger.open span:nth-child(2){opacity:0;transform:scaleX(0)}
.burger.open span:nth-child(3){transform:translateY(-7.5px) rotate(-45deg)}

/* ============================================================
   HERO PROJETS
   ============================================================ */
#hero-projets{
  min-height:70vh;
  display:flex;
  align-items:center;
  padding-top:150px;
  padding-bottom:70px;
  text-align:center;
}

.hero-inner{
  max-width:820px;
  margin:0 auto;
}

.hero-badge{
  display:inline-flex;
  align-items:center;
  gap:9px;
  padding:8px 18px;
  border-radius:100px;
  background:rgba(108,92,231,.12);
  border:1px solid rgba(108,92,231,.3);
  font-size:.83rem;
  font-weight:600;
  color:#b8aaff;
  margin-bottom:26px;
}

.dot-live{
  width:8px;height:8px;
  border-radius:50%;
  background:#2ecc71;
  box-shadow:0 0 0 0 rgba(46,204,113,.7);
  animation:pulse 2s infinite;
}
@keyframes pulse{
  0%{box-shadow:0 0 0 0 rgba(46,204,113,.7)}
  70%{box-shadow:0 0 0 10px rgba(46,204,113,0)}
  100%{box-shadow:0 0 0 0 rgba(46,204,113,0)}
}

.hero-title{
  font-size:clamp(2.2rem,5.2vw,3.6rem);
  font-weight:900;
  line-height:1.1;
  letter-spacing:-.035em;
  margin-bottom:22px;
}

.hero-desc{
  color:var(--muted);
  font-size:clamp(1rem,1.8vw,1.15rem);
  max-width:640px;
  margin:0 auto 40px;
}

.hero-stats{
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:48px;
  padding-top:32px;
  border-top:1px solid var(--border);
  max-width:680px;
  margin:0 auto;
}
.hero-stats > div{text-align:center}
.stat-num{
  font-size:2rem;
  font-weight:800;
  line-height:1;
  background:var(--grad);
  -webkit-background-clip:text;
  background-clip:text;
  -webkit-text-fill-color:transparent;
}
.stat-label{
  font-size:.78rem;
  color:var(--muted);
  text-transform:uppercase;
  letter-spacing:.12em;
  margin-top:8px;
}

/* ============================================================
   PROJETS
   ============================================================ */
#projets{background:var(--bg-2)}

/* Filtres */
.filters{
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:10px;
  margin-bottom:46px;
}
.filter-btn{
  padding:10px 24px;
  border-radius:100px;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--muted);
  font-size:.88rem;
  font-weight:600;
  cursor:pointer;
  transition:var(--trans);
  display:inline-flex;
  align-items:center;
  gap:8px;
}
.filter-btn:hover{color:var(--text);border-color:rgba(108,92,231,.45)}
.filter-btn.active{
  background:var(--grad);
  color:#fff;
  border-color:transparent;
  box-shadow:0 8px 24px rgba(108,92,231,.35);
}
.filter-count{
  display:inline-block;
  font-size:.72rem;
  padding:2px 8px;
  border-radius:100px;
  background:rgba(255,255,255,.08);
  font-weight:700;
}
.filter-btn.active .filter-count{
  background:rgba(255,255,255,.22);
  color:#fff;
}

/* Grille projets */
.projects-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(340px,1fr));
  gap:28px;
}

.project-card{
  background:var(--card);
  border:1px solid var(--border);
  border-radius:var(--radius);
  overflow:hidden;
  display:flex;
  flex-direction:column;
  transition:var(--trans);
  position:relative;
  animation:fadeIn .5s ease both;
}
.project-card:hover{
  transform:translateY(-8px);
  border-color:rgba(108,92,231,.5);
  box-shadow:0 22px 50px rgba(0,0,0,.5);
}
.project-card.hide{display:none}
@keyframes fadeIn{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}

/* Thumb */
.project-thumb{
  height:190px;
  position:relative;
  display:grid;
  place-items:center;
  font-size:3rem;
  overflow:hidden;
}
.project-thumb::after{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(180deg,transparent,rgba(20,27,43,.75));
}
.p1{background:linear-gradient(135deg,#6c5ce7,#a29bfe)}
.p2{background:linear-gradient(135deg,#00b4d8,#0077b6)}
.p3{background:linear-gradient(135deg,#ff6b9d,#c44569)}
.p4{background:linear-gradient(135deg,#f0932b,#e17055)}
.p5{background:linear-gradient(135deg,#00b894,#009975)}
.p6{background:linear-gradient(135deg,#8e44ad,#5f27cd)}

.project-status{
  position:absolute;
  top:14px;
  right:14px;
  z-index:2;
  padding:5px 12px;
  border-radius:100px;
  font-size:.68rem;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:.1em;
  backdrop-filter:blur(8px);
}
.status-done{
  background:rgba(46,204,113,.25);
  color:#7ff0b0;
  border:1px solid rgba(46,204,113,.4);
}
.status-wip{
  background:rgba(255,193,7,.22);
  color:#ffd166;
  border:1px solid rgba(255,193,7,.4);
}

/* Body */
.project-body{
  padding:24px;
  flex:1;
  display:flex;
  flex-direction:column;
}

.project-cat{
  font-size:.72rem;
  font-weight:700;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--accent-2);
  margin-bottom:10px;
}

.project-body h3{
  font-size:1.15rem;
  font-weight:700;
  margin-bottom:10px;
  letter-spacing:-.01em;
  line-height:1.35;
}

.project-body p{
  color:var(--muted);
  font-size:.9rem;
  line-height:1.65;
  flex:1;
  margin-bottom:18px;
}

/* Meta row (rôle / année) */
.project-meta{
  display:flex;
  flex-wrap:wrap;
  gap:14px;
  margin-bottom:16px;
  font-size:.78rem;
  color:var(--muted);
}
.project-meta span{
  display:inline-flex;
  align-items:center;
  gap:6px;
}
.project-meta i{
  color:var(--accent-2);
  font-size:.8rem;
}

/* Tags */
.tags{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:20px}
.tag{
  font-size:.72rem;
  font-weight:600;
  padding:5px 12px;
  border-radius:100px;
  background:rgba(108,92,231,.13);
  border:1px solid rgba(108,92,231,.25);
  color:#b8aaff;
}

/* Actions */
.project-actions{
  display:flex;
  gap:10px;
  margin-top:auto;
  padding-top:18px;
  border-top:1px solid var(--border);
}
.project-link{
  display:inline-flex;
  align-items:center;
  gap:8px;
  font-size:.85rem;
  font-weight:600;
  color:var(--accent-2);
  transition:var(--trans);
  padding:8px 0;
}
.project-link:hover{gap:13px}
.project-link.secondary{color:var(--muted)}
.project-link.secondary:hover{color:var(--text)}

/* ============================================================
   PROJET À LA UNE (FEATURED)
   ============================================================ */
#featured{
  padding:80px 0;
}

.featured-card{
  position:relative;
  border-radius:24px;
  overflow:hidden;
  background:var(--card);
  border:1px solid rgba(108,92,231,.3);
  box-shadow:var(--shadow);
  display:grid;
  grid-template-columns:1.05fr .95fr;
}

.featured-visual{
  position:relative;
  min-height:360px;
  display:grid;
  place-items:center;
  font-size:5rem;
  overflow:hidden;
  background:linear-gradient(135deg,#6c5ce7,#00d4ff);
}
.featured-visual::after{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(180deg,transparent 40%,rgba(10,14,23,.6));
}
.featured-badge{
  position:absolute;
  top:22px;
  left:22px;
  z-index:2;
  padding:7px 14px;
  border-radius:100px;
  background:rgba(0,0,0,.45);
  backdrop-filter:blur(10px);
  font-size:.72rem;
  font-weight:700;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:#fff;
}

.featured-body{
  padding:44px 40px;
  display:flex;
  flex-direction:column;
  justify-content:center;
}

.featured-cat{
  font-size:.72rem;
  font-weight:700;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--accent-2);
  margin-bottom:14px;
}

.featured-body h2{
  font-size:clamp(1.5rem,2.8vw,2.1rem);
  font-weight:800;
  line-height:1.2;
  letter-spacing:-.02em;
  margin-bottom:16px;
}

.featured-body p{
  color:var(--muted);
  font-size:.95rem;
  line-height:1.7;
  margin-bottom:24px;
}

.featured-body .tags{margin-bottom:28px}

.featured-actions{
  display:flex;
  flex-wrap:wrap;
  gap:12px;
}
.featured-actions .btn{
  padding:12px 24px;
  font-size:.88rem;
}

/* ============================================================
   STATS / IMPACT
   ============================================================ */
#impact{background:var(--bg-2)}

.impact-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:22px;
}

.impact-card{
  padding:32px 24px;
  border-radius:var(--radius);
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  text-align:center;
  transition:var(--trans);
}
.impact-card:hover{
  border-color:rgba(108,92,231,.4);
  background:rgba(108,92,231,.06);
  transform:translateY(-4px);
}
.impact-num{
  font-size:2.4rem;
  font-weight:900;
  line-height:1;
  background:var(--grad);
  -webkit-background-clip:text;
  background-clip:text;
  -webkit-text-fill-color:transparent;
  letter-spacing:-.03em;
  margin-bottom:10px;
}
.impact-label{
  font-size:.82rem;
  color:var(--muted);
  text-transform:uppercase;
  letter-spacing:.1em;
  font-weight:600;
}

/* ============================================================
   CTA
   ============================================================ */
#cta{padding:80px 0}

.cta-box{
  position:relative;
  border-radius:24px;
  padding:60px 40px;
  background:linear-gradient(135deg,rgba(108,92,231,.15),rgba(0,212,255,.1));
  border:1px solid rgba(108,92,231,.3);
  text-align:center;
  overflow:hidden;
}
.cta-box::before{
  content:'';
  position:absolute;
  top:-80px;right:-80px;
  width:280px;height:280px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(108,92,231,.35),transparent 70%);
  pointer-events:none;
}
.cta-box::after{
  content:'';
  position:absolute;
  bottom:-80px;left:-80px;
  width:260px;height:260px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(0,212,255,.25),transparent 70%);
  pointer-events:none;
}

.cta-box h2{
  position:relative;
  font-size:clamp(1.6rem,3.4vw,2.2rem);
  font-weight:800;
  letter-spacing:-.02em;
  margin-bottom:14px;
  line-height:1.2;
}
.cta-box p{
  position:relative;
  color:var(--muted);
  font-size:1rem;
  max-width:540px;
  margin:0 auto 30px;
}
.cta-actions{
  position:relative;
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:14px;
}

/* ============================================================
   FOOTER
   ============================================================ */
footer{
  padding:38px 0;
  border-top:1px solid var(--border);
  background:var(--bg);
}
.footer-inner{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:20px;
  flex-wrap:wrap;
  font-size:.85rem;
  color:var(--muted);
}
.footer-inner a:hover{color:var(--accent-2)}

.to-top{
  position:fixed;
  right:26px;
  bottom:26px;
  width:48px;height:48px;
  border-radius:14px;
  border:1px solid var(--border);
  background:rgba(20,27,43,.9);
  backdrop-filter:blur(10px);
  color:var(--text);
  font-size:1.1rem;
  cursor:pointer;
  display:grid;
  place-items:center;
  opacity:0;
  visibility:hidden;
  transform:translateY(16px);
  transition:var(--trans);
  z-index:900;
}
.to-top.show{opacity:1;visibility:visible;transform:translateY(0)}
.to-top:hover{background:var(--grad);border-color:transparent}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width:980px){
  section{padding:85px 0}
  .projects-grid{grid-template-columns:1fr}
  .hero-stats{gap:36px}
  .stat-num{font-size:1.7rem}
  .featured-card{grid-template-columns:1fr}
  .featured-visual{min-height:220px;font-size:3.5rem}
  .featured-body{padding:34px 28px}
}

@media (max-width:768px){
  .burger{display:flex}

  .nav-links{
    position:fixed;
    inset:0;
    flex-direction:column;
    justify-content:center;
    gap:8px;
    background:rgba(10,14,23,.98);
    backdrop-filter:blur(20px);
    transform:translateX(100%);
    transition:transform .45s cubic-bezier(.4,0,.2,1);
    padding:80px 30px;
  }
  .nav-links.open{transform:translateX(0)}
  .nav-links a{
    font-size:1.15rem;
    padding:14px 26px;
    width:100%;
    text-align:center;
  }
  .nav-cta{margin:14px 0 0;width:100%}

  .cta-box{padding:40px 24px}
  .cta-actions .btn{width:100%}

  .to-top{right:16px;bottom:16px;width:44px;height:44px}
}

@media (max-width:420px){
  .container{padding:0 18px}
  .hero-stats{justify-content:space-between;width:100%;gap:20px}
  .filters{gap:8px}
  .filter-btn{padding:8px 16px;font-size:.8rem}
  .featured-actions .btn{width:100%}
}
</style>
</head>

<body>

<!-- ============================================================
     NAVIGATION
     ============================================================ -->
<header id="header">
  <div class="container nav">
    <a href="{{ route('index') }}" class="logo">
      <span class="logo-mark">D</span>
      <span>Dev<span class="gradient-text">Team</span></span>
    </a>

    <nav class="nav-links" id="navLinks">
      <a href="{{ route('index') }}">Accueil</a>
      <a href="{{ route('index_equipes') }}">L'équipe</a>
      <a href="{{ route('index_projets') }}" class="active">Projets</a>
      <a href="{{ route('index') }}#services">Services</a>
      <a href="">Connectez-vous</a>
      <a href="{{ route('index') }}#contact" class="nav-cta">Nous contacter</a>
    </nav>

    <button class="burger" id="burger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>


<!-- ============================================================
     HERO PROJETS
     ============================================================ -->
<section id="accueil">
  <div class="container hero-inner">

    <div class="hero-badge reveal">
      <span class="dot-live"></span>
      Des projets concrets, des résultats mesurables
    </div>

    <h1 class="hero-title reveal d1">
      Nos <span class="gradient-text">réalisations</span> parlent d'elles-mêmes
    </h1>

    <p class="hero-desc reveal d2">
      Sites web, applications mobiles, API REST et pilotage de projets :
      découvrez une sélection de réalisations récentes menées par l'équipe.
      Chaque projet est une histoire, chaque ligne de code un engagement.
    </p>

    <div class="hero-stats reveal d3">
      <div>
        <div class="stat-num"><span data-count="20" data-suffix="+">0</span></div>
        <div class="stat-label">Projets livrés</div>
      </div>
      <div>
        <div class="stat-num"><span data-count="12" data-suffix="+">0</span></div>
        <div class="stat-label">Clients satisfaits</div>
      </div>
      <div>
        <div class="stat-num"><span data-count="4">0</span></div>
        <div class="stat-label">Catégories</div>
      </div>
      <div>
        <div class="stat-num"><span data-count="98" data-suffix="%">0</span></div>
        <div class="stat-label">Clients recommandent</div>
      </div>
    </div>

  </div>
</section>


<!-- ============================================================
     PROJET À LA UNE
     ============================================================ -->
<section id="featured">
  <div class="container">
    <div class="featured-card reveal">

      <div class="featured-visual">
        <span class="featured-badge">⭐ Projet à la une</span>
        🏠
      </div>

      <div class="featured-body">
        <div class="featured-cat">Application Web &amp; Mobile</div>
        <h2>HomeAccess — Système de pointage familial</h2>
        <p>
          Conception d'un système de pointage familial permettant de suivre
          les entrées et sorties des enfants à l'aide de QR Codes. Développement
          d'une API Laravel robuste et d'une application mobile Flutter pour
          les parents et les responsables.
        </p>
        <div class="tags">
          <span class="tag">Laravel</span>
          <span class="tag">Flutter</span>
          <span class="tag">MySQL</span>
          <span class="tag">API REST</span>
          <span class="tag">Sanctum</span>
        </div>
        <div class="featured-actions">
          <a href="#" class="btn btn-primary">
            Voir le projet
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        <a href="{{ route('index') }}#contact" class="btn btn-ghost">Discuter d'un projet similaire</a>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- ============================================================
     TOUS LES PROJETS
     ============================================================ -->
<section id="projets">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">Portfolio complet</span>
      <h2>Tous nos <span class="gradient-text">projets</span></h2>
      <p>Filtrez par catégorie pour explorer les réalisations qui vous intéressent.</p>
    </div>

    <div class="filters reveal">
      <button class="filter-btn active" data-filter="all">
        Tous <span class="filter-count">6</span>
      </button>
      <button class="filter-btn" data-filter="web">
        Web <span class="filter-count">4</span>
      </button>
      <button class="filter-btn" data-filter="mobile">
        Mobile <span class="filter-count">1</span>
      </button>
      <button class="filter-btn" data-filter="gestion">
        Gestion de projet <span class="filter-count">1</span>
      </button>
    </div>

    <div class="projects-grid" id="projectsGrid">

      <!-- HomeAccess -->
      <article class="project-card reveal" data-cat="mobile web">
        <div class="project-thumb p1">
          <span class="project-status status-done">Livré</span>
          🏠
        </div>
        <div class="project-body">
          <div class="project-cat">Application Web &amp; Mobile</div>
          <h3>HomeAccess — Pointage familial par QR Code</h3>
          <p>
            Système de suivi des entrées et sorties des enfants via QR Codes.
            API Laravel + application mobile Flutter pour les parents.
          </p>
          <div class="project-meta">
            <span><i class="fa-solid fa-calendar"></i> 2024</span>
            <span><i class="fa-solid fa-user"></i> Équipe complète</span>
          </div>
          <div class="tags">
            <span class="tag">Laravel</span>
            <span class="tag">Flutter</span>
            <span class="tag">MySQL</span>
            <span class="tag">API REST</span>
          </div>
          <div class="project-actions">
            <a href="#" class="project-link">Voir le projet →</a>
          </div>
        </div>
      </article>

      <!-- MarketPro -->
      <article class="project-card reveal d1" data-cat="web">
        <div class="project-thumb p4">
          <span class="project-status status-wip">En cours</span>
          🛍️
        </div>
        <div class="project-body">
          <div class="project-cat">Application Web</div>
          <h3>MarketPro — Plateforme E-commerce multi-vendeurs</h3>
          <p>
            E-commerce multi-vendeurs : gestion des boutiques, abonnements,
            rôles utilisateurs, paiements et administration centralisée.
          </p>
          <div class="project-meta">
            <span><i class="fa-solid fa-calendar"></i> 2024</span>
            <span><i class="fa-solid fa-user"></i> Backend + Gestion</span>
          </div>
          <div class="tags">
            <span class="tag">Laravel</span>
            <span class="tag">PHP</span>
            <span class="tag">MySQL</span>
            <span class="tag">Bootstrap</span>
          </div>
          <div class="project-actions">
            <a href="https://github.com/toureyann435-svg/MarketPro" target="_blank" rel="noopener" class="project-link">Voir le dépôt →</a>
          </div>
        </div>
      </article>

      <!-- App Chat -->
      <article class="project-card reveal d2" data-cat="web">
        <div class="project-thumb p2">
          <span class="project-status status-done">Livré</span>
          💬
        </div>
        <div class="project-body">
          <div class="project-cat">Application Web</div>
          <h3>App Chat API — Messagerie temps réel</h3>
          <p>
            Application de messagerie avec gestion des conversations, messages,
            contacts, indicateurs de lecture et broadcasting en temps réel.
          </p>
          <div class="project-meta">
            <span><i class="fa-solid fa-calendar"></i> 2024</span>
            <span><i class="fa-solid fa-user"></i> Backend</span>
          </div>
          <div class="tags">
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">JavaScript</span>
            <span class="tag">Broadcasting</span>
          </div>
          <div class="project-actions">
            <a href="https://github.com/toureyann435-svg/App_Chat" target="_blank" rel="noopener" class="project-link">Voir le dépôt →</a>
          </div>
        </div>
      </article>

      <!-- Rendez-vous médicaux -->
      <article class="project-card reveal" data-cat="web">
        <div class="project-thumb p3">
          <span class="project-status status-done">Livré</span>
          🏥
        </div>
        <div class="project-body">
          <div class="project-cat">Application Web</div>
          <h3>Plateforme de rendez-vous médicaux</h3>
          <p>
            Plateforme de gestion des rendez-vous en ligne pour un cabinet
            médical : modélisation MERISE et développement Laravel complet.
          </p>
          <div class="project-meta">
            <span><i class="fa-solid fa-calendar"></i> 2023</span>
            <span><i class="fa-solid fa-user"></i> Équipe projet</span>
          </div>
          <div class="tags">
            <span class="tag">Laravel</span>
            <span class="tag">PHP</span>
            <span class="tag">MySQL</span>
            <span class="tag">MERISE</span>
          </div>
          <div class="project-actions">
            <a href="https://github.com/ALLOUAN/plateforme-rendez-vous-medicaux" target="_blank" rel="noopener" class="project-link">Voir le dépôt →</a>
          </div>
        </div>
      </article>

      <!-- Gestion de projet -->
      <article class="project-card reveal d1" data-cat="gestion">
        <div class="project-thumb p6">
          <span class="project-status status-done">Livré</span>
          📋
        </div>
        <div class="project-body">
          <div class="project-cat">Gestion de projet</div>
          <h3>Pilotage complet — Refonte d'une plateforme client</h3>
          <p>
            Cadrage, planification, coordination de l'équipe et communication
            client tout au long d'une refonte complète livrée dans les délais.
          </p>
          <div class="project-meta">
            <span><i class="fa-solid fa-calendar"></i> 2024</span>
            <span><i class="fa-solid fa-user"></i> Cheffe de projet</span>
          </div>
          <div class="tags">
            <span class="tag">Gestion de projet</span>
            <span class="tag">Agile</span>
            <span class="tag">Cadrage</span>
            <span class="tag">Suivi client</span>
          </div>
          <div class="project-actions">
            <a href="{{ route('index') }}#contact" class="project-link">Discuter d'un projet similaire →</a>
          </div>
        </div>
      </article>

      <!-- Projet mobile -->
      <article class="project-card reveal d2" data-cat="mobile">
        <div class="project-thumb p5">
          <span class="project-status status-wip">En cours</span>
          📱
        </div>
        <div class="project-body">
          <div class="project-cat">Application Mobile</div>
          <h3>App mobile de suivi d'activité sportive</h3>
          <p>
            Application Flutter de suivi d'activités sportives avec
            statistiques, objectifs personnalisés et synchronisation cloud.
          </p>
          <div class="project-meta">
            <span><i class="fa-solid fa-calendar"></i> 2025</span>
            <span><i class="fa-solid fa-user"></i> Mobile Flutter</span>
          </div>
          <div class="tags">
            <span class="tag">Flutter</span>
            <span class="tag">Dart</span>
            <span class="tag">API REST</span>
            <span class="tag">Firebase</span>
          </div>
          <div class="project-actions">
            <a href="{{ route('index') }}#contact" class="project-link">En savoir plus →</a>
          </div>
        </div>
      </article>

    </div>

  </div>
</section>


<!-- ============================================================
     IMPACT / CHIFFRES
     ============================================================ -->
<section id="impact">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">En chiffres</span>
      <h2>Notre <span class="gradient-text">impact</span></h2>
      <p>Des résultats concrets, mesurables et vérifiables.</p>
    </div>

    <div class="impact-grid">

      <div class="impact-card reveal">
        <div class="impact-num"><span data-count="20" data-suffix="+">0</span></div>
        <div class="impact-label">Projets livrés</div>
      </div>

      <div class="impact-card reveal d1">
        <div class="impact-num"><span data-count="12" data-suffix="+">0</span></div>
        <div class="impact-label">Clients satisfaits</div>
      </div>

      <div class="impact-card reveal d2">
        <div class="impact-num"><span data-count="98" data-suffix="%">0</span></div>
        <div class="impact-label">Recommandation</div>
      </div>

      <div class="impact-card reveal d3">
        <div class="impact-num"><span data-count="5" data-suffix="+">0</span></div>
        <div class="impact-label">Années d'activité</div>
      </div>

    </div>

  </div>
</section>


<!-- ============================================================
     CTA
     ============================================================ -->
<section id="cta">
  <div class="container">
    <div class="cta-box reveal">
      <h2>Un projet en tête&nbsp;?</h2>
      <p>
        Décrivez-nous votre besoin et nous vous répondons sous 24 h avec une
        première idée de solution et de délais.
      </p>
      <div class="cta-actions">
        <a href="{{ route('index') }}#contact" class="btn btn-primary">
          Démarrer mon projet
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="{{ route('index_equipes') }}#membres" class="btn btn-ghost">Rencontrer l'équipe</a>
      </div>
    </div>
  </div>
</section>


<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer>
  <div class="container footer-inner">
    <p>© <span id="year"></span> DevTeam — Tous droits réservés.</p>
    <p>Conçu &amp; développé avec <span style="color:#ff6b9d">♥</span> en HTML, CSS &amp; JavaScript.</p>
  </div>
</footer>

<button class="to-top" id="toTop" aria-label="Retour en haut">↑</button>


<script>
/* ============================================================
   1. NAVIGATION
   ============================================================ */
const header = document.getElementById('header');
const burger = document.getElementById('burger');
const navLinks = document.getElementById('navLinks');
const toTop = document.getElementById('toTop');

window.addEventListener('scroll', () => {
  const y = window.scrollY;
  header.classList.toggle('scrolled', y > 40);
  toTop.classList.toggle('show', y > 500);
});

burger.addEventListener('click', () => {
  burger.classList.toggle('open');
  navLinks.classList.toggle('open');
  document.body.style.overflow = navLinks.classList.contains('open') ? 'hidden' : '';
});

navLinks.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    burger.classList.remove('open');
    navLinks.classList.remove('open');
    document.body.style.overflow = '';
  });
});

toTop.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});


/* ============================================================
   2. REVEAL AU SCROLL
   ============================================================ */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

document.querySelectorAll('.reveal:not(.visible)').forEach(el => revealObserver.observe(el));


/* ============================================================
   3. COMPTEURS ANIMÉS
   ============================================================ */
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    const el = entry.target;
    const target = parseInt(el.dataset.count, 10);
    const suffix = el.dataset.suffix || '';
    const duration = 1600;
    const start = performance.now();

    function update(now) {
      const progress = Math.min((now - start) / duration, 1);
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.floor(eased * target) + suffix;
      if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
    counterObserver.unobserve(el);
  });
}, { threshold: 0.5 });

document.querySelectorAll('[data-count]').forEach(el => counterObserver.observe(el));


/* ============================================================
   4. FILTRES PROJETS
   ============================================================ */
const filterBtns = document.querySelectorAll('.filter-btn');
const projectCards = document.querySelectorAll('.project-card');

filterBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    filterBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filter = btn.dataset.filter;

    projectCards.forEach(card => {
      const cats = card.dataset.cat.split(' ');
      const match = filter === 'all' || cats.includes(filter);
      card.classList.toggle('hide', !match);

      // Relance l'animation d'apparition pour les cartes visibles
      if (match) {
        card.style.animation = 'none';
        void card.offsetWidth;
        card.style.animation = '';
      }
    });
  });
});


/* ============================================================
   5. ANNÉE FOOTER
   ============================================================ */
document.getElementById('year').textContent = new Date().getFullYear();
</script>

</body>
</html>
