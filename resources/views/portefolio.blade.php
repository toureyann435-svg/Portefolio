<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<title>DevTeam — Portfolio d'équipe & Services de développement</title>
<meta name="description" content="Portfolio d'équipe : développeurs web, mobile, API et gestion de projet. Découvrez nos services, projets et les CV de chaque membre.">
<style>

</style>
</head>

<body>

<!-- ============================================================
     NAVIGATION
     ============================================================ -->
<header id="header">
  <div class="container nav">
    <a href="#accueil" class="logo">
      <span class="logo-mark">D</span>
      <span>Dev<span class="gradient-text">Team</span></span>
    </a>

    <nav class="nav-links" id="navLinks">
      <a href="#accueil" class="active">Accueil</a>
      <a href="{{ route('index_equipes') }}">L'équipe</a>
      <a href="{{ route('index_projets') }}">Projets</a>
      <a href="#services">Services</a>
      <a href="{{ route('login') }}">Connectez-vous</a>
      <a href="#contact" class="nav-cta">Nous contacter</a>
    </nav>

    <button class="burger" id="burger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>


<!-- ============================================================
     1. ACCUEIL
     ============================================================ -->
<section id="accueil">
  <div class="container hero-grid">

    <div class="hero-content">
      <div class="hero-badge reveal">
        <span class="dot-live"></span>
        Notre équipe est disponible pour de nouveaux projets
      </div>

      @php
        $salutation = \Carbon\Carbon::now()->format('H:i') <= "12:00"
          ? "Bonjour"
          : (\Carbon\Carbon::now()->format('H:i') <= "18:00" ? "Bon après-midi" : "Bonsoir");
      @endphp

      <h1 class="hero-title reveal d1">
        {{ $salutation }}, nous sommes<br>
        <span class="gradient-text">DevTeam</span>
      </h1>

      <p class="hero-sub reveal d2">
        Nous sommes <span class="typed" id="typed"></span>
      </p>

      <p class="hero-desc reveal d3">
        Nous concevons, développons et gérons vos projets numériques de bout en bout :
        sites web, applications mobiles, API REST et solutions métier. De l'idée
        à la mise en production, notre équipe vous accompagne à chaque étape.
      </p>

      <div class="hero-actions reveal d3">
        <a href="{{ route('index_projets') }}" class="btn btn-primary">
          Voir nos projets
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="{{ route('demande_devis') }}" class="btn btn-ghost">Demander un devis</a>
      </div>

      <div class="hero-stats reveal d4">
        <div>
          <div class="stat-num"><span data-count="5" data-suffix="+">0</span></div>
          <div class="stat-label">Développeurs</div>
        </div>
        <div>
          <div class="stat-num"><span data-count="20" data-suffix="+">0</span></div>
          <div class="stat-label">Projets livrés</div>
        </div>
        <div>
          <div class="stat-num"><span data-count="3">0</span></div>
          <div class="stat-label">Pôles d'expertise</div>
        </div>
      </div>
    </div>

    <div class="hero-visual reveal d2">
      <div class="hero-orb"></div>
      <div class="code-card">
        <div class="code-top">
          <i></i><i></i><i></i>
          <span>team.js</span>
        </div>
        <div class="code-body">
<pre style="margin:0;font:inherit">
  <span class="c">// À propos de notre équipe</span>
  <span class="k">const</span> <span class="n">team</span> = {
    <span class="f">nom</span>: <span class="s">"DevTeam"</span>,
    <span class="f">pôles</span>: [
      <span class="s">"Backend"</span>, <span class="s">"Mobile"</span>,
      <span class="s">"Gestion de projet"</span>
    ],
    <span class="f">stack</span>: [
      <span class="s">"PHP"</span>, <span class="s">"Laravel"</span>,
      <span class="s">"MySQL"</span>, <span class="s">"Flutter"</span>
    ],
    <span class="f">membres</span>: <span class="k">5</span>,
    <span class="f">dispo</span>: <span class="k">true</span>
  };
</pre>
        </div>
      </div>
    </div>

  </div>
</section>


<!-- ============================================================
     2. L'ÉQUIPE — CV par membre
     ============================================================ -->
