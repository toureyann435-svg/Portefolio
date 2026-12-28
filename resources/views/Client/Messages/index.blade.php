{{-- ============================================================
     resources/views/Client/messages.blade.php
     Messagerie client — liste des conversations + chat.
     ============================================================ --}}
@extends('Client.sidebar')

@section('title', 'Messages — DevTeam')

@section('styles')
<style>
/* ============================================================
   MESSAGES SHELL (2 colonnes)
   ============================================================ */
.messages-shell{
  display:grid;
  grid-template-columns:340px 1fr;
  height:calc(100vh - 180px);
  min-height:520px;
  max-height:900px;
  border-radius:var(--radius);
  overflow:hidden;
  border:1px solid var(--border);
  background:var(--card);
  box-shadow:0 18px 45px rgba(0,0,0,.25);
}

/* ============================================================
   LEFT — LISTE DES CONVERSATIONS
   ============================================================ */
.conv-list{
  display:flex;
  flex-direction:column;
  min-width:0;
  min-height:0;
  border-right:1px solid var(--border);
  background:rgba(15,21,35,.4);
}

.conv-list-head{
  padding:16px;
  border-bottom:1px solid var(--border);
  flex-shrink:0;
}
.conv-list-head h3{
  font-size:.78rem;
  font-weight:700;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--muted);
  margin-bottom:12px;
  display:flex;
  align-items:center;
  justify-content:space-between;
}
.conv-list-head h3 span{
  font-size:.72rem;
  color:var(--accent-2);
  font-weight:700;
  padding:2px 8px;
  border-radius:100px;
  background:rgba(0,212,255,.12);
  border:1px solid rgba(0,212,255,.25);
  letter-spacing:.04em;
}

