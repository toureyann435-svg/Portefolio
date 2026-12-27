<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<title>Inscription — DevTeam</title>
<style>
/* ---------- Auth layout (identique à login.html) ---------- */
body.auth-body{
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:40px 24px;
}
.auth-grid{
  display:grid;
  grid-template-columns:1fr 1fr;
  max-width:1000px;
  width:100%;
  border-radius:var(--radius);
  overflow:hidden;
  border:1px solid var(--border);
  background:var(--card);
  box-shadow:var(--shadow);
}
.auth-brand{
  padding:48px 40px;
  background:linear-gradient(135deg,rgba(108,92,231,.18),rgba(0,212,255,.08));
  border-right:1px solid var(--border);
  display:flex;
  flex-direction:column;
  justify-content:space-between;
  position:relative;
  overflow:hidden;
}
.auth-brand::before{
  content:'';
  position:absolute;
  top:-80px;right:-80px;
  width:280px;height:280px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(108,92,231,.35),transparent 70%);
  pointer-events:none;
}
.auth-brand-content{position:relative;z-index:1}
.auth-brand .logo{font-size:1.4rem;margin-bottom:36px}
.auth-brand h1{
  font-size:clamp(1.6rem,2.4vw,2.1rem);
  font-weight:800;
  line-height:1.2;
  letter-spacing:-.02em;
  margin-bottom:14px;
}
.auth-brand p{
  color:var(--muted);
  font-size:.95rem;
  max-width:340px;
}
.auth-features{
  position:relative;
  z-index:1;
  margin-top:32px;
  display:flex;
  flex-direction:column;
  gap:14px;
}
.auth-feature{
  display:flex;
  align-items:center;
  gap:12px;
  font-size:.88rem;
  color:var(--muted);
}
.auth-feature i{
  color:var(--accent-2);
  font-size:.9rem;
}

.auth-form{
  padding:48px 40px;
  display:flex;
  flex-direction:column;
  justify-content:center;
}
.auth-back{
  display:inline-flex;
  align-items:center;
  gap:8px;
  font-size:.85rem;
  color:var(--muted);
  margin-bottom:24px;
  transition:var(--trans);
}
.auth-back:hover{color:var(--text);gap:12px}

.auth-form h2{
  font-size:1.5rem;
  font-weight:800;
  letter-spacing:-.02em;
  margin-bottom:6px;
}
.auth-sub{
  color:var(--muted);
  font-size:.9rem;
  margin-bottom:28px;
}

.auth-form .field{margin-bottom:16px}

.auth-password-wrap{position:relative}
.auth-password-wrap input{padding-right:44px}
.auth-toggle-pw{
  position:absolute;
  top:50%;
  right:12px;
  transform:translateY(-50%);
  background:none;
  border:none;
  color:var(--muted);
  cursor:pointer;
  font-size:.9rem;
  padding:6px;
  display:grid;
  place-items:center;
  transition:var(--trans);
}
.auth-toggle-pw:hover{color:var(--text)}