<section id="equipe">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">L'équipe</span>
      <h2>Les esprits derrière <span class="gradient-text">vos projets</span></h2>
      <p>Chaque développeur a son CV disponible. Découvrez nos profils et téléchargez-les.</p>
    </div>

    <div class="team-grid">

      <!-- Membre 1 : TOURE Salomon -->
      <article class="team-card reveal">
        <div class="team-head">
          <div class="team-avatar av-1">TS</div>
          <div>
            <h3>TOURE Dibonan Yan Salomon</h3>
            <span class="team-role">Développeur Backend Laravel</span>
          </div>
        </div>
        <p class="team-bio">
          Développeur backend orienté Laravel, passionné par les API REST,
          la modélisation de données et les architectures propres.
        </p>
        <div class="team-skills tags">
          <span class="tag">Laravel</span>
          <span class="tag">PHP</span>
          <span class="tag">MySQL</span>
          <span class="tag">API REST</span>
          <span class="tag">Flutter</span>
        </div>
        <div class="team-actions">
          <a href="cv/toure-salomon.pdf" download class="btn btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            CV
          </a>
          <a href="https://github.com/toureyann435-svg" target="_blank" rel="noopener" class="social" aria-label="GitHub">
            <i class="fa-brands fa-github"></i>
          </a>
          <a href="https://linkedin.com/" target="_blank" rel="noopener" class="social" aria-label="LinkedIn">
            <i class="fa-brands fa-linkedin-in"></i>
          </a>
        </div>
      </article>

      <!-- Membre 2 -->
      <article class="team-card reveal d1">
        <div class="team-head">
          <div class="team-avatar av-2">KM</div>
          <div>
            <h3>Kouassi Marc</h3>
            <span class="team-role">Développeur Full-Stack</span>
          </div>
        </div>
        <p class="team-bio">
          À l'aise du back au front, il conçoit des interfaces réactives
          et des API solides avec une attention particulière à la performance.
        </p>
        <div class="team-skills tags">
          <span class="tag">Laravel</span>
          <span class="tag">JavaScript</span>
          <span class="tag">Bootstrap</span>
          <span class="tag">API REST</span>
        </div>
        <div class="team-actions">
          <a href="cv/kouassi-marc.pdf" download class="btn btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            CV
          </a>
          <a href="#" target="_blank" rel="noopener" class="social" aria-label="GitHub">
            <i class="fa-brands fa-github"></i>
          </a>
          <a href="#" target="_blank" rel="noopener" class="social" aria-label="LinkedIn">
            <i class="fa-brands fa-linkedin-in"></i>
          </a>
        </div>
      </article>

      <!-- Membre 3 -->
      <article class="team-card reveal d2">
        <div class="team-head">
          <div class="team-avatar av-3">SB</div>
          <div>
            <h3>Sarah Bamba</h3>
            <span class="team-role">Développeuse Mobile Flutter</span>
          </div>
        </div>
        <p class="team-bio">
          Spécialiste Flutter, elle transforme les maquettes en applications
          mobiles fluides, intuitives et prêtes pour la publication.
        </p>
        <div class="team-skills tags">
          <span class="tag">Flutter</span>
          <span class="tag">Dart</span>
          <span class="tag">API REST</span>
          <span class="tag">UI Mobile</span>
        </div>
        <div class="team-actions">
          <a href="cv/sarah-bamba.pdf" download class="btn btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            CV
          </a>
          <a href="#" target="_blank" rel="noopener" class="social" aria-label="GitHub">
            <i class="fa-brands fa-github"></i>
          </a>
          <a href="#" target="_blank" rel="noopener" class="social" aria-label="LinkedIn">
            <i class="fa-brands fa-linkedin-in"></i>
          </a>
        </div>
      </article>

      <!-- Membre 4 -->
      <article class="team-card reveal d3">
        <div class="team-head">
          <div class="team-avatar av-4">AD</div>
          <div>
            <h3>Aïcha Doumbia</h3>
            <span class="team-role">Cheffe de projet &amp; Business Analyst</span>
          </div>
        </div>
        <p class="team-bio">
          Elle pilote les projets de A à Z : cadrage, planification,
          communication client et suivi jusqu'à la livraison finale.
        </p>
        <div class="team-skills tags">
          <span class="tag">Gestion de projet</span>
          <span class="tag">Agile</span>
          <span class="tag">MERISE</span>
          <span class="tag">Cahier des charges</span>
        </div>
        <div class="team-actions">
          <a href="cv/aicha-doumbia.pdf" download class="btn btn-primary">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            CV
          </a>
          <a href="#" target="_blank" rel="noopener" class="social" aria-label="GitHub">
            <i class="fa-brands fa-github"></i>
          </a>
          <a href="#" target="_blank" rel="noopener" class="social" aria-label="LinkedIn">
            <i class="fa-brands fa-linkedin-in"></i>
          </a>
        </div>
      </article>

    </div>
  </div>
