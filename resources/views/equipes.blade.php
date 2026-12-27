<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<title>Notre équipe — DevTeam | Développeurs & Gestionnaires de projets</title>
<meta name="description" content="Rencontrez l'équipe DevTeam : développeurs backend, mobile, full-stack et gestionnaires de projets. Téléchargez le CV de chaque membre.">
<style>
/* ============================================================
   VARIABLES & RESET — identiques à la page d'accueil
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
   HERO ÉQUIPE
   ============================================================ */
#hero-equipe{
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
   LISTE DES MEMBRES
   ============================================================ */
#membres{background:var(--bg-2)}

.team-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(480px,1fr));
  gap:30px;
}

.member-card{
  background:var(--card);
  border:1px solid var(--border);
  border-radius:var(--radius);
  overflow:hidden;
  display:flex;
  flex-direction:column;
  transition:var(--trans);
  position:relative;
}
.member-card::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:3px;
  background:var(--grad);
  transform:scaleX(0);
  transform-origin:left;
  transition:transform .45s cubic-bezier(.4,0,.2,1);
  z-index:2;
}
.member-card:hover::before{transform:scaleX(1)}
.member-card:hover{
  transform:translateY(-6px);
  background:var(--card-hover);
  border-color:rgba(108,92,231,.4);
  box-shadow:0 22px 50px rgba(0,0,0,.45);
}