/* Force du mot de passe */
.pw-strength{
  margin-top:8px;
  display:flex;
  gap:4px;
}
.pw-strength-bar{
  flex:1;
  height:4px;
  border-radius:100px;
  background:rgba(255,255,255,.08);
  transition:var(--trans);
}
.pw-strength-bar.weak{background:#ff6b9d}
.pw-strength-bar.medium{background:#febc2e}
.pw-strength-bar.strong{background:#2ecc71}
.pw-strength-label{
  display:block;
  margin-top:6px;
  font-size:.72rem;
  color:var(--muted);
  min-height:1em;
}

/* Checkbox conditions */
.auth-terms{
  display:flex;
  align-items:flex-start;
  gap:10px;
  margin:6px 0 20px;
  font-size:.84rem;
  color:var(--muted);
  line-height:1.5;
}
.auth-terms input[type="checkbox"]{
  width:16px;height:16px;
  margin-top:3px;
  accent-color:#6c5ce7;
  cursor:pointer;
  flex-shrink:0;
}
.auth-terms a{
  color:var(--accent-2);
  font-weight:600;
}

.auth-form .btn{width:100%;margin-bottom:8px}

.auth-divider{
  display:flex;
  align-items:center;
  gap:12px;
  margin:20px 0;
  color:var(--muted);
  font-size:.78rem;
  text-transform:uppercase;
  letter-spacing:.1em;
}
.auth-divider::before,
.auth-divider::after{
  content:'';
  flex:1;
  height:1px;
  background:var(--border);
}

.auth-socials{
  display:flex;
  gap:10px;
  margin-bottom:20px;
}
.auth-social-btn{
  flex:1;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  padding:12px;
  border-radius:12px;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--text);
  font-size:.85rem;
  font-weight:600;
  cursor:pointer;
  transition:var(--trans);
}
.auth-social-btn:hover{
  background:rgba(255,255,255,.09);
  border-color:rgba(108,92,231,.5);
}
.auth-social-btn i{font-size:1rem}

.auth-switch{
  text-align:center;
  font-size:.87rem;
  color:var(--muted);
}
.auth-switch a{
  color:var(--accent-2);
  font-weight:600;
  transition:var(--trans);
}
.auth-switch a:hover{color:#7ee5ff}

.form-msg.error{
  display:block;
  background:rgba(255,107,157,.12);
  border:1px solid rgba(255,107,157,.35);
  color:#ff6b9d;
}
.form-msg.ok{
  display:block;
  background:rgba(46,204,113,.12);
  border:1px solid rgba(46,204,113,.35);
  color:#2ecc71;
}

/* Responsive */
@media (max-width:820px){
  .auth-grid{grid-template-columns:1fr}
  .auth-brand{
    padding:36px 28px;
    border-right:none;
    border-bottom:1px solid var(--border);
  }
  .auth-brand .logo{margin-bottom:20px}
  .auth-features{display:none}
  .auth-form{padding:36px 28px}
}
@media (max-width:480px){
  body.auth-body{padding:20px 14px}
  .auth-brand{padding:28px 22px}
  .auth-form{padding:28px 22px}
}
</style>
</head>

<body class="auth-body">

<div class="auth-grid">

  <!-- ============ PANNEAU GAUCHE ============ -->
  <div class="auth-brand">
    <div class="auth-brand-content">
      <a href="index.html" class="logo">
        <span class="logo-mark">D</span>
        <span>Dev<span class="gradient-text">Team</span></span>
      </a>
      <h1>Créons quelque chose <span class="gradient-text">d'exception</span></h1>
      <p>
        Créez votre compte pour démarrer un projet avec notre équipe,
        suivre son avancement et échanger en direct.
      </p>
    </div>

    <div class="auth-features">
      <div class="auth-feature">
        <i class="fa-solid fa-circle-check"></i>
        Un espace client dédié
      </div>
      <div class="auth-feature">
        <i class="fa-solid fa-circle-check"></i>
        Suivi de projet en temps réel
      </div>
      <div class="auth-feature">
        <i class="fa-solid fa-circle-check"></i>
        Devis et factures en ligne
      </div>
    </div>
  </div>

  <!-- ============ FORMULAIRE ============ -->
  <div class="auth-form">
    <a href="{{ route('index') }}" class="auth-back">
      <i class="fa-solid fa-arrow-left"></i>
      Retour à l'accueil
    </a>

    <h2>Créer un compte</h2>
    <p class="auth-sub">Quelques secondes suffisent pour rejoindre l'aventure.</p>

    <!-- Remplace action="#" par : action="{{ route('register') }}" method="POST" et ajoute @csrf en Laravel -->
    <form id="registerForm" method="POST" action="#" novalidate>

      <div class="field">
        <label for="name">Nom complet</label>
        <input type="text" id="name" name="name"
               placeholder="Jean Dupont"
               required autocomplete="name">
      </div>

      <div class="field">
        <label for="email">Adresse email</label>
        <input type="email" id="email" name="email"
               placeholder="vous@exemple.com"
               required autocomplete="email">
      </div>

      <div class="field">
        <label for="password">Mot de passe</label>
        <div class="auth-password-wrap">
          <input type="password" id="password" name="password"
                 placeholder="Choisissez un mot de passe solide"
                 required autocomplete="new-password">
          <button type="button" class="auth-toggle-pw"
                  data-target="password" aria-label="Afficher le mot de passe">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
        <div class="pw-strength" id="pwStrength">
          <div class="pw-strength-bar"></div>
          <div class="pw-strength-bar"></div>
          <div class="pw-strength-bar"></div>
          <div class="pw-strength-bar"></div>
        </div>
        <span class="pw-strength-label" id="pwStrengthLabel"></span>
      </div>

      <div class="field">
        <label for="password_confirmation">Confirmer le mot de passe</label>
        <div class="auth-password-wrap">
          <input type="password" id="password_confirmation" name="password_confirmation"
                 placeholder="Répétez votre mot de passe"
                 required autocomplete="new-password">
          <button type="button" class="auth-toggle-pw"
                  data-target="password_confirmation" aria-label="Afficher le mot de passe">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
      </div>

      <label class="auth-terms">
        <input type="checkbox" name="terms" required>
        <span>
          J'accepte les <a href="#">conditions d'utilisation</a>
          et la <a href="#">politique de confidentialité</a>.
        </span>
      </label>

      <button type="submit" class="btn btn-primary">
        Créer mon compte
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
      </button>

      <div class="form-msg" id="formMsg"></div>
    </form>

    <div class="auth-divider">ou</div>

    <div class="auth-socials">
      <button type="button" class="auth-social-btn">
        <i class="fa-brands fa-google"></i>
        Google
      </button>
      <button type="button" class="auth-social-btn">
        <i class="fa-brands fa-github"></i>
        GitHub
      </button>
    </div>

    <p class="auth-switch">
      Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
    </p>
  </div>

</div>

<script>
/* Toggle visibilité mot de passe */
document.querySelectorAll('.auth-toggle-pw').forEach(btn => {
  btn.addEventListener('click', () => {
    const input = document.getElementById(btn.dataset.target);
    if (!input) return;
    input.type = input.type === 'password' ? 'text' : 'password';
    btn.innerHTML = input.type === 'password'
      ? '<i class="fa-solid fa-eye"></i>'
      : '<i class="fa-solid fa-eye-slash"></i>';
  });
});

/* Force du mot de passe */
const passwordInput = document.getElementById('password');
const bars = document.querySelectorAll('#pwStrength .pw-strength-bar');
const label = document.getElementById('pwStrengthLabel');

function scorePassword(pw){
  let score = 0;
  if (pw.length >= 8) score++;
  if (/[A-Z]/.test(pw)) score++;
  if (/[0-9]/.test(pw)) score++;
  if (/[^A-Za-z0-9]/.test(pw)) score++;
  return score;
}

function updateStrength(){
  const pw = passwordInput.value;
  const score = pw ? scorePassword(pw) : 0;

  bars.forEach(b => b.className = 'pw-strength-bar');

  let text = '';
  if (score === 0) { text = ''; }
  else if (score <= 2) {
    bars[0].classList.add('weak');
    text = 'Mot de passe faible';
  } else if (score === 3) {
    bars[0].classList.add('medium');
    bars[1].classList.add('medium');
    text = 'Mot de passe moyen';
  } else {
    bars.forEach(b => b.classList.add('strong'));
    text = 'Mot de passe fort';
  }
  label.textContent = text;
}

passwordInput.addEventListener('input', updateStrength);

/* Validation front */
const registerForm = document.getElementById('registerForm');
const formMsg = document.getElementById('formMsg');

registerForm.addEventListener('submit', (e) => {
  e.preventDefault();

  const name = registerForm.name.value.trim();
  const email = registerForm.email.value.trim();
  const pw = registerForm.password.value;
  const pwConfirm = registerForm.password_confirmation.value;
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (!name || !email || !pw || !pwConfirm) {
    formMsg.className = 'form-msg error';
    formMsg.textContent = '⚠️ Merci de remplir tous les champs.';
    return;
  }
  if (!emailRegex.test(email)) {
    formMsg.className = 'form-msg error';
    formMsg.textContent = '⚠️ Adresse email invalide.';
    return;
  }
  if (pw.length < 8) {
    formMsg.className = 'form-msg error';
    formMsg.textContent = '⚠️ Le mot de passe doit contenir au moins 8 caractères.';
    return;
  }
  if (pw !== pwConfirm) {
    formMsg.className = 'form-msg error';
    formMsg.textContent = '⚠️ Les mots de passe ne correspondent pas.';
    return;
  }
  if (!registerForm.terms.checked) {
    formMsg.className = 'form-msg error';
    formMsg.textContent = '⚠️ Vous devez accepter les conditions.';
    return;
  }

  // TODO : fetch vers Laravel (POST /register)
  formMsg.className = 'form-msg ok';
  formMsg.textContent = '✅ Compte créé avec succès. Redirection…';
});
</script>

</body>
</html>