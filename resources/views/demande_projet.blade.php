<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<title>Demander un devis — DevTeam</title>
<style>
/* ============================================================
   DESIGN TOKENS — identiques à ta home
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
html{scroll-behavior:smooth}
body{
  font-family:'Segoe UI',system-ui,-apple-system,'Helvetica Neue',sans-serif;
  background:var(--bg);
  color:var(--text);
  line-height:1.7;
  min-height:100vh;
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
a{text-decoration:none;color:inherit}
ul{list-style:none}
button,input,textarea,select{font-family:inherit;font-size:inherit;outline:none}

.container{width:100%;max-width:1160px;margin:0 auto;padding:0 24px}

/* ============================================================
   SECTION DEVIS
   ============================================================ */
#devis{padding:90px 0 70px;position:relative}

.section-head{text-align:center;max-width:680px;margin:0 auto 50px}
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
.gradient-text{
  background:var(--grad);
  -webkit-background-clip:text;
  background-clip:text;
  -webkit-text-fill-color:transparent;
  color:transparent;
}

/* ============================================================
   GRILLE
   ============================================================ */
.devis-grid{
  display:grid;
  grid-template-columns:1.4fr 1fr;
  gap:32px;
  align-items:start;
}

/* ---------- FORM CARD ---------- */
.form-card{
  padding:36px 34px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  box-shadow:var(--shadow);
  position:relative;
  overflow:hidden;
}
.form-card::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:3px;
  background:var(--grad);
}

.form-row{display:grid;grid-template-columns:1fr 1fr;gap:18px}

.field{margin-bottom:18px}
.field label{
  display:block;
  font-size:.82rem;
  font-weight:600;
  margin-bottom:8px;
  color:var(--muted);
}
.field label .req{color:var(--accent-3);margin-left:3px}

/* Badge "Optionnel" */
.field-optional{
  display:inline-block;
  margin-left:8px;
  padding:2px 8px;
  font-size:.68rem;
  font-weight:700;
  letter-spacing:.04em;
  text-transform:uppercase;
  color:var(--muted);
  background:rgba(255,255,255,.05);
  border:1px solid var(--border);
  border-radius:100px;
}