</section>


<!-- ============================================================
     3. À PROPOS / NOTRE APPROCHE
     ============================================================ -->
<section id="presentation">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">À propos</span>
      <h2>Notre équipe <span class="gradient-text">&amp; notre approche</span></h2>
      <p>Quelques mots sur notre collectif, nos méthodes et notre façon de travailler.</p>
    </div>

    <div class="about-grid">

      <div class="about-photo reveal">
        <div class="about-initials">DT</div>
        <div class="about-photo-tag">
          <strong>DevTeam</strong>
          <span>Équipe de développement &amp; gestion de projets</span>
        </div>
      </div>

      <div class="about-text">

        <h3 class="reveal">Une équipe pluridisciplinaire, orientée résultats</h3>

        <p class="reveal d1">
          Nous sommes une équipe de <strong>développeurs et de gestionnaires de projet</strong>
          réunis autour d'une même conviction : un bon produit naît d'une bonne
          communication et d'une exécution rigoureuse.
        </p>

        <p class="reveal d1">
          Notre approche : <strong>écouter votre besoin</strong>, cadrer le projet,
          développer proprement, livrer dans les délais et rester disponibles après
          la mise en ligne. Chaque projet est piloté de bout en bout par un référent.
        </p>

        <div class="about-info reveal d2">
          <div class="info-item"><small>Localisation</small><span>Abidjan, CI</span></div>
          <div class="info-item"><small>Pôles</small><span>Backend · Mobile · Gestion</span></div>
          <div class="info-item"><small>Méthode</small><span>Agile · Suivi dédié</span></div>
          <div class="info-item"><small>Disponibilité</small><span>Projets &amp; missions</span></div>
        </div>

        <h4 class="skills-title reveal d2">Nos compétences collectives</h4>

        <div class="reveal d2">
          <div class="skill">
            <div class="skill-head"><span>Backend (PHP / Laravel)</span><span>80%</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="80"></div></div>
          </div>
          <div class="skill">
            <div class="skill-head"><span>Bases de données (MySQL / MERISE)</span><span>75%</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="75"></div></div>
          </div>
          <div class="skill">
            <div class="skill-head"><span>Gestion de projet</span><span>70%</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="70"></div></div>
          </div>
          <div class="skill">
            <div class="skill-head"><span>Frontend (HTML / CSS / JS)</span><span>65%</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="65"></div></div>
          </div>
          <div class="skill">
            <div class="skill-head"><span>Mobile (Flutter / Dart)</span><span>60%</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="60"></div></div>
          </div>
        </div>

        <div class="about-actions reveal d3">
          <a href="#equipe" class="btn btn-primary">Rencontrer l'équipe →</a>
          <a href="#contact" class="btn btn-ghost">Discutons de votre projet</a>
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ============================================================
     4. PROJETS
     ============================================================ -->
<section id="projets">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">Portfolio</span>
      <h2>Nos projets <span class="gradient-text">réalisés</span></h2>
      <p>Une sélection de réalisations récentes menées par l'équipe.</p>
    </div>

    <div class="filters reveal">
      <button class="filter-btn active" data-filter="all">Tous</button>
      <button class="filter-btn" data-filter="web">Web</button>
      <button class="filter-btn" data-filter="mobile">Mobile</button>
      <button class="filter-btn" data-filter="gestion">Gestion de projet</button>
    </div>

    <div class="projects-grid" id="projectsGrid">

      <!-- HomeAccess -->
      <article class="project-card reveal" data-cat="mobile web">
        <div class="project-thumb p1">🏠</div>
        <div class="project-body">
          <div class="project-cat">Application Web &amp; Mobile</div>
          <h3>HomeAccess – Système de pointage familial</h3>
          <p>
            Système de pointage familial permettant de suivre les entrées
            et sorties des enfants à l'aide de QR Codes. API Laravel et
            application mobile Flutter.
          </p>
          <div class="tags">
            <span class="tag">Laravel</span>
            <span class="tag">Flutter</span>
            <span class="tag">MySQL</span>
            <span class="tag">API REST</span>
            <span class="tag">Sanctum</span>
          </div>
        </div>
      </article>

      <!-- MarketPro -->
      <article class="project-card reveal d1" data-cat="web">
        <div class="project-thumb p4">🛍️</div>
        <div class="project-body">
          <div class="project-cat">Application Web</div>
          <h3>MarketPro – Plateforme E-commerce</h3>
          <p>
            Plateforme e-commerce multi-vendeurs : gestion des boutiques,
            abonnements, rôles utilisateurs et administration.
          </p>
          <div class="tags">
            <span class="tag">Laravel</span>
            <span class="tag">PHP</span>
            <span class="tag">MySQL</span>
            <span class="tag">Bootstrap</span>
          </div>
          <a href="https://github.com/toureyann435-svg/MarketPro" class="project-link">Voir le projet →</a>
        </div>
      </article>

      <!-- App Chat -->
      <article class="project-card reveal d2" data-cat="web">
        <div class="project-thumb p2">💬</div>
        <div class="project-body">
          <div class="project-cat">Application Web</div>
          <h3>App Chat API – Messagerie</h3>
          <p>
            Application de messagerie avec gestion des conversations,
            messages, contacts et indicateurs de lecture.
          </p>
          <div class="tags">
            <span class="tag">Laravel</span>
            <span class="tag">MySQL</span>
            <span class="tag">JavaScript</span>
            <span class="tag">Broadcasting</span>
          </div>
          <a href="https://github.com/toureyann435-svg/App_Chat" class="project-link">Voir le projet →</a>
        </div>
      </article>

      <!-- Rendez-vous médicaux -->
      <article class="project-card reveal" data-cat="web">
        <div class="project-thumb p3">🏥</div>
        <div class="project-body">
          <div class="project-cat">Application Web</div>
          <h3>Plateforme de rendez-vous médicaux</h3>
          <p>
            Plateforme web de gestion des rendez-vous en ligne pour un cabinet
            médical, modélisation MERISE et développement Laravel.
          </p>
          <div class="tags">
            <span class="tag">Laravel</span>
            <span class="tag">PHP</span>
            <span class="tag">MySQL</span>
            <span class="tag">MERISE</span>
          </div>
          <a href="https://github.com/ALLOUAN/plateforme-rendez-vous-medicaux" class="project-link">Voir le projet →</a>
        </div>
      </article>

      <!-- Projet gestion -->
      <article class="project-card reveal d1" data-cat="gestion">
        <div class="project-thumb p6">📋</div>
        <div class="project-body">
          <div class="project-cat">Gestion de projet</div>
          <h3>Pilotage complet – Refonte d'une plateforme client</h3>
          <p>
            Cadrage, planification et suivi d'une refonte complète :
            coordination de l'équipe, communication client et livraison
            dans les délais.
          </p>
          <div class="tags">
            <span class="tag">Gestion de projet</span>
            <span class="tag">Agile</span>
            <span class="tag">Cadrage</span>
            <span class="tag">Suivi client</span>
          </div>
        </div>
      </article>

    </div>

  </div>
</section>


<!-- ============================================================
     5. SERVICES
     ============================================================ -->