/* Bandeau coloré en haut */
.member-banner{
  height:110px;
  position:relative;
  display:flex;
  align-items:flex-end;
  padding:0 26px;
  overflow:hidden;
}
.member-banner::after{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(180deg,transparent 40%,rgba(20,27,43,.95));
}
.bg-1{background:linear-gradient(135deg,#6c5ce7,#a29bfe)}
.bg-2{background:linear-gradient(135deg,#00b4d8,#0077b6)}
.bg-3{background:linear-gradient(135deg,#ff6b9d,#c44569)}
.bg-4{background:linear-gradient(135deg,#f0932b,#e17055)}
.bg-5{background:linear-gradient(135deg,#00b894,#009975)}
.bg-6{background:linear-gradient(135deg,#8e44ad,#5f27cd)}

.member-exp{
  position:relative;
  z-index:2;
  margin-bottom:16px;
  font-size:.72rem;
  font-weight:700;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:rgba(255,255,255,.9);
  padding:5px 12px;
  border-radius:100px;
  background:rgba(0,0,0,.35);
  backdrop-filter:blur(8px);
}

.member-head{
  display:flex;
  align-items:flex-end;
  gap:18px;
  padding:0 26px;
  margin-top:-34px;
  position:relative;
  z-index:3;
}

.member-avatar{
  width:78px;height:78px;
  border-radius:20px;
  display:grid;
  place-items:center;
  font-size:1.55rem;
  font-weight:900;
  color:#fff;
  letter-spacing:-.02em;
  border:3px solid var(--card);
  box-shadow:0 10px 30px rgba(0,0,0,.4);
  flex-shrink:0;
}

.member-title{
  flex:1;
  padding-bottom:6px;
}
.member-title h3{
  font-size:1.18rem;
  font-weight:700;
  letter-spacing:-.01em;
  line-height:1.3;
}
.member-role{
  display:block;
  font-size:.86rem;
  font-weight:600;
  color:var(--accent-2);
  margin-top:4px;
}

.member-body{
  padding:22px 26px 26px;
  flex:1;
  display:flex;
  flex-direction:column;
}

.member-bio{
  color:var(--muted);
  font-size:.9rem;
  line-height:1.7;
  margin-bottom:20px;
}

/* Groupes de compétences */
.skill-group{margin-bottom:16px}
.skill-group:last-of-type{margin-bottom:22px}
.skill-group-label{
  font-size:.72rem;
  font-weight:700;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--muted);
  margin-bottom:8px;
  display:block;
}
.skill-tags{
  display:flex;
  flex-wrap:wrap;
  gap:7px;
}
.tag{
  font-size:.74rem;
  font-weight:600;
  padding:5px 12px;
  border-radius:100px;
  background:rgba(108,92,231,.13);
  border:1px solid rgba(108,92,231,.25);
  color:#b8aaff;
}
.tag.tech{
  background:rgba(0,212,255,.09);
  border-color:rgba(0,212,255,.22);
  color:#7ee5ff;
}

/* Infos clés */
.member-info{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:10px;
  padding:16px 0;
  border-top:1px solid var(--border);
  border-bottom:1px solid var(--border);
  margin-bottom:20px;
}
.member-info > div small{
  display:block;
  font-size:.68rem;
  text-transform:uppercase;
  letter-spacing:.1em;
  color:var(--muted);
  margin-bottom:4px;
}
.member-info > div span{
  font-size:.85rem;
  font-weight:600;
  color:var(--text);
}

/* Actions */
.member-actions{
  display:flex;
  align-items:center;
  gap:10px;
  margin-top:auto;
}
.member-actions .btn{
  flex:1;
  padding:12px 20px;
  font-size:.85rem;
  gap:8px;
}
.member-actions .social{
  width:44px;height:44px;
  border-radius:12px;
  display:grid;
  place-items:center;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--muted);
  font-size:.95rem;
  transition:var(--trans);
  flex-shrink:0;
}
.member-actions .social:hover{
  background:var(--grad);
  color:#fff;
  border-color:transparent;
  transform:translateY(-3px);
  box-shadow:0 12px 26px rgba(108,92,231,.4);
}

/* ============================================================
   VALEURS
   ============================================================ */
.values-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:24px;
}

.value-card{
  padding:32px 26px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  transition:var(--trans);
  position:relative;
  overflow:hidden;
}
.value-card::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:3px;
  background:var(--grad);
  transform:scaleX(0);
  transform-origin:left;
  transition:transform .45s cubic-bezier(.4,0,.2,1);
}
.value-card:hover::before{transform:scaleX(1)}
.value-card:hover{
  transform:translateY(-8px);
  background:var(--card-hover);
  border-color:rgba(108,92,231,.4);
  box-shadow:0 22px 50px rgba(0,0,0,.45);
}

.value-icon{
  width:54px;height:54px;
  border-radius:14px;
  display:grid;
  place-items:center;
  font-size:1.5rem;
  margin-bottom:18px;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  transition:var(--trans);
}
.value-card:hover .value-icon{transform:scale(1.08) rotate(-6deg)}

.value-card h3{
  font-size:1.08rem;
  font-weight:700;
  margin-bottom:10px;
  letter-spacing:-.01em;
}
.value-card p{
  color:var(--muted);
  font-size:.9rem;
  line-height:1.65;
}

/* ============================================================
   MÉTHODE / PROCESS
   ============================================================ */
#methode{background:var(--bg-2)}

.process-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:22px;
}

.process-step{
  padding:28px 24px;
  border-radius:var(--radius);
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  transition:var(--trans);
  position:relative;
}
.process-step:hover{
  border-color:rgba(108,92,231,.4);
  background:rgba(108,92,231,.06);
  transform:translateY(-4px);
}

.process-num{
  font-size:2.4rem;
  font-weight:900;
  line-height:1;
  background:var(--grad);
  -webkit-background-clip:text;
  background-clip:text;
  -webkit-text-fill-color:transparent;
  margin-bottom:12px;
  letter-spacing:-.03em;
}
.process-step h3{
  font-size:1.02rem;
  font-weight:700;
  margin-bottom:8px;
  letter-spacing:-.01em;
}
.process-step p{
  color:var(--muted);
  font-size:.86rem;
  line-height:1.6;
}

/* ============================================================
   CTA
   ============================================================ */
#cta{
  padding:80px 0;
}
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
  .team-grid{grid-template-columns:1fr}
  .hero-stats{gap:36px}
  .stat-num{font-size:1.7rem}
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

  .member-info{grid-template-columns:1fr;gap:14px}
  .member-info > div:not(:last-child){
    padding-bottom:14px;
    border-bottom:1px solid var(--border);
  }

  .member-actions{flex-wrap:wrap}
  .member-actions .btn{flex:1 1 100%}

  .cta-box{padding:40px 24px}
  .cta-actions .btn{width:100%}

  .to-top{right:16px;bottom:16px;width:44px;height:44px}
}

@media (max-width:420px){
  .container{padding:0 18px}
  .hero-stats{justify-content:space-between;width:100%;gap:20px}
  .member-head{gap:14px;padding:0 20px}
  .member-body{padding:20px}
  .member-avatar{width:68px;height:68px;font-size:1.35rem}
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
      <a href="{{ route('index_equipes') }}" class="active">L'équipe</a>
      <a href="{{ route('index_projets') }}">Projets</a>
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
     HERO ÉQUIPE
     ============================================================ -->
<section id="accueil">
  <div class="container hero-inner">

    <div class="hero-badge reveal">
      <span class="dot-live"></span>
      Une équipe passionnée, à votre écoute
    </div>

    <h1 class="hero-title reveal d1">
      Rencontrez les esprits derrière <span class="gradient-text">DevTeam</span>
    </h1>

    <p class="hero-desc reveal d2">
      Développeurs backend, mobile, full-stack et gestionnaires de projet :
      chaque membre apporte son expertise et son regard sur votre projet.
      Découvrez leurs profils et téléchargez leurs CV.
    </p>

    <div class="hero-stats reveal d3">
      <div>
        <div class="stat-num"><span data-count="5" data-suffix="+">0</span></div>
        <div class="stat-label">Membres</div>
      </div>
      <div>
        <div class="stat-num"><span data-count="3">0</span></div>
        <div class="stat-label">Pôles d'expertise</div>
      </div>
      <div>
        <div class="stat-num"><span data-count="20" data-suffix="+">0</span></div>
        <div class="stat-label">Projets menés</div>
      </div>
      <div>
        <div class="stat-num"><span data-count="6" data-suffix="+">0</span></div>
        <div class="stat-label">Années d'expérience</div>
      </div>
    </div>

  </div>
</section>


<!-- ============================================================
     LISTE DES MEMBRES
     ============================================================ -->
<section id="membres">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">L'équipe</span>
      <h2>Les <span class="gradient-text">membres</span></h2>
      <p>Chaque profil est unique. Cliquez sur un CV pour découvrir le parcours en détail.</p>
    </div>

    <div class="team-grid">

      <!-- ============ MEMBRE 1 : TOURE Salomon ============ -->
      <article class="member-card reveal">
        <div class="member-banner bg-1">
          <span class="member-exp">5+ ans d'expérience</span>
        </div>
        <div class="member-head">
          <div class="member-avatar av-1" style="background:linear-gradient(135deg,#6c5ce7,#a29bfe)">TS</div>
          <div class="member-title">
            <h3>TOURE Dibonan Yan Salomon</h3>
            <span class="member-role">Développeur Backend Laravel</span>
          </div>
        </div>
        <div class="member-body">
          <p class="member-bio">
            Développeur backend orienté Laravel, passionné par les API REST,
            la modélisation de données et les architectures propres. Il aime
            transformer des besoins métiers complexes en solutions simples
            et maintenables.
          </p>

          <div class="skill-group">
            <span class="skill-group-label">Backend</span>
            <div class="skill-tags">
              <span class="tag tech">Laravel</span>
              <span class="tag tech">PHP</span>
              <span class="tag tech">MySQL</span>
              <span class="tag tech">API REST</span>
              <span class="tag tech">Sanctum</span>
            </div>
          </div>

          <div class="skill-group">
            <span class="skill-group-label">Mobile &amp; Conception</span>
            <div class="skill-tags">
              <span class="tag">Flutter</span>
              <span class="tag">Dart</span>
              <span class="tag">MERISE</span>
            </div>
          </div>

          <div class="member-info">
            <div><small>Localisation</small><span>Abidjan, CI</span></div>
            <div><small>Formation</small><span>Licence Info.</span></div>
            <div><small>Spécialité</small><span>Backend</span></div>
          </div>

          <div class="member-actions">
            <a href="cv/toure-salomon.pdf" download class="btn btn-primary">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
              Télécharger le CV
            </a>
            <a href="https://github.com/toureyann435-svg" target="_blank" rel="noopener" class="social" aria-label="GitHub">
              <i class="fa-brands fa-github"></i>
            </a>
            <a href="https://linkedin.com/" target="_blank" rel="noopener" class="social" aria-label="LinkedIn">
              <i class="fa-brands fa-linkedin-in"></i>
            </a>
          </div>
        </div>
      </article>

      <!-- ============ MEMBRE 2 ============ -->
      <article class="member-card reveal d1">
        <div class="member-banner bg-2">
          <span class="member-exp">4+ ans d'expérience</span>
        </div>
        <div class="member-head">
          <div class="member-avatar" style="background:linear-gradient(135deg,#00b4d8,#0077b6)">KM</div>
          <div class="member-title">
            <h3>Kouassi Marc</h3>
            <span class="member-role">Développeur Full-Stack</span>
          </div>
        </div>
        <div class="member-body">
          <p class="member-bio">
            À l'aise du back au front, il conçoit des interfaces réactives et
            des API solides avec une attention particulière à la performance
            et à l'expérience utilisateur. Il assure aussi la liaison entre
            design et développement.
          </p>

          <div class="skill-group">
            <span class="skill-group-label">Backend &amp; API</span>
            <div class="skill-tags">
              <span class="tag tech">Laravel</span>
              <span class="tag tech">PHP</span>
              <span class="tag tech">API REST</span>
              <span class="tag tech">MySQL</span>
            </div>
          </div>

          <div class="skill-group">
            <span class="skill-group-label">Frontend</span>
            <div class="skill-tags">
              <span class="tag">JavaScript</span>
              <span class="tag">Bootstrap</span>
              <span class="tag">HTML / CSS</span>
            </div>
          </div>

          <div class="member-info">
            <div><small>Localisation</small><span>Abidjan, CI</span></div>
            <div><small>Formation</small><span>Master Info.</span></div>
            <div><small>Spécialité</small><span>Full-Stack</span></div>
          </div>

          <div class="member-actions">
            <a href="cv/kouassi-marc.pdf" download class="btn btn-primary">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
              Télécharger le CV
            </a>
            <a href="#" target="_blank" rel="noopener" class="social" aria-label="GitHub">
              <i class="fa-brands fa-github"></i>
            </a>
            <a href="#" target="_blank" rel="noopener" class="social" aria-label="LinkedIn">
              <i class="fa-brands fa-linkedin-in"></i>
            </a>
          </div>
        </div>
      </article>

      <!-- ============ MEMBRE 3 ============ -->
      <article class="member-card reveal d2">
        <div class="member-banner bg-3">
          <span class="member-exp">3+ ans d'expérience</span>
        </div>
        <div class="member-head">
          <div class="member-avatar" style="background:linear-gradient(135deg,#ff6b9d,#c44569)">SB</div>
          <div class="member-title">
            <h3>Sarah Bamba</h3>
            <span class="member-role">Développeuse Mobile Flutter</span>
          </div>
        </div>
        <div class="member-body">
          <p class="member-bio">
            Spécialiste Flutter, elle transforme les maquettes en applications
            mobiles fluides, intuitives et prêtes pour la publication. Elle
            veille à la cohérence visuelle et à la qualité de l'expérience
            sur chaque écran.
          </p>

          <div class="skill-group">
            <span class="skill-group-label">Mobile</span>
            <div class="skill-tags">
              <span class="tag tech">Flutter</span>
              <span class="tag tech">Dart</span>
              <span class="tag tech">UI Mobile</span>
              <span class="tag tech">Publication</span>
            </div>
          </div>

          <div class="skill-group">
            <span class="skill-group-label">Intégration</span>
            <div class="skill-tags">
              <span class="tag">API REST</span>
              <span class="tag">State Management</span>
            </div>
          </div>

          <div class="member-info">
            <div><small>Localisation</small><span>Abidjan, CI</span></div>
            <div><small>Formation</small><span>Licence Info.</span></div>
            <div><small>Spécialité</small><span>Mobile</span></div>
          </div>

          <div class="member-actions">
            <a href="cv/sarah-bamba.pdf" download class="btn btn-primary">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
              Télécharger le CV
            </a>
            <a href="#" target="_blank" rel="noopener" class="social" aria-label="GitHub">
              <i class="fa-brands fa-github"></i>
            </a>
            <a href="#" target="_blank" rel="noopener" class="social" aria-label="LinkedIn">
              <i class="fa-brands fa-linkedin-in"></i>
            </a>
          </div>
        </div>
      </article>

      <!-- ============ MEMBRE 4 ============ -->
      <article class="member-card reveal d3">
        <div class="member-banner bg-4">
          <span class="member-exp">6+ ans d'expérience</span>
        </div>
        <div class="member-head">
          <div class="member-avatar" style="background:linear-gradient(135deg,#f0932b,#e17055)">AD</div>
          <div class="member-title">
            <h3>Aïcha Doumbia</h3>
            <span class="member-role">Cheffe de projet &amp; Business Analyst</span>
          </div>
        </div>
        <div class="member-body">
          <p class="member-bio">
            Elle pilote les projets de A à Z : cadrage, planification,
            communication client et suivi jusqu'à la livraison finale.
            Son rôle : garantir que chaque projet avance dans les délais
            et réponde vraiment au besoin.
          </p>

          <div class="skill-group">
            <span class="skill-group-label">Gestion de projet</span>
            <div class="skill-tags">
              <span class="tag tech">Gestion de projet</span>
              <span class="tag tech">Agile / Scrum</span>
              <span class="tag tech">Cahier des charges</span>
              <span class="tag tech">Suivi client</span>
            </div>
          </div>

          <div class="skill-group">
            <span class="skill-group-label">Analyse &amp; Conception</span>
            <div class="skill-tags">
              <span class="tag">MERISE</span>
              <span class="tag">Business Analysis</span>
            </div>
          </div>

          <div class="member-info">
            <div><small>Localisation</small><span>Abidjan, CI</span></div>
            <div><small>Formation</small><span>Master Gestion</span></div>
            <div><small>Spécialité</small><span>Pilotage</span></div>
          </div>

          <div class="member-actions">
            <a href="cv/aicha-doumbia.pdf" download class="btn btn-primary">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
              Télécharger le CV
            </a>
            <a href="#" target="_blank" rel="noopener" class="social" aria-label="GitHub">
              <i class="fa-brands fa-github"></i>
            </a>
            <a href="#" target="_blank" rel="noopener" class="social" aria-label="LinkedIn">
              <i class="fa-brands fa-linkedin-in"></i>
            </a>
          </div>
        </div>
      </article>

    </div>

  </div>
</section>


<!-- ============================================================
     NOS VALEURS
     ============================================================ -->
<section id="valeurs">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">Ce qui nous anime</span>
      <h2>Nos <span class="gradient-text">valeurs</span></h2>
      <p>Ce qui nous tient à cœur dans chaque projet que nous menons.</p>
    </div>

    <div class="values-grid">

      <div class="value-card reveal">
        <div class="value-icon">🤝</div>
        <h3>Transparence</h3>
        <p>Vous savez toujours où en est votre projet, ce qui est fait et ce qui reste à faire.</p>
      </div>

      <div class="value-card reveal d1">
        <div class="value-icon">🎯</div>
        <h3>Qualité avant tout</h3>
        <p>Un code propre, testé et maintenable, qui vieillit bien après la mise en production.</p>
      </div>

      <div class="value-card reveal d2">
        <div class="value-icon">🚀</div>
        <h3>Livraison dans les délais</h3>
        <p>On s'engage sur un planning réaliste et on le respecte, sans mauvaise surprise.</p>
      </div>

      <div class="value-card reveal d3">
        <div class="value-icon">💬</div>
        <h3>Écoute active</h3>
        <p>On comprend votre besoin avant de coder. Chaque décision technique a un sens métier.</p>
      </div>

    </div>

  </div>
</section>


<!-- ============================================================
     NOTRE MÉTHODE
     ============================================================ -->
<section id="methode">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">Comment on travaille</span>
      <h2>Notre <span class="gradient-text">méthode</span></h2>
      <p>De la première discussion à la mise en ligne, un process clair et balisé.</p>
    </div>

    <div class="process-grid">

      <div class="process-step reveal">
        <div class="process-num">01</div>
        <h3>Cadrage</h3>
        <p>Nous écoutons votre besoin, formulons les objectifs et définissons ensemble le périmètre du projet.</p>
      </div>

      <div class="process-step reveal d1">
        <div class="process-num">02</div>
        <h3>Conception</h3>
        <p>Architecture, maquettes, modélisation des données et plan de projet validé avec vous.</p>
      </div>

      <div class="process-step reveal d2">
        <div class="process-num">03</div>
        <h3>Développement</h3>
        <p>Itérations courtes, code testé, points réguliers pour ajuster au plus près de votre besoin.</p>
      </div>

      <div class="process-step reveal d3">
        <div class="process-num">04</div>
        <h3>Livraison &amp; suivi</h3>
        <p>Mise en ligne, formation à l'outil et disponibilité continue pour les évolutions futures.</p>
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
      <h2>Envie de travailler avec nous&nbsp;?</h2>
      <p>
        Décrivez-nous votre projet et nous vous répondons sous 24 h avec
        une première idée de solution et de délais.
      </p>
      <div class="cta-actions">
        <a href="{{ route('index') }}#contact" class="btn btn-primary">
          Discuter de mon projet
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="{{ route('index_projets') }}#projets" class="btn btn-ghost">Voir nos projets</a>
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
   4. ANNÉE FOOTER
   ============================================================ */
document.getElementById('year').textContent = new Date().getFullYear();
</script>

</body>
</html>