/* Search box (aligné sur la page Projets) */
.search-box{
  position:relative;
  width:100%;
}
.search-box i{
  position:absolute;
  left:12px;
  top:50%;
  transform:translateY(-50%);
  color:var(--muted);
  font-size:.82rem;
  pointer-events:none;
}
.search-box input{
  width:100%;
  padding:10px 14px 10px 36px;
  border-radius:10px;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--text);
  font-size:.84rem;
  transition:var(--trans);
}
.search-box input::placeholder{color:#5c6880}
.search-box input:focus{
  outline:none;
  border-color:var(--accent);
  background:rgba(108,92,231,.06);
  box-shadow:0 0 0 3px rgba(108,92,231,.15);
}

.conv-list-body{
  flex:1;
  min-height:0;
  overflow-y:auto;
  padding:8px;
  scrollbar-width:thin;
  scrollbar-color:rgba(255,255,255,.12) transparent;
}
.conv-list-body::-webkit-scrollbar{width:6px}
.conv-list-body::-webkit-scrollbar-thumb{
  background:rgba(255,255,255,.12);
  border-radius:100px;
}
.conv-list-body::-webkit-scrollbar-track{background:transparent}

/* Item conversation */
.conv-item{
  display:flex;
  align-items:center;
  gap:12px;
  padding:12px;
  border-radius:12px;
  cursor:pointer;
  transition:var(--trans);
  position:relative;
  text-decoration:none;
  color:inherit;
  border:1px solid transparent;
}
.conv-item:hover{
  background:rgba(255,255,255,.04);
}
.conv-item.active{
  background:linear-gradient(90deg,rgba(108,92,231,.18),rgba(0,212,255,.06));
  border-color:rgba(108,92,231,.28);
}
.conv-item.active::before{
  content:'';
  position:absolute;
  left:0;
  top:50%;
  transform:translateY(-50%);
  width:3px;
  height:28px;
  border-radius:0 3px 3px 0;
  background:var(--grad);
}
.conv-item.hide{display:none}

.conv-avatar{
  width:44px;
  height:44px;
  border-radius:12px;
  display:grid;
  place-items:center;
  font-size:.86rem;
  font-weight:800;
  color:#fff;
  flex-shrink:0;
  position:relative;
}
.conv-avatar.online::after{
  content:'';
  position:absolute;
  bottom:-2px;
  right:-2px;
  width:12px;
  height:12px;
  border-radius:50%;
  background:#2ecc71;
  border:2px solid var(--card);
}

/* Couleurs avatars (identiques au reste du site) */
.ta-1{background:linear-gradient(135deg,#6c5ce7,#a29bfe)}
.ta-2{background:linear-gradient(135deg,#00b4d8,#0077b6)}
.ta-3{background:linear-gradient(135deg,#ff6b9d,#c44569)}
.ta-4{background:linear-gradient(135deg,#f0932b,#e17055)}
.ta-team{background:linear-gradient(135deg,#00b894,#00d4ff)}

.conv-body{flex:1;min-width:0}
.conv-top{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:8px;
  margin-bottom:4px;
}
.conv-name{
  font-size:.88rem;
  font-weight:700;
  color:var(--text);
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}
.conv-time{
  font-size:.68rem;
  color:var(--muted);
  flex-shrink:0;
  font-weight:500;
}
.conv-preview{
  font-size:.78rem;
  color:var(--muted);
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
  display:block;
}
.conv-unread{
  padding:2px 7px;
  border-radius:100px;
  font-size:.66rem;
  font-weight:700;
  background:var(--grad);
  color:#fff;
  flex-shrink:0;
  min-width:18px;
  text-align:center;
  box-shadow:0 4px 10px rgba(108,92,231,.35);
}

/* Empty state dans la liste */
.conv-empty{
  display:none;
  flex-direction:column;
  align-items:center;
  text-align:center;
  padding:40px 20px;
  color:var(--muted);
}
.conv-empty.show{display:flex}
.conv-empty i{
  font-size:1.6rem;
  margin-bottom:10px;
  opacity:.5;
}
.conv-empty p{font-size:.82rem}

/* ============================================================
   RIGHT — VUE CONVERSATION
   ============================================================ */
.conv-view{
  display:flex;
  flex-direction:column;
  min-width:0;
  min-height:0;
  background:var(--card);
}

.conv-view-head{
  display:flex;
  align-items:center;
  gap:14px;
  padding:14px 20px;
  border-bottom:1px solid var(--border);
  flex-shrink:0;
}

.conv-back{
  display:none;
  width:36px;
  height:36px;
  border-radius:10px;
  border:1px solid var(--border);
  background:rgba(255,255,255,.04);
  color:var(--text);
  cursor:pointer;
  transition:var(--trans);
  align-items:center;
  justify-content:center;
  flex-shrink:0;
  font-size:.9rem;
}
.conv-back:hover{background:rgba(255,255,255,.09)}

.conv-view-avatar{
  width:42px;
  height:42px;
  border-radius:12px;
  display:grid;
  place-items:center;
  font-size:.82rem;
  font-weight:800;
  color:#fff;
  flex-shrink:0;
}
.conv-view-info{flex:1;min-width:0}
.conv-view-info strong{
  display:block;
  font-size:.94rem;
  font-weight:700;
  color:var(--text);
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}
.conv-view-info span{
  display:flex;
  align-items:center;
  gap:6px;
  font-size:.74rem;
  color:var(--muted);
  margin-top:2px;
}
.conv-status-dot{
  width:7px;
  height:7px;
  border-radius:50%;
  background:#2ecc71;
  flex-shrink:0;
}

.conv-view-actions{
  display:flex;
  gap:8px;
  flex-shrink:0;
}
.conv-icon-btn{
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
  font-size:.88rem;
}
.conv-icon-btn:hover{
  color:var(--text);
  border-color:rgba(108,92,231,.45);
  background:rgba(108,92,231,.08);
}

/* ============================================================
   MESSAGES
   ============================================================ */
.conv-messages{
  flex:1;
  min-height:0;
  overflow-y:auto;
  padding:20px;
  display:flex;
  flex-direction:column;
  gap:14px;
  scrollbar-width:thin;
  scrollbar-color:rgba(255,255,255,.12) transparent;
}
.conv-messages::-webkit-scrollbar{width:6px}
.conv-messages::-webkit-scrollbar-thumb{
  background:rgba(255,255,255,.12);
  border-radius:100px;
}
.conv-messages::-webkit-scrollbar-track{background:transparent}

.msg-date-sep{
  align-self:center;
  font-size:.68rem;
  font-weight:700;
  letter-spacing:.1em;
  text-transform:uppercase;
  color:var(--muted);
  padding:4px 12px;
  border-radius:100px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  margin:6px 0;
}

.msg{
  display:flex;
  gap:10px;
  max-width:75%;
}
.msg.theirs{align-self:flex-start}
.msg.mine{
  align-self:flex-end;
  flex-direction:row-reverse;
}

.msg-avatar{
  width:30px;
  height:30px;
  border-radius:50%;
  display:grid;
  place-items:center;
  font-size:.64rem;
  font-weight:800;
  color:#fff;
  flex-shrink:0;
  align-self:flex-end;
}

.msg-bubble-wrap{
  display:flex;
  flex-direction:column;
  gap:4px;
  min-width:0;
}
.msg.mine .msg-bubble-wrap{align-items:flex-end}

.msg-author{
  font-size:.72rem;
  font-weight:600;
  color:var(--muted);
  padding:0 4px;
}

.msg-bubble{
  padding:10px 14px;
  border-radius:14px;
  font-size:.86rem;
  line-height:1.5;
  word-wrap:break-word;
  overflow-wrap:break-word;
  max-width:100%;
}
.msg.theirs .msg-bubble{
  background:rgba(255,255,255,.05);
  border:1px solid var(--border);
  color:var(--text);
  border-bottom-left-radius:4px;
}
.msg.mine .msg-bubble{
  background:var(--grad);
  color:#fff;
  border-bottom-right-radius:4px;
  box-shadow:0 6px 18px rgba(108,92,231,.28);
}

.msg-time{
  font-size:.66rem;
  color:var(--muted);
  padding:0 4px;
}

/* Pièce jointe dans un message */
.msg-attachment{
  display:flex;
  align-items:center;
  gap:10px;
  padding:10px 12px;
  border-radius:12px;
  background:rgba(0,0,0,.18);
  border:1px solid var(--border);
  margin-top:8px;
  font-size:.78rem;
  cursor:pointer;
  transition:var(--trans);
  text-decoration:none;
  color:inherit;
}
.msg.mine .msg-attachment{
  background:rgba(0,0,0,.15);
  border-color:rgba(255,255,255,.15);
}
.msg-attachment:hover{border-color:rgba(0,212,255,.45)}
.msg-attachment i{
  color:var(--accent-2);
  font-size:1.1rem;
  flex-shrink:0;
}
.msg-attachment div{min-width:0}
.msg-attachment strong{
  color:#fff;
  display:block;
  font-weight:600;
  white-space:nowrap;
  overflow:hidden;
  text-overflow:ellipsis;
}
.msg-attachment span{
  color:var(--muted);
  font-size:.7rem;
  display:block;
  margin-top:1px;
}

/* ============================================================
   COMPOSER (input en bas)
   ============================================================ */
.conv-composer{
  display:flex;
  align-items:flex-end;
  gap:10px;
  padding:14px 20px;
  border-top:1px solid var(--border);
  background:rgba(10,14,23,.4);
  flex-shrink:0;
}

.composer-input-wrap{
  flex:1;
  position:relative;
  min-width:0;
}

.composer-input{
  width:100%;
  padding:12px 44px 12px 16px;
  border-radius:12px;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--text);
  font-size:.88rem;
  font-family:inherit;
  resize:none;
  min-height:46px;
  max-height:140px;
  line-height:1.4;
  transition:var(--trans);
  display:block;
}
.composer-input::placeholder{color:#5c6880}
.composer-input:focus{
  outline:none;
  border-color:var(--accent);
  background:rgba(108,92,231,.06);
  box-shadow:0 0 0 3px rgba(108,92,231,.15);
}

.composer-attach{
  position:absolute;
  right:8px;
  bottom:8px;
  width:32px;
  height:32px;
  border-radius:9px;
  border:none;
  background:transparent;
  color:var(--muted);
  cursor:pointer;
  transition:var(--trans);
  display:grid;
  place-items:center;
  font-size:.88rem;
}
.composer-attach:hover{
  color:var(--accent-2);
  background:rgba(0,212,255,.08);
}

.composer-send{
  width:46px;
  height:46px;
  border-radius:12px;
  border:none;
  background:var(--grad);
  color:#fff;
  cursor:pointer;
  transition:var(--trans);
  display:grid;
  place-items:center;
  font-size:.95rem;
  box-shadow:0 8px 22px rgba(108,92,231,.35);
  flex-shrink:0;
}
.composer-send:hover{
  transform:translateY(-2px);
  box-shadow:0 12px 30px rgba(108,92,231,.5);
}
.composer-send:disabled{
  opacity:.45;
  cursor:not-allowed;
  transform:none;
  box-shadow:none;
}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width:900px){
  .messages-shell{
    grid-template-columns:1fr;
    height:calc(100vh - 160px);
  }
  .conv-list{border-right:none}
  .conv-view{display:none}
  .messages-shell.chat-open .conv-list{display:none}
  .messages-shell.chat-open .conv-view{display:flex}
  .conv-back{display:grid}
}

@media (max-width:600px){
  .messages-shell{height:calc(100vh - 130px);min-height:420px}
  .conv-messages{padding:16px}
  .conv-composer{padding:12px 16px}
  .conv-view-head{padding:12px 16px;gap:10px}
  .conv-view-actions{gap:6px}
  .conv-view-actions .conv-icon-btn{width:32px;height:32px}
  .msg{max-width:88%}
  .msg-bubble{padding:9px 12px;font-size:.84rem}
  .conv-item{padding:10px}
  .conv-avatar{width:40px;height:40px;font-size:.8rem}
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
    <h1>Messages</h1>
    <p>Échangez avec l'équipe et suivez vos projets</p>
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
     MESSAGES SHELL
     ============================================================ -->
<div class="messages-shell" id="messagesShell">

  <!-- ============================================================
       LEFT — LISTE DES CONVERSATIONS
       ============================================================ -->
  <aside class="conv-list">

    <div class="conv-list-head">
      <h3>Conversations <span id="convCount">6</span></h3>
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="convSearch"
               placeholder="Rechercher…"
               autocomplete="off">
      </div>
    </div>

    <div class="conv-list-body" id="convList">

      <!-- Conv 1 : Équipe HomeAccess (active) -->
      <a class="conv-item active" data-conv="homeaccess">
        <div class="conv-avatar ta-team online">EH</div>
        <div class="conv-body">
          <div class="conv-top">
            <span class="conv-name">Équipe HomeAccess</span>
            <span class="conv-time">14:32</span>
          </div>
          <span class="conv-preview">Aïcha : La phase 2 est validée ✅</span>
        </div>
      </a>

      <!-- Conv 2 : Équipe MarketPro (2 non lus) -->
      <a class="conv-item" data-conv="marketpro">
        <div class="conv-avatar ta-1">MP</div>
        <div class="conv-body">
          <div class="conv-top">
            <span class="conv-name">Équipe MarketPro</span>
            <span class="conv-time">11:15</span>
          </div>
          <span class="conv-preview">Salomon : On a besoin de votre validation…</span>
        </div>
        <span class="conv-unread">2</span>
      </a>

      <!-- Conv 3 : Sarah Bamba -->
      <a class="conv-item" data-conv="sarah">
        <div class="conv-avatar ta-3 online">SB</div>
        <div class="conv-body">
          <div class="conv-top">
            <span class="conv-name">Sarah Bamba</span>
            <span class="conv-time">Hier</span>
          </div>
          <span class="conv-preview">Thanks! Let me know if you find anything.</span>
        </div>
      </a>

      <!-- Conv 4 : Kouassi Marc (1 non lu) -->
      <a class="conv-item" data-conv="kouassi">
        <div class="conv-avatar ta-2">KM</div>
        <div class="conv-body">
          <div class="conv-top">
            <span class="conv-name">Kouassi Marc</span>
            <span class="conv-time">Hier</span>
          </div>
          <span class="conv-preview">You're welcome 👌</span>
        </div>
        <span class="conv-unread">1</span>
      </a>

      <!-- Conv 5 : Aïcha Doumbia -->
      <a class="conv-item" data-conv="aicha">
        <div class="conv-avatar ta-4 online">AD</div>
        <div class="conv-body">
          <div class="conv-top">
            <span class="conv-name">Aïcha Doumbia</span>
            <span class="conv-time">Il y a 2 j</span>
          </div>
          <span class="conv-preview">👍</span>
        </div>
      </a>

      <!-- Conv 6 : Support DevTeam -->
      <a class="conv-item" data-conv="support">
        <div class="conv-avatar ta-team">DT</div>
        <div class="conv-body">
          <div class="conv-top">
            <span class="conv-name">Support DevTeam</span>
            <span class="conv-time">Il y a 1 sem.</span>
          </div>
          <span class="conv-preview">How can we help you today?</span>
        </div>
      </a>

      <!-- Empty state (recherche sans résultat) -->
      <div class="conv-empty" id="convEmpty">
        <i class="fa-solid fa-magnifying-glass"></i>
        <p>Aucune conversation ne correspond à votre recherche.</p>
      </div>

    </div>
  </aside>


  <!-- ============================================================
       RIGHT — VUE CONVERSATION
       ============================================================ -->
  <section class="conv-view" id="convView">

    <!-- Header dynamique -->
    <div class="conv-view-head">
      <button class="conv-back" id="convBack" aria-label="Retour aux conversations">
        <i class="fa-solid fa-arrow-left"></i>
      </button>

      <div class="conv-view-avatar ta-team" id="viewAvatar">EH</div>
      <div class="conv-view-info">
        <strong id="viewName">Équipe HomeAccess</strong>
        <span id="viewStatus">
          <span class="conv-status-dot"></span>
          4 membres · en ligne
        </span>
      </div>

      <div class="conv-view-actions">
        <button class="conv-icon-btn" aria-label="Rechercher dans la conversation">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <button class="conv-icon-btn" aria-label="Plus d'options">
          <i class="fa-solid fa-ellipsis-vertical"></i>
        </button>
      </div>
    </div>


    <!-- ============================================================
         MESSAGES — Conversation 1 : Équipe HomeAccess
         ============================================================ -->
    <div class="conv-messages" data-conv-messages="homeaccess">
      <div class="msg-date-sep">Aujourd'hui</div>

      <div class="msg theirs">
        <div class="msg-avatar ta-4">AD</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Aïcha Doumbia</span>
          <div class="msg-bubble">
            Bonjour Jean 👋<br>
            Nous avons bien avancé sur HomeAccess cette semaine !
          </div>
          <span class="msg-time">10:24</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-4">AD</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Aïcha Doumbia</span>
          <div class="msg-bubble">
            La phase de développement est maintenant à 75%.
            <a href="#" class="msg-attachment">
              <i class="fa-solid fa-file-pdf"></i>
              <div>
                <strong>Maquettes_v2.pdf</strong>
                <span>PDF · 8,1 Mo</span>
              </div>
            </a>
          </div>
          <span class="msg-time">10:25</span>
        </div>
      </div>

      <div class="msg mine">
        <div class="msg-avatar ta-team">JD</div>
        <div class="msg-bubble-wrap">
          <div class="msg-bubble">
            Excellent travail ! Quand est prévue la livraison ?
          </div>
          <span class="msg-time">10:30</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-4">AD</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Aïcha Doumbia</span>
          <div class="msg-bubble">
            Si tout se passe bien, le 15 mai. On vous tient au courant. 👍
          </div>
          <span class="msg-time">10:32</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-2">KM</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Kouassi Marc</span>
          <div class="msg-bubble">
            Petite précision : l'intégration QR Code côté API est terminée ✅
          </div>
          <span class="msg-time">14:28</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-4">AD</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Aïcha Doumbia</span>
          <div class="msg-bubble">
            La phase 2 est validée ✅
          </div>
          <span class="msg-time">14:32</span>
        </div>
      </div>
    </div>


    <!-- ============================================================
         MESSAGES — Conversation 2 : Équipe MarketPro
         ============================================================ -->
    <div class="conv-messages" data-conv-messages="marketpro" style="display:none">
      <div class="msg-date-sep">Aujourd'hui</div>

      <div class="msg theirs">
        <div class="msg-avatar ta-1">TS</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">TOURE Salomon</span>
          <div class="msg-bubble">
            Bonjour Jean, on a besoin de votre validation sur 2 points pour MarketPro :
          </div>
          <span class="msg-time">11:12</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-1">TS</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">TOURE Salomon</span>
          <div class="msg-bubble">
            1️⃣ Validation du design de la page panier<br>
            2️⃣ Choix du prestataire de paiement
          </div>
          <span class="msg-time">11:14</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-1">TS</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">TOURE Salomon</span>
          <div class="msg-bubble">
            On a besoin de votre retour avant vendredi pour ne pas décaler le planning.
          </div>
          <span class="msg-time">11:15</span>
        </div>
      </div>
    </div>


    <!-- ============================================================
         MESSAGES — Conversation 3 : Sarah Bamba
         ============================================================ -->
    <div class="conv-messages" data-conv-messages="sarah" style="display:none">
      <div class="msg-date-sep">Hier</div>

      <div class="msg theirs">
        <div class="msg-avatar ta-3">SB</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Sarah Bamba</span>
          <div class="msg-bubble">
            Hi Jean, I pushed the latest build 🚀
          </div>
          <span class="msg-time">18:04</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-3">SB</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Sarah Bamba</span>
          <div class="msg-bubble">
            Can you test on Android? Would love your feedback before we publish.
          </div>
          <span class="msg-time">18:05</span>
        </div>
      </div>

      <div class="msg mine">
        <div class="msg-avatar ta-team">JD</div>
        <div class="msg-bubble-wrap">
          <div class="msg-bubble">
            Sure, I'll test it tonight.
          </div>
          <span class="msg-time">19:20</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-3">SB</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Sarah Bamba</span>
          <div class="msg-bubble">
            Thanks! Let me know if you find anything. 😊
          </div>
          <span class="msg-time">19:22</span>
        </div>
      </div>
    </div>


    <!-- ============================================================
         MESSAGES — Conversation 4 : Kouassi Marc
         ============================================================ -->
    <div class="conv-messages" data-conv-messages="kouassi" style="display:none">
      <div class="msg-date-sep">Hier</div>

      <div class="msg theirs">
        <div class="msg-avatar ta-2">KM</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Kouassi Marc</span>
          <div class="msg-bubble">
            The API documentation has been updated.
            <a href="#" class="msg-attachment">
              <i class="fa-solid fa-file-lines"></i>
              <div>
                <strong>Documentation_API_v1.2.pdf</strong>
                <span>PDF · 1,1 Mo</span>
              </div>
            </a>
          </div>
          <span class="msg-time">15:10</span>
        </div>
      </div>

      <div class="msg mine">
        <div class="msg-avatar ta-team">JD</div>
        <div class="msg-bubble-wrap">
          <div class="msg-bubble">
            Nice, thanks!
          </div>
          <span class="msg-time">15:42</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-2">KM</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Kouassi Marc</span>
          <div class="msg-bubble">
            You're welcome 👌
          </div>
          <span class="msg-time">15:43</span>
        </div>
      </div>
    </div>


    <!-- ============================================================
         MESSAGES — Conversation 5 : Aïcha Doumbia
         ============================================================ -->
    <div class="conv-messages" data-conv-messages="aicha" style="display:none">
      <div class="msg-date-sep">Il y a 2 jours</div>

      <div class="msg theirs">
        <div class="msg-avatar ta-4">AD</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Aïcha Doumbia</span>
          <div class="msg-bubble">
            On a finalisé le planning pour la phase 3.
          </div>
          <span class="msg-time">09:12</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-4">AD</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Aïcha Doumbia</span>
          <div class="msg-bubble">
            Let me know if you have questions.
          </div>
          <span class="msg-time">09:13</span>
        </div>
      </div>

      <div class="msg mine">
        <div class="msg-avatar ta-team">JD</div>
        <div class="msg-bubble-wrap">
          <div class="msg-bubble">
            Perfect, thanks for the update!
          </div>
          <span class="msg-time">09:35</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-4">AD</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Aïcha Doumbia</span>
          <div class="msg-bubble">👍</div>
          <span class="msg-time">09:36</span>
        </div>
      </div>
    </div>


    <!-- ============================================================
         MESSAGES — Conversation 6 : Support DevTeam
         ============================================================ -->
    <div class="conv-messages" data-conv-messages="support" style="display:none">
      <div class="msg-date-sep">Il y a 1 semaine</div>

      <div class="msg theirs">
        <div class="msg-avatar ta-team">DT</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Support DevTeam</span>
          <div class="msg-bubble">
            Welcome to DevTeam Support! 👋
          </div>
          <span class="msg-time">10:00</span>
        </div>
      </div>

      <div class="msg theirs">
        <div class="msg-avatar ta-team">DT</div>
        <div class="msg-bubble-wrap">
          <span class="msg-author">Support DevTeam</span>
          <div class="msg-bubble">
            How can we help you today?
          </div>
          <span class="msg-time">10:00</span>
        </div>
      </div>
    </div>


    <!-- ============================================================
         COMPOSER
         ============================================================ -->
    <form class="conv-composer" id="convComposer">
      <div class="composer-input-wrap">
        <textarea class="composer-input"
                  id="composerInput"
                  rows="1"
                  placeholder="Écrire un message…"></textarea>
        <button type="button" class="composer-attach" aria-label="Joindre un fichier">
          <i class="fa-solid fa-paperclip"></i>
        </button>
      </div>
      <button type="submit" class="composer-send" id="composerSend" aria-label="Envoyer" disabled>
        <i class="fa-solid fa-paper-plane"></i>
      </button>
    </form>

  </section>

</div>

@endsection


@section('scripts')
<script>
/* ============================================================
   MESSAGES — Scripts spécifiques
   ============================================================ */
document.addEventListener('DOMContentLoaded', () => {

  const shell       = document.getElementById('messagesShell');
  const convItems   = Array.from(document.querySelectorAll('.conv-item'));
  const convSearch  = document.getElementById('convSearch');
  const convEmpty   = document.getElementById('convEmpty');
  const convCount   = document.getElementById('convCount');
  const convBack    = document.getElementById('convBack');

  const viewAvatar  = document.getElementById('viewAvatar');
  const viewName    = document.getElementById('viewName');
  const viewStatus  = document.getElementById('viewStatus');

  const composer      = document.getElementById('convComposer');
  const composerInput = document.getElementById('composerInput');
  const composerSend  = document.getElementById('composerSend');

  let currentConv = 'homeaccess';

  /* ---------- Switcher de conversation ---------- */
  function openConversation(convId) {
    // Mise à jour de l'item actif
    convItems.forEach(item => {
      item.classList.toggle('active', item.dataset.conv === convId);
    });

    // Récupère les infos de l'item
    const activeItem = document.querySelector(`.conv-item[data-conv="${convId}"]`);
    if (activeItem) {
      // Avatar
      const avatarEl = activeItem.querySelector('.conv-avatar');
      viewAvatar.textContent = avatarEl.textContent.trim();
      viewAvatar.className = 'conv-view-avatar ' + Array.from(avatarEl.classList)
        .filter(c => c.startsWith('ta-')).join(' ');

      // Nom
      viewName.textContent = activeItem.querySelector('.conv-name').textContent.trim();

      // Statut (online / "il y a X")
      const isOnline = avatarEl.classList.contains('online');
      const isTeam   = avatarEl.classList.contains('ta-team');
      const time     = activeItem.querySelector('.conv-time').textContent.trim();
      const name     = viewName.textContent;

      if (isTeam) {
        viewStatus.innerHTML = '<span class="conv-status-dot"></span>Équipe · en ligne';
      } else if (isOnline) {
        viewStatus.innerHTML = '<span class="conv-status-dot"></span>En ligne';
      } else {
        viewStatus.textContent = name === 'Support DevTeam'
          ? 'Support technique'
          : `Vu ${time}`;
      }

      // Retire le badge non lu
      const badge = activeItem.querySelector('.conv-unread');
      if (badge) badge.remove();
    }

    // Affiche le bon panneau de messages
    document.querySelectorAll('[data-conv-messages]').forEach(el => {
      el.style.display = el.dataset.convMessages === convId ? 'flex' : 'none';
    });

    // Scroll vers le bas
    const messagesEl = document.querySelector(`[data-conv-messages="${convId}"]`);
    if (messagesEl) {
      requestAnimationFrame(() => {
        messagesEl.scrollTop = messagesEl.scrollHeight;
      });
    }

    currentConv = convId;

    // Mobile : ouvre le chat
    shell.classList.add('chat-open');
  }

  convItems.forEach(item => {
    item.addEventListener('click', (e) => {
      e.preventDefault();
      openConversation(item.dataset.conv);
    });
  });

  /* ---------- Retour (mobile) ---------- */
  if (convBack) {
    convBack.addEventListener('click', () => {
      shell.classList.remove('chat-open');
    });
  }

  /* ---------- Recherche ---------- */
  if (convSearch) {
    convSearch.addEventListener('input', (e) => {
      const q = e.target.value.trim().toLowerCase();
      let visible = 0;

      convItems.forEach(item => {
        const text = item.textContent.toLowerCase();
        const match = !q || text.includes(q);
        item.classList.toggle('hide', !match);
        if (match) visible++;
      });

      if (convEmpty) convEmpty.classList.toggle('show', visible === 0);
      if (convCount) convCount.textContent = visible;
    });
  }

  /* ---------- Composer ---------- */
  function resizeComposer() {
    composerInput.style.height = 'auto';
    composerInput.style.height = Math.min(composerInput.scrollHeight, 140) + 'px';
  }

  composerInput.addEventListener('input', () => {
    composerSend.disabled = !composerInput.value.trim();
    resizeComposer();
  });

  // Entrée = envoyer, Shift+Entrée = nouvelle ligne
  composerInput.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      composer.requestSubmit();
    }
  });

  composer.addEventListener('submit', (e) => {
    e.preventDefault();
    const text = composerInput.value.trim();
    if (!text) return;

    // Crée un nouveau message (aligné à droite)
    const messagesEl = document.querySelector(`[data-conv-messages="${currentConv}"]`);
    if (!messagesEl) return;

    const now = new Date();
    const time = now.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });

    const msg = document.createElement('div');
    msg.className = 'msg mine';
    msg.innerHTML = `
      <div class="msg-avatar ta-team">JD</div>
      <div class="msg-bubble-wrap">
        <div class="msg-bubble">${escapeHtml(text)}</div>
        <span class="msg-time">${time}</span>
      </div>
    `;
    messagesEl.appendChild(msg);

    // Reset
    composerInput.value = '';
    composerInput.style.height = 'auto';
    composerSend.disabled = true;

    // Scroll vers le bas
    messagesEl.scrollTop = messagesEl.scrollHeight;

    // Met à jour le preview dans la liste
    const item = document.querySelector(`.conv-item[data-conv="${currentConv}"]`);
    if (item) {
      item.querySelector('.conv-preview').textContent = 'Vous : ' + text;
      item.querySelector('.conv-time').textContent = time;
    }

    // TODO : fetch vers Laravel pour envoyer le message
    // fetch('/api/messages', { method: 'POST', ... })
  });

  /* ---------- Utilitaire : échappe le HTML ---------- */
  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML.replace(/\n/g, '<br>');
  }

  /* ---------- Au chargement : scroll initial + mobile responsive ---------- */
  window.addEventListener('load', () => {
    const initial = document.querySelector(`[data-conv-messages="${currentConv}"]`);
    if (initial) initial.scrollTop = initial.scrollHeight;

    // Sur mobile : par défaut on affiche la liste
    if (window.innerWidth <= 900) {
      shell.classList.remove('chat-open');
    }
  });

  // Si on redimensionne vers desktop, on retire chat-open (desktop = 2 colonnes visibles)
  let resizeTimer;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
      if (window.innerWidth > 900) {
        shell.classList.remove('chat-open');
      }
    }, 150);
  });

});
</script>
@endsection