<section id="services">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">Prestations</span>
      <h2>Nos <span class="gradient-text">services</span></h2>
      <p>Développement, API, mobile et gestion de projet : nous couvrons tout le cycle de vie de votre projet.</p>
    </div>

    <div class="services-grid">

      <div class="service-card reveal">
        <div class="service-icon">⚙️</div>
        <h3>Développement Backend</h3>
        <p>Développement de fonctionnalités serveur et d'applications web avec PHP et Laravel.</p>
        <ul class="service-list">
          <li>Développement Laravel</li>
          <li>Gestion des utilisateurs &amp; authentification</li>
          <li>Gestion des rôles &amp; permissions</li>
          <li>Fonctionnalités métier sur mesure</li>
        </ul>
      </div>

      <div class="service-card reveal d1">
        <div class="service-icon">🔗</div>
        <h3>Conception d'API REST</h3>
        <p>Création d'API permettant aux applications de communiquer et d'échanger des données.</p>
        <ul class="service-list">
          <li>API avec Laravel</li>
          <li>Authentification avec Sanctum</li>
          <li>Requêtes &amp; réponses JSON</li>
          <li>Intégration d'API existantes</li>
        </ul>
      </div>

      <div class="service-card reveal d2">
        <div class="service-icon">📱</div>
        <h3>Développement Mobile</h3>
        <p>Applications mobiles Android et iOS avec Flutter, fluides et prêtes pour la publication.</p>
        <ul class="service-list">
          <li>Flutter / Dart</li>
          <li>UI responsive &amp; moderne</li>
          <li>Intégration API REST</li>
          <li>Publication Android &amp; iOS</li>
        </ul>
      </div>

      <div class="service-card reveal">
        <div class="service-icon">🗄️</div>
        <h3>Bases de données</h3>
        <p>Conception et gestion de bases de données adaptées aux besoins des applications.</p>
        <ul class="service-list">
          <li>Conception de bases de données</li>
          <li>Modélisation MERISE</li>
          <li>Relations SQL &amp; optimisation</li>
          <li>MySQL</li>
        </ul>
      </div>

      <div class="service-card reveal d1">
        <div class="service-icon">📋</div>
        <h3>Gestion de projet</h3>
        <p>Pilotage complet de votre projet, de l'idée à la livraison, avec un référent dédié.</p>
        <ul class="service-list">
          <li>Cadrage &amp; cahier des charges</li>
          <li>Planification &amp; suivi</li>
          <li>Communication continue</li>
          <li>Recette &amp; livraison</li>
        </ul>
      </div>

      <div class="service-card reveal d2">
        <div class="service-icon">🛠️</div>
        <h3>Maintenance &amp; Support</h3>
        <p>Assistance technique pour corriger, maintenir et améliorer des applications existantes.</p>
        <ul class="service-list">
          <li>Correction de bugs</li>
          <li>Maintenance d'applications Laravel</li>
          <li>Amélioration de fonctionnalités</li>
          <li>Assistance &amp; débogage</li>
        </ul>
      </div>

    </div>
  </div>
</section>


<!-- ============================================================
     6. CONTACT
     ============================================================ -->
<section id="contact">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">Contact</span>
      <h2>Travaillons <span class="gradient-text">ensemble</span></h2>
      <p>Un projet en tête ? Écrivez-nous et recevez une réponse sous 24 h.</p>
    </div>

    <div class="contact-grid">

      <div class="contact-info reveal">
        <h3>Restons en contact</h3>
        <p>
          Que ce soit pour une application web, une API REST, une base de données
          ou une demande de gestion de projet, notre boîte mail est toujours ouverte.
        </p>

        <div class="contact-items">
          <a href="mailto:contact@devteam.dev" class="contact-item">
            <span class="ic">✉️</span>
            <span><small>Email</small><span>contact@devteam.dev</span></span>
          </a>
          <a href="tel:+2250778735534" class="contact-item">
            <span class="ic">📞</span>
            <span><small>Téléphone</small><span>+225 07 78 73 55 34</span></span>
          </a>
          <div class="contact-item">
            <span class="ic">📍</span>
            <span><small>Localisation</small><span>Abidjan, Côte d'Ivoire</span></span>
          </div>
        </div>

        <div class="socials">
          <a href="https://github.com/toureyann435-svg" class="social" aria-label="GitHub" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-github"></i>
          </a>
          <a href="https://linkedin.com/" class="social" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-linkedin-in"></i>
          </a>
          <a href="https://wa.me/2250778735534" class="social" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer">
            <i class="fa-brands fa-whatsapp"></i>
          </a>
        </div>
      </div>

      <form class="form-card reveal d1" id="contactForm" novalidate>
        <div class="form-row">
          <div class="field">
            <label for="nom">Nom complet *</label>
            <input type="text" id="nom" name="nom" placeholder="Jean Dupont" required>
          </div>
          <div class="field">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" placeholder="jean@exemple.com" required>
          </div>
        </div>

        <div class="form-row">
          <div class="field">
            <label for="type">Type de projet</label>
            <select id="type" name="type">
              <option value="Développement Backend">Développement Backend</option>
              <option value="Développement Mobile">Développement Mobile</option>
              <option value="API REST">API REST</option>
              <option value="Base de données">Base de données</option>
              <option value="Gestion de projet">Gestion de projet</option>
              <option value="Maintenance">Maintenance / Support</option>
              <option value="Autre">Autre</option>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="message">Votre message *</label>
          <textarea id="message" name="message" placeholder="Décrivez votre projet en quelques lignes..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
          Envoyer le message
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
        </button>

        <div class="form-msg" id="formMsg"></div>
      </form>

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

const sections = document.querySelectorAll('section[id]');
const menuLinks = navLinks.querySelectorAll('a:not(.nav-cta)');

const navObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const id = entry.target.id;
      menuLinks.forEach(l => {
        l.classList.toggle('active', l.getAttribute('href') === '#' + id);
      });
    }
  });
}, { rootMargin: '-45% 0px -50% 0px' });

sections.forEach(s => navObserver.observe(s));


/* ============================================================
   2. MACHINE À ÉCRIRE (Hero)
   ============================================================ */
const typedEl = document.getElementById('typed');

const words = [
  'une équipe de développeurs passionnés',
  'des concepteurs d\'API REST',
  'des développeurs Laravel & PHP',
  'des développeurs mobiles Flutter',
  'des gestionnaires de projets numériques'
];

let wIndex = 0, cIndex = 0, deleting = false;

function typeLoop() {
  const current = words[wIndex];

  if (!deleting) {
    typedEl.textContent = current.slice(0, ++cIndex);
    if (cIndex === current.length) {
      deleting = true;
      setTimeout(typeLoop, 1800);
      return;
    }
  } else {
    typedEl.textContent = current.slice(0, --cIndex);
    if (cIndex === 0) {
      deleting = false;
      wIndex = (wIndex + 1) % words.length;
    }
  }
  setTimeout(typeLoop, deleting ? 45 : 95);
}
typeLoop();


/* ============================================================
   3. REVEAL + BARRES + COMPTEURS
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

const skillObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const bar = entry.target;
      bar.style.width = bar.dataset.width + '%';
      skillObserver.unobserve(bar);
    }
  });
}, { threshold: 0.4 });

document.querySelectorAll('.skill-fill').forEach(bar => skillObserver.observe(bar));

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

      if (match) {
        card.style.animation = 'none';
        void card.offsetWidth;
        card.style.animation = '';
      }
    });
  });
});


/* ============================================================
   5. FORMULAIRE CONTACT
   ============================================================ */
const contactForm = document.getElementById('contactForm');
const formMsg = document.getElementById('formMsg');

contactForm.addEventListener('submit', (e) => {
  e.preventDefault();

  const nom = contactForm.nom.value.trim();
  const email = contactForm.email.value.trim();
  const message = contactForm.message.value.trim();
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (!nom || !email || !message) {
    formMsg.className = 'form-msg ok';
    formMsg.style.background = 'rgba(255,107,157,.12)';
    formMsg.style.borderColor = 'rgba(255,107,157,.35)';
    formMsg.style.color = '#ff6b9d';
    formMsg.textContent = '⚠️ Merci de remplir tous les champs obligatoires.';
    return;
  }

  if (!emailRegex.test(email)) {
    formMsg.className = 'form-msg ok';
    formMsg.style.background = 'rgba(255,107,157,.12)';
    formMsg.style.borderColor = 'rgba(255,107,157,.35)';
    formMsg.style.color = '#ff6b9d';
    formMsg.textContent = '⚠️ Veuillez saisir une adresse email valide.';
    return;
  }

  // TODO : remplacer par un fetch vers ton backend Laravel
  formMsg.className = 'form-msg ok';
  formMsg.style.background = 'rgba(46,204,113,.12)';
  formMsg.style.borderColor = 'rgba(46,204,113,.35)';
  formMsg.style.color = '#2ecc71';
  formMsg.textContent = `✅ Merci ${nom} ! Votre message a bien été envoyé. Nous vous répondons sous 24 h.`;

  contactForm.reset();

  setTimeout(() => {
    formMsg.className = 'form-msg';
    formMsg.textContent = '';
  }, 6000);
});


/* ============================================================
   6. ANNÉE FOOTER
   ============================================================ */
document.getElementById('year').textContent = new Date().getFullYear();
</script>

</body>
</html>