.field input,
.field textarea,
.field select{
  width:100%;
  padding:13px 16px;
  border-radius:12px;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--text);
  font-size:.92rem;
  transition:var(--trans);
  resize:vertical;
}
.field textarea{min-height:120px;line-height:1.6}
.field input:focus,
.field textarea:focus,
.field select:focus{
  border-color:var(--accent);
  background:rgba(108,92,231,.07);
  box-shadow:0 0 0 3px rgba(108,92,231,.15);
}
.field select{
  appearance:none;
  background-image:url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2393a0b8' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'/%3e%3c/svg%3e");
  background-repeat:no-repeat;
  background-position:right 14px center;
  padding-right:38px;
  cursor:pointer;
}
.field select option{background:#141b2b;color:var(--text)}
.field input::placeholder,
.field textarea::placeholder{color:#5c6880}

.field-hint{
  display:block;
  margin-top:6px;
  font-size:.72rem;
  color:var(--muted);
}

/* ============================================================
   UPLOAD FICHIER (cahier des charges)
   ============================================================ */
.file-drop{
  position:relative;
  border-radius:14px;
  border:1.5px dashed var(--border);
  background:rgba(255,255,255,.02);
  transition:var(--trans);
  cursor:pointer;
  overflow:hidden;
}
.file-drop:hover{
  border-color:rgba(108,92,231,.5);
  background:rgba(108,92,231,.05);
}
.file-drop.dragover{
  border-color:var(--accent-2);
  background:rgba(0,212,255,.08);
  box-shadow:0 0 0 3px rgba(0,212,255,.12);
}

.file-drop-input{
  position:absolute;
  inset:0;
  width:100%;
  height:100%;
  opacity:0;
  cursor:pointer;
  z-index:2;
}

.file-drop-inner{
  padding:26px 20px;
  text-align:center;
  pointer-events:none;
}

.file-drop-icon{
  width:46px;
  height:46px;
  margin:0 auto 12px;
  border-radius:14px;
  display:grid;
  place-items:center;
  font-size:1.2rem;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
  transition:var(--trans);
}
.file-drop:hover .file-drop-icon{
  transform:scale(1.05) rotate(-4deg);
}

.file-drop-text strong{
  display:block;
  font-size:.92rem;
  font-weight:700;
  color:var(--text);
  margin-bottom:3px;
}
.file-drop-text span{
  display:block;
  font-size:.82rem;
  color:var(--muted);
}
.file-drop-text u{
  color:var(--accent-2);
  text-decoration:underline;
  text-underline-offset:2px;
  font-weight:600;
}

.file-drop-meta{
  display:block;
  margin-top:10px;
  font-size:.72rem;
  color:var(--muted);
  opacity:.8;
}

/* Aperçu du fichier sélectionné */
.file-preview{
  display:flex;
  align-items:center;
  gap:12px;
  padding:12px 14px;
  margin-top:10px;
  border-radius:12px;
  background:rgba(46,204,113,.08);
  border:1px solid rgba(46,204,113,.3);
  animation:filePreviewIn .35s cubic-bezier(.4,0,.2,1);
}
@keyframes filePreviewIn{
  from{opacity:0;transform:translateY(-6px)}
  to{opacity:1;transform:translateY(0)}
}
.file-preview[hidden]{display:none}

.file-preview-icon{
  width:38px;
  height:38px;
  border-radius:10px;
  display:grid;
  place-items:center;
  font-size:1rem;
  flex-shrink:0;
  background:rgba(46,204,113,.15);
  border:1px solid rgba(46,204,113,.35);
  color:#7ff0b0;
}
.file-preview-info{flex:1;min-width:0}
.file-preview-info strong{
  display:block;
  font-size:.86rem;
  font-weight:700;
  color:var(--text);
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}
.file-preview-info span{
  display:block;
  font-size:.72rem;
  color:var(--muted);
  margin-top:2px;
}
.file-preview-remove{
  width:32px;
  height:32px;
  border-radius:9px;
  border:1px solid rgba(255,107,157,.35);
  background:rgba(255,107,157,.1);
  color:#ff8fb3;
  cursor:pointer;
  transition:var(--trans);
  display:grid;
  place-items:center;
  font-size:.82rem;
  flex-shrink:0;
}
.file-preview-remove:hover{
  background:rgba(255,107,157,.2);
  transform:scale(1.08);
}

/* ============================================================
   CHECKBOX RGPD
   ============================================================ */
.rgpd{
  display:flex;
  align-items:flex-start;
  gap:10px;
  margin:6px 0 20px;
  font-size:.82rem;
  color:var(--muted);
  line-height:1.55;
}
.rgpd input[type="checkbox"]{
  width:16px;height:16px;
  margin-top:3px;
  accent-color:#6c5ce7;
  cursor:pointer;
  flex-shrink:0;
}
.rgpd a{color:var(--accent-2);font-weight:600}
.rgpd a:hover{color:#7ee5ff}

/* ============================================================
   BOUTON SUBMIT
   ============================================================ */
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
  width:100%;
}
.btn-primary:hover{
  transform:translateY(-3px);
  box-shadow:0 16px 40px rgba(108,92,231,.5);
}
.btn-primary:disabled{
  opacity:.55;
  cursor:not-allowed;
  transform:none;
  box-shadow:none;
}

/* ============================================================
   MESSAGE SUCCÈS (retour Laravel)
   ============================================================ */
.form-msg{
  margin-top:16px;
  padding:13px 18px;
  border-radius:12px;
  font-size:.87rem;
  font-weight:600;
  display:none;
  align-items:flex-start;
  gap:10px;
}
.form-msg.ok{
  display:flex;
  background:rgba(46,204,113,.12);
  border:1px solid rgba(46,204,113,.35);
  color:#7ff0b0;
  animation:msgIn .4s cubic-bezier(.4,0,.2,1);
}
@keyframes msgIn{
  from{opacity:0;transform:translateY(-8px)}
  to{opacity:1;transform:translateY(0)}
}
.form-msg i{margin-top:2px;flex-shrink:0}

/* ============================================================
   RÉASSURANCE SOUS BOUTON
   ============================================================ */
.form-reassurance{
  display:flex;
  align-items:center;
  justify-content:center;
  gap:18px;
  flex-wrap:wrap;
  margin-top:16px;
  font-size:.76rem;
  color:var(--muted);
}
.form-reassurance span{
  display:inline-flex;
  align-items:center;
  gap:6px;
}
.form-reassurance i{color:var(--accent-2);font-size:.82rem}

/* ============================================================
   ASIDE
   ============================================================ */
.devis-aside{display:flex;flex-direction:column;gap:16px}

.aside-card{
  padding:22px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  transition:var(--trans);
}
.aside-card:hover{
  border-color:rgba(108,92,231,.35);
  background:var(--card-hover);
}

.aside-card-head{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom:14px;
}
.aside-icon{
  width:42px;
  height:42px;
  border-radius:12px;
  display:grid;
  place-items:center;
  font-size:1rem;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  color:#b8aaff;
  flex-shrink:0;
}
.aside-card h4{
  font-size:.95rem;
  font-weight:700;
  color:var(--text);
  letter-spacing:-.01em;
}
.aside-card p{
  font-size:.84rem;
  color:var(--muted);
  line-height:1.6;
}

.steps{display:flex;flex-direction:column;gap:14px;position:relative}
.steps::before{
  content:'';
  position:absolute;
  left:13px;
  top:6px;
  bottom:6px;
  width:2px;
  background:var(--border);
}
.step{display:flex;gap:12px;position:relative}
.step-num{
  width:28px;
  height:28px;
  border-radius:50%;
  display:grid;
  place-items:center;
  font-size:.74rem;
  font-weight:800;
  flex-shrink:0;
  background:rgba(108,92,231,.15);
  border:1.5px solid rgba(108,92,231,.5);
  color:#b8aaff;
  position:relative;
  z-index:1;
}
.step-body{flex:1;padding-top:2px}
.step-body strong{
  display:block;
  font-size:.84rem;
  font-weight:700;
  color:var(--text);
  margin-bottom:2px;
}
.step-body span{
  display:block;
  font-size:.76rem;
  color:var(--muted);
  line-height:1.5;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width:980px){
  .devis-grid{grid-template-columns:1fr;gap:24px}
  .form-row{grid-template-columns:1fr;gap:0}
}
@media (max-width:600px){
  #devis{padding:60px 0 50px}
  .form-card{padding:26px 22px}
  .section-head{margin-bottom:36px}
  .form-reassurance{gap:10px;font-size:.72rem}
}
</style>
</head>
<body>

<section id="devis">
  <div class="container">

    <!-- HEAD -->
    <div class="section-head">
      <span class="section-label">Demande de devis</span>
      <h2>Parlez-nous de <span class="gradient-text">votre projet</span></h2>
      <p>Réponse sous 24 h ouvrées · Sans engagement · Confidentialité garantie</p>
    </div>

    <div class="devis-grid">

      <!-- ============================================================
           FORMULAIRE
           Validation : HTML5 natif + Laravel (aucune validation JS)
           ============================================================ -->
      <!-- En Laravel : ajouter action="" + @csrf -->
      <form class="form-card"
            id="devisForm"
            method="POST"
            enctype="multipart/form-data">

        <!-- Identité -->
        <div class="form-row">
          <div class="field">
            <label for="nom">Nom complet<span class="req">*</span></label>
            <input type="text" id="nom" name="nom"
                   placeholder="Jean Dupont" required autocomplete="name">
          </div>
          <div class="field">
            <label for="email">Email<span class="req">*</span></label>
            <input type="email" id="email" name="email"
                   placeholder="vous@exemple.com" required autocomplete="email">
          </div>
        </div>

        <div class="form-row">
          <div class="field">
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone"
                   placeholder="+225 00 00 00 00" autocomplete="tel">
            <span class="field-hint">Optionnel — pour vous rappeler si besoin</span>
          </div>
          <div class="field">
            <label for="entreprise">Entreprise</label>
            <input type="text" id="entreprise" name="entreprise"
                   placeholder="Nom de votre société" autocomplete="organization">
            <span class="field-hint">Optionnel</span>
          </div>
        </div>

        <!-- Projet -->
        <div class="field">
          <label for="type_projet">Type de projet<span class="req">*</span></label>
          <select id="type_projet" name="type_projet" required>
            <option value="" disabled selected>Choisissez une option…</option>
            <option value="Développement Web">Développement Web</option>
            <option value="Développement Mobile">Développement Mobile</option>
            <option value="API REST">API REST</option>
            <option value="Base de données">Base de données</option>
            <option value="Gestion de projet">Gestion de projet</option>
            <option value="Maintenance & Support">Maintenance &amp; Support</option>
            <option value="Autre">Autre</option>
          </select>
        </div>

        <div class="form-row">
          <div class="field">
            <label for="budget">Budget estimé<span class="req">*</span></label>
            <select id="budget" name="budget" required>
              <option value="" disabled selected>Choisissez une fourchette…</option>
              <option value="< 500 000 FCFA">Moins de 500 000 FCFA</option>
              <option value="500 000 - 1 500 000 FCFA">500 000 – 1 500 000 FCFA</option>
              <option value="1 500 000 - 3 000 000 FCFA">1 500 000 – 3 000 000 FCFA</option>
              <option value="3 000 000 - 5 000 000 FCFA">3 000 000 – 5 000 000 FCFA</option>
              <option value="> 5 000 000 FCFA">Plus de 5 000 000 FCFA</option>
              <option value="À définir">À définir</option>
            </select>
            <span class="field-hint">Une estimation suffit — on affinera ensemble</span>
          </div>
          <div class="field">
            <label for="delai">Délai souhaité<span class="req">*</span></label>
            <select id="delai" name="delai" required>
              <option value="" disabled selected>Choisissez un délai…</option>
              <option value="Urgent (< 1 mois)">Urgent (moins d'1 mois)</option>
              <option value="1 à 3 mois">1 à 3 mois</option>
              <option value="3 à 6 mois">3 à 6 mois</option>
              <option value="Plus de 6 mois">Plus de 6 mois</option>
              <option value="Flexible">Flexible</option>
            </select>
          </div>
        </div>

        <!-- Description -->
        <div class="field">
          <label for="description">Décrivez votre projet<span class="req">*</span></label>
          <textarea id="description" name="description"
                    required minlength="20"
                    placeholder="Objectifs, fonctionnalités clés, public cible, références… Décrivez en quelques lignes ce que vous avez en tête."></textarea>
          <span class="field-hint">Soyez aussi précis que possible — plus on en sait, plus le devis sera juste</span>
        </div>

        <!-- ============================================================
             CAHIER DES CHARGES (optionnel)
             ============================================================ -->
        <div class="field">
          <label for="cahier_des_charges">
            Cahier des charges
            <span class="field-optional">Optionnel</span>
          </label>

          <div class="file-drop" id="fileDrop">
            <input type="file"
                   id="cahier_des_charges"
                   name="cahier_des_charges"
                   accept=".pdf,.doc,.docx,.zip,.png,.jpg,.jpeg"
                   class="file-drop-input">
            <div class="file-drop-inner">
              <div class="file-drop-icon">
                <i class="fa-solid fa-cloud-arrow-up"></i>
              </div>
              <div class="file-drop-text">
                <strong>Glissez votre fichier ici</strong>
                <span>ou <u>cliquez pour parcourir</u></span>
              </div>
              <div class="file-drop-meta">
                PDF, DOC, DOCX, ZIP, images · 10 Mo max
              </div>
            </div>
          </div>

          <!-- Aperçu (rempli par JS) -->
          <div class="file-preview" id="filePreview" hidden>
            <div class="file-preview-icon">
              <i class="fa-solid fa-file"></i>
            </div>
            <div class="file-preview-info">
              <strong id="filePreviewName">—</strong>
              <span id="filePreviewSize">—</span>
            </div>
            <button type="button" class="file-preview-remove"
                    id="filePreviewRemove" aria-label="Retirer le fichier">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <span class="field-hint">
            Si vous avez déjà un cahier des charges, des maquettes ou un document de référence,
            joignez-le — on chiffrera plus précisément.
          </span>
        </div>

        <!-- RGPD -->
        <label class="rgpd">
          <input type="checkbox" id="rgpd" name="rgpd" required>
          <span>
            J'accepte que mes données soient utilisées pour traiter ma demande de devis,
            conformément à la <a href="#">politique de confidentialité</a>.
            <span class="req">*</span>
          </span>
        </label>

        <!-- Bouton -->
        <button type="submit" class="btn btn-primary" id="submitBtn">
          Envoyer ma demande
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
        </button>

        <!-- Réassurance -->
        <div class="form-reassurance">
          <span><i class="fa-solid fa-clock"></i> Réponse sous 24 h</span>
          <span><i class="fa-solid fa-shield-halved"></i> Sans engagement</span>
          <span><i class="fa-solid fa-lock"></i> Données confidentielles</span>
        </div>

        <!-- Message succès (rempli par Laravel via session('success')) -->
        <div class="form-msg ok" id="formMsg" hidden>
          <i class="fa-solid fa-circle-check"></i>
          <span id="formMsgText"></span>
        </div>
      </form>

      <!-- ASIDE -->
      <aside class="devis-aside">

        <div class="aside-card">
          <div class="aside-card-head">
            <div class="aside-icon"><i class="fa-solid fa-list-check"></i></div>
            <h4>Ce qui se passe ensuite</h4>
          </div>
          <div class="steps">
            <div class="step">
              <div class="step-num">1</div>
              <div class="step-body">
                <strong>Réception de votre demande</strong>
                <span>Un référent vous est assigné sous quelques heures.</span>
              </div>
            </div>
            <div class="step">
              <div class="step-num">2</div>
              <div class="step-body">
                <strong>Échange de cadrage</strong>
                <span>Appel ou visio de 30 min pour préciser le besoin.</span>
              </div>
            </div>
            <div class="step">
              <div class="step-num">3</div>
              <div class="step-body">
                <strong>Devis détaillé</strong>
                <span>Proposition chiffrée, planning et livrables.</span>
              </div>
            </div>
            <div class="step">
              <div class="step-num">4</div>
              <div class="step-body">
                <strong>Démarrage</strong>
                <span>On démarre dès validation du devis.</span>
              </div>
            </div>
          </div>
        </div>

        <div class="aside-card">
          <div class="aside-card-head">
            <div class="aside-icon"><i class="fa-solid fa-headset"></i></div>
            <h4>Besoin d'en parler d'abord&nbsp;?</h4>
          </div>
          <p>
            Un doute sur votre besoin ou votre budget ? Écrivez-nous directement,
            on vous répond avec plaisir, sans formulaire.
          </p>
          <p style="margin-top:12px">
            <a href="mailto:contact@devteam.dev" style="color:var(--accent-2);font-weight:600">
              contact@devteam.dev →
            </a>
          </p>
        </div>

        <div class="aside-card">
          <div class="aside-card-head">
            <div class="aside-icon"><i class="fa-solid fa-lock"></i></div>
            <h4>Vos données</h4>
          </div>
          <p>
            Vos informations sont confidentielles et ne sont jamais partagées.
            Elles servent uniquement à traiter votre demande.
          </p>
        </div>

      </aside>

    </div>
  </div>
</section>


<script>
/* ============================================================
   JS — ANIMATIONS UNIQUEMENT
   Aucune validation (HTML5 natif + Laravel s'en chargent)
   Aucun envoi simulé
   ============================================================ */
document.addEventListener('DOMContentLoaded', () => {

  /* ---------- 1. Spinner au moment du submit ---------- */
  const form      = document.getElementById('devisForm');
  const submitBtn = document.getElementById('submitBtn');

  if (form && submitBtn) {
    // Le navigateur déclenche 'submit' uniquement si HTML5 valide tous les champs
    // → spinner affiché juste avant la redirection vers Laravel
    form.addEventListener('submit', () => {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Envoi en cours…';
    });
  }

  /* ---------- 2. Upload fichier — feedback visuel ---------- */
  const fileDrop         = document.getElementById('fileDrop');
  const fileInput        = document.getElementById('cahier_des_charges');
  const filePreview      = document.getElementById('filePreview');
  const filePreviewName  = document.getElementById('filePreviewName');
  const filePreviewSize  = document.getElementById('filePreviewSize');
  const filePreviewRemove = document.getElementById('filePreviewRemove');

  function formatSize(bytes) {
    if (bytes < 1024) return bytes + ' o';
    if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' Ko';
    return (bytes / (1024 * 1024)).toFixed(2) + ' Mo';
  }

  function showPreview(file) {
    if (!file) {
      filePreview.hidden = true;
      return;
    }
    filePreviewName.textContent = file.name;
    filePreviewSize.textContent = formatSize(file.size) + ' · ' + (file.type || 'fichier');
    filePreview.hidden = false;
  }

  if (fileDrop && fileInput) {
    // Sélection via input
    fileInput.addEventListener('change', () => {
      showPreview(fileInput.files[0]);
    });

    // Drag & drop — effets visuels
    ['dragenter', 'dragover'].forEach(evt => {
      fileDrop.addEventListener(evt, (e) => {
        e.preventDefault();
        fileDrop.classList.add('dragover');
      });
    });
    ['dragleave', 'drop'].forEach(evt => {
      fileDrop.addEventListener(evt, (e) => {
        e.preventDefault();
        fileDrop.classList.remove('dragover');
      });
    });

    fileDrop.addEventListener('drop', (e) => {
      const file = e.dataTransfer.files[0];
      if (!file) return;
      // Assigne le fichier à l'input pour qu'il soit soumis avec le form
      const dt = new DataTransfer();
      dt.items.add(file);
      fileInput.files = dt.files;
      showPreview(file);
    });

    // Bouton retirer
    if (filePreviewRemove) {
      filePreviewRemove.addEventListener('click', () => {
        fileInput.value = '';
        showPreview(null);
      });
    }
  }

  /* ---------- 3. Scroll vers message succès au chargement ---------- */
  // (Laravel affiche ce message via session('success') après redirection)
  const formMsg = document.getElementById('formMsg');
  if (formMsg && !formMsg.hidden) {
    requestAnimationFrame(() => {
      formMsg.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
  }

});
</script>

</body>
</html>