{{-- resources/views/redaction/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Rédaction du Mémoire')

@section('content')
@php
    $memoire = $memoire ?? (object)['id' => null, 'titre' => 'Mémoire', 'filiere' => null];
@endphp

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>

/* =========================
GLOBAL
========================= */

[v-cloak]{
display:none;
}

body{
background:#f6f8fb;
font-family: "Inter", -apple-system, BlinkMacSystemFont, sans-serif;
color:#1e293b;
}

.container-fluid{
max-width:1700px;
margin:auto;
}

/* =========================
LAYOUT
========================= */

.app-shell{

display:grid;

grid-template-columns:280px 1fr;

gap:25px;

align-items:start;

}

/* =========================
SIDEBAR
========================= */

.sidebar-premium{

position:sticky;
top:0;
width:280px;
height:92vh;

padding:30px 22px;

background:white;

border-radius:16px;

box-shadow:
0 8px 30px rgba(0,0,0,0.04);

display:flex;
flex-direction:column;
}

/* Header */

.sidebar-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:18px;
}

.sidebar-title{
font-size:13px;
letter-spacing:.15em;
text-transform:uppercase;
color:#94a3b8;
}

.sidebar-count{
font-size:12px;
color:#64748b;
}

/* bouton add */

.sidebar-add{

width:28px;
height:28px;

border-radius:50%;

border:none;

background:#2563eb;
color:white;

font-size:18px;

cursor:pointer;
}

/* search */

.sidebar-search input{

width:100%;

border:1px solid #e2e8f0;

border-radius:8px;

padding:8px 12px;

font-size:13px;

margin-bottom:15px;

}

/* items */

.sidebar-item{

display:flex;

align-items:center;

padding:10px 12px;

border-radius:10px;

margin-bottom:6px;

cursor:pointer;

transition:all .2s ease;

}

.sidebar-item:hover{

background:#f1f5f9;

transform:translateX(3px);

}

/* actif */

.sidebar-item.active{

background:white;

border-left:4px solid #2563eb;

box-shadow:0 6px 16px rgba(0,0,0,0.05);

}

.item-title{

font-size:14px;

font-weight:500;

white-space:nowrap;
overflow:hidden;
text-overflow:ellipsis;

}

.item-meta{

font-size:12px;

color:#94a3b8;

}

.fav-star{

font-size:14px;

margin-right:8px;

color:#cbd5e1;

cursor:pointer;

}

.fav-star.active{

color:#f59e0b;

}

.item-status{

width:6px;
height:6px;

background:#22c55e;

border-radius:50%;

margin-left:auto;

}

/* divider */

.sidebar-divider{

height:1px;

background:#e2e8f0;

margin:20px 0;

}

/* =========================
EDITOR
========================= */

.editor-wrapper{

background:white;

border-radius:18px;

padding:45px;

min-height:85vh;

box-shadow:
0 10px 30px rgba(0,0,0,0.05);

}

/* title */

.editor-title{

border:none;

font-size:32px;

font-weight:700;

outline:none;

width:100%;

margin-bottom:20px;

}

.editor-title::placeholder{

color:#cbd5e1;

}

/* quill */

#quill-editor{

font-size:18px;

line-height:1.9;

font-family:Georgia, serif;

}

/* quill toolbar */

.ql-toolbar{

border:none !important;

border-bottom:1px solid #eee !important;

}

.ql-container{

border:none !important;

}

/* =========================
BUTTONS
========================= */

.btn{

border-radius:10px;

font-size:14px;

font-weight:500;

}

.btn-success{

background:#16a34a;

border:none;

}

.btn-success:hover{

background:#15803d;

}

.btn-outline-secondary{

border-color:#e2e8f0;

}

/* =========================
AUTOSAVE
========================= */

.autosave{

font-size:13px;

color:#64748b;

}

/* =========================
FLOATING PANEL
========================= */

.panel-overlay{

position:fixed;
top:0;
left:0;
right:0;
bottom:0;

background:rgba(0,0,0,0.3);

z-index:999;

}

.floating-panel{

position:fixed;

top:0;

right:-400px;

width:380px;
max-width:100%;

height:100vh;

background:white;

box-shadow:-10px 0 40px rgba(0,0,0,0.1);

padding:25px;

transition:right .3s ease;

z-index:1000;

}

.floating-panel.active{

right:0;

}

/* =========================
COLLAB
========================= */

.modern-input,
.modern-select{

width:100%;

border:1px solid #e2e8f0;

border-radius:8px;

padding:8px;

margin-bottom:8px;

font-size:14px;

}

.btn-modern-primary{

width:100%;

background:#2563eb;

border:none;

color:white;

padding:10px;

border-radius:8px;

}

.btn-modern-share{

width:100%;

background:#16a34a;

border:none;

color:white;

padding:10px;

border-radius:8px;

margin-top:10px;

}

.collab-item{

display:flex;

justify-content:space-between;

padding:8px 0;

border-bottom:1px solid #f1f5f9;

}

.badge-modern{

font-size:11px;

background:#f1f5f9;

padding:3px 6px;

border-radius:6px;

}

.empty-state{

font-size:13px;

color:#94a3b8;

}

/* scrollbar */

::-webkit-scrollbar{
width:6px;
}

::-webkit-scrollbar-thumb{
background:#e2e8f0;
border-radius:10px;
}


.panel-header{

display:flex;
justify-content:space-between;
align-items:center;

margin-bottom:20px;

}

.panel-section{

font-size:12px;

text-transform:uppercase;

letter-spacing:.08em;

color:#94a3b8;

margin:15px 0;

}

.collab-add{

margin-bottom:20px;

}

.collab-list{

margin-top:10px;

}

.collab-item{

display:flex;

align-items:center;

gap:10px;

padding:10px;

border-radius:10px;

transition:all .2s;

}

.collab-item:hover{

background:#f8fafc;

}

/* avatar */

.collab-avatar{

width:32px;
height:32px;

background:#2563eb;

color:white;

border-radius:50%;

display:flex;
align-items:center;
justify-content:center;

font-size:14px;
font-weight:600;

}

/* info */

.collab-info{

flex:1;

}

.collab-name{

font-weight:600;

font-size:14px;

}

.collab-email{

font-size:12px;

color:#94a3b8;

}

/* badges */

.badge-modern{

font-size:11px;

padding:4px 7px;

border-radius:6px;

background:#f1f5f9;

}

.badge-success{

background:#dcfce7;
color:#166534;

}

.badge-warning{

background:#fef3c7;
color:#92400e;

}

/* footer */

.panel-footer{

margin-top:20px;

}

.btn-modern-share{

width:100%;

background:#16a34a;

border:none;

color:white;

padding:10px;

border-radius:8px;

font-weight:500;

}

.btn-modern-primary{

width:100%;

background:#2563eb;

color:white;

border:none;

padding:8px;

border-radius:8px;

margin-top:5px;

}

/* =============================
TABLETTE
============================= */

@media (max-width:1024px){

.app-shell{

grid-template-columns:220px 1fr;

}

.editor-wrapper{

padding:30px;

}

}

/* =============================
PETITS ORDINATEURS
============================= */

@media (max-width:900px){

.app-shell{

grid-template-columns:1fr;

}

.sidebar-premium{

position:relative;

width:100%;

height:auto;

margin-bottom:20px;

}

}

/* =============================
MOBILE
============================= */

@media (max-width:600px){

.editor-wrapper{

padding:20px;

}

.editor-title{

font-size:26px;

}

#quill-editor{

font-size:16px;

}

}

.editor-actions{

display:flex;

flex-wrap:wrap;

gap:10px;

}

.sidebar-list{

max-height:70vh;

overflow-y:auto;

}

@media (max-width:600px){

.floating-panel{

width:100%;

}

}

#quill-editor{

max-width:850px;

margin:auto;

}

@media (max-width:600px){

.container-fluid{

padding:10px;

}

}

/* ================= GOOGLE DOCS MODE ================= */

.suggestion-inline{
    background: #e0f2fe;
    border-bottom: 2px solid #38bdf8;
    cursor: pointer;
}

.suggestion-inline.delete{
    background: #fee2e2;
    text-decoration: line-through;
}

.suggestion-inline.active{
    outline:2px solid #2563eb;
}

/* commentaire bulle */

.comment-bubble{
    position:absolute;
    right:-320px;
    width:280px;
    background:white;
    border-radius:10px;
    box-shadow:0 10px 30px rgba(0,0,0,0.1);
    padding:10px;
}

.editor-layout {
    display: flex;
    height: 100vh;
}

.editor {
    width: 70%;
    padding: 20px;
}

#suggestion-panel {
    width: 30%;
    border-left: 1px solid #ddd;
    overflow-y: auto;
}

.diff-added {
    background-color: #d4f8d4;
    color: green;
}

.diff-removed {
    background-color: #ffd6d6;
    color: red;
    text-decoration: line-through;
}

</style>


<div id="redaction-app"
class="container-fluid py-4"
v-cloak
data-memoire-id="{{ $memoire->id }}">

<div class="app-shell">

<!-- SIDEBAR -->

<div class="sidebar-premium">

<div class="sidebar-header">

<div>

<h6 class="sidebar-title">Chapitres</h6>

<div class="sidebar-count">
@{{ chapitres.length }} chapitres
</div>

</div>

<button
class="sidebar-add"
@click="promptNewChapter">

+

</button>

</div>

<div class="sidebar-search">

<input
type="text"
v-model="searchQuery"
placeholder="Rechercher...">

</div>

<div>

<div
v-for="c in chapitres"
:key="c.id"
class="sidebar-item"
:class="{active: current && current.id === c.id}"
@click="selectChapitre(c)">

<span
class="fav-star"
:class="{active: c.favorite}"
@click.stop="toggleFavorite(c)">
★
</span>

<div>

<div class="item-title">
@{{ c.titre || 'Sans titre' }}
</div>

<div class="item-meta">
@{{ formatRelativeTime(c.updated_at) }}
</div>

    <span v-if="c.hasNewRevision" class="badge bg-danger">
        🔴
    </span>

</div>

<div
v-if="c.isDirty"
class="item-status"></div>

</div>

</div>

<div class="sidebar-divider"></div>

<a href="/partages">📥 Partages reçus</a>

</div>

<!-- EDITOR -->

<div class="editor-wrapper">

<input
v-model="currentTitre"
placeholder="Titre du chapitre..."
class="editor-title"
@keyup.enter="saveCurrent(false)">

<div class="d-flex align-items-center gap-2">

<button class="btn btn-success"
@click="saveCurrent(false)"
:disabled="saving">

<span v-if="isAuteur">💾 Enregistrer</span>
<span v-else>📤 Envoyer la modification</span>

</button>

<!-- CORRECTEUR -->
<button v-else
        class="btn btn-warning"
        @click="proposerSuggestion">
    💡 Proposer une correction
</button>

<button class="btn btn-outline-secondary"
@click="forceAutosave">

⤴ Forcer

</button>

<button class="btn btn-dark"
@click="showPanel = true">

👥 Collaboration

</button>

<a
:href="`/export/memoire/${memoireId}/word`"
class="btn btn-primary">

📄 Word

</a>

<a
:href="`/export/memoire/${memoireId}/pdf`"
class="btn btn-danger">

📑 PDF

</a>

</div>

<div v-if="!isAuteur" class="alert alert-warning">
📝 Vous êtes en mode <b>proposition</b>.  
Vos modifications seront envoyées pour validation.
</div>

<div v-if="isAuteur" class="alert alert-success">
✍️ Vous modifiez directement ce chapitre.
</div>

<div id="quill-editor"></div>

<div class="autosave mt-2">
@{{ autosaveStatus }}
</div>

<button @click="saveDraft" class="btn btn-secondary">
💾 Brouillon
</button>

<button @click="sendToAuthor" class="btn btn-warning">
📤 Envoyer
</button>



</div>



<div v-if="selectedRevision">

    <h6>Proposition</h6>

    <div v-html="diffHtml"></div>

    <button @click="acceptRevision(selectedRevision.id)">
        ✔ Accepter
    </button>

    <button @click="rejectRevision(selectedRevision.id)">
        ✖ Refuser
    </button>

</div>


            
<!-- OVERLAY -->
<div v-if="showPanel"
     class="panel-overlay"
     @click="closePanel">
</div>

<!-- PANEL -->
<div class="floating-panel"
     :class="{ active: showPanel }">

<!-- HEADER -->

<div class="panel-header">

<div>
<h5>Collaboration</h5>
<small class="text-muted">Inviter des personnes à collaborer</small>
</div>

<button class="icon-btn-close"
@click="closePanel">
✕
</button>

</div>

<!-- ADD COLLAB -->

<div class="collab-add">

<input
type="email"
v-model="selectedUser"
class="modern-input"
placeholder="Email du collaborateur">

<select
v-model="permission"
class="modern-select">

<option value="read"> Lecture</option>
<option value="comment"> Commentaire</option>
<option value="edit"> Modification</option>

</select>

<button
class="btn-modern-primary"
@click="ajouterCollaborateur">

Ajouter collaborateur

</button>

</div>

<!-- LISTE COLLABORATEURS -->

<div class="collab-list">

<h6 class="panel-section">Collaborateurs</h6>

<div v-if="collaborateurs.length">

<div
v-for="c in collaborateurs"
:key="c.id"
class="collab-item">

<!-- avatar -->

<div class="collab-avatar">

@{{ c.receiver.name.charAt(0) }}

</div>

<!-- info -->

<div class="collab-info">

<div class="collab-name">
@{{ c.receiver.name }}
</div>

<div class="collab-email">
@{{ c.receiver.email }}
</div>

</div>

<!-- permission -->

<div class="collab-permission">

<span class="badge-modern">
@{{ c.permission }}
</span>

<span
class="badge-modern"
:class="c.status === 'accepted'
? 'badge-success'
: 'badge-warning'">

@{{ c.status }}

</span>

</div>

<!-- delete -->

<button
class="icon-btn"
@click="supprimerCollaborateur(c.id)">

✖

</button>

</div>

</div>

<div v-else class="empty-state">

Aucun collaborateur

</div>

</div>

<!-- SHARE -->

<div class="panel-footer">

<button
class="btn-modern-share"
:disabled="!collaborateurs.length"
@click="partagerChapitre">

📤 Partager ce chapitre

</button>

</div>
</div>


<div v-if="revisions.length > 0" class="diff-toolbar">

    <button @click="prevRevision"
            :disabled="currentRevisionIndex === 0">
        ⬅
    </button>

    <span>
        @{{ currentRevisionIndex + 1 }} / @{{ revisions.length }}
    </span>

    <button @click="nextRevision"
            :disabled="currentRevisionIndex === revisions.length - 1">
        ➡
    </button>

    <div v-if="selectedRevision">
    <small>
        Proposition de : @{{ selectedRevision.user.name }}
    </small>
</div>

</div>

</div>
</div>
@endsection

@section('scripts')
<!-- Vue 3, Axios, Quill, SweetAlert2 -->
<script src="https://unpkg.com/vue@3"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('redaction-app');
  const memoireId = Number(el.dataset.memoireId) || null;
  const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  // Axios & Sanctum setup : appeler /sanctum/csrf-cookie pour sécuriser les requêtes
  axios.defaults.withCredentials = true;
  axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
  axios.defaults.headers.common['X-CSRF-TOKEN'] = CSRF;
  axios.get('/sanctum/csrf-cookie');
  // If you use SPA login flow: ensure /sanctum/csrf-cookie has been fetched before auth requests.
  // axios.get('/sanctum/csrf-cookie');

  const app = Vue.createApp({
    data() {
      return {
        memoireId,
        chapitres: [],
        current: null,
        currentTitre: '',
        quill: null,
        saving: false,
        autosaveTimer: null,
        autosaveStatus: 'En attente',
        message: '',
        collaborateurs: [],
        versions: [],
        users: [],        // users list contains {id, name, email}
        selectedUser: '',
        permission: 'read',
        loadingChapitres: false,
        currentPermission: null,
        //selectedEmail: '',
        sharedChapitres: [],
        isAuteur: false,
        pinnedId: null,
        showPanel: false,
        searchQuery: '',
      currentChapitre: null,
        mesChapitres: [],
        partages: [],


        range: null,
        commentaires: {},
        newComment: '',
        selectedRevision: null,
        diffHtml: '',
        revisions: [],
        currentRevisionIndex: 0,
        isDiffMode: false
      };
    },
    mounted() {
      this.initQuill();
      this.initData();
      this.loadCollaborateurs();
      // refresh collaborators periodically (optional)
      this._collabInterval = setInterval(this.refreshCollaborateurs, 7000);
      this.loadSharedChapitres();     

 
    this.pinnedId = localStorage.getItem('pinnedChapitre');

    setInterval(() => {
    if(this.current){
        this.loadSuggestions(this.current.id);
    }
    }, 3000);

    },
    beforeUnmount() {
      if (this._collabInterval) clearInterval(this._collabInterval);
    },


    computed: {
    sortedChapitres() {
        if (!this.pinnedId) return this.chapitres;

        return [
            ...this.chapitres.filter(c => c.id == this.pinnedId),
            ...this.chapitres.filter(c => c.id != this.pinnedId)
        ];
    },

    filteredChapitres() {
    if (!this.searchQuery) return this.chapitres;

    const q = this.searchQuery.toLowerCase();

    return this.chapitres.filter(c =>
        (c.titre || '').toLowerCase().includes(q)
    );
},


filteredFavoris() {
    return this.filteredChapitres.filter(c => c.isFavorite);
},

filteredOthers() {
    return this.filteredChapitres.filter(c => !c.isFavorite);
},

    recentChapitres() {
        return [...this.chapitres]
            .sort((a, b) => new Date(b.updated_at) - new Date(a.updated_at))
            .slice(0, 5); // ← nombre visible
    }
},
    methods: {
      initData() {
        if (!this.memoireId) return console.warn('memoireId manquant');
        this.loadUsers();
        this.loadChapitres();
        // load collaborators for current chapitre when selected
      },
    

      initQuill() {
        this.quill = new Quill('#quill-editor', {
          theme: 'snow',
          placeholder: 'Rédigez le contenu du chapitre...',
          modules: {
            toolbar: [
              ['bold','italic','underline','strike'],
              [{ 'header': [1,2,3,false] }],
              [{ 'list': 'ordered'}, { 'list': 'bullet'}],
              ['link','image','blockquote','code-block'],
              [{ 'align': [] }], ['clean']
            ]
          }
        });

      this.quill.on('text-change', () => {

          if (!this.isAuteur) return; // 🔥 IMPORTANT

          this.autosaveStatus = 'Modifié';

          clearTimeout(this.autosaveTimer);

          this.autosaveTimer = setTimeout(() => {
              this.autosaveStatus = 'Sauvegarde automatique...';
              this.saveCurrent(true);
          }, 2000);
      });

      this.quill.on('selection-change', (range) => {
    this.range = range;
});

this.quill.root.addEventListener('click', (e) => {

const index = this.quill.getSelection()?.index;

if (index === null) return;

const suggestion = this.suggestions.find(s =>
    index >= s.start && index <= s.end
);

if (suggestion) {
    this.selectedSuggestion = suggestion;
    this.showPanel = true;
}

});


},

    formatRelativeTime(dateString) {

        const now = new Date();
        const date = new Date(dateString);

        const diff = Math.floor((now - date) / 1000); // en secondes

        if (diff < 60) return "À l’instant";

        const minutes = Math.floor(diff / 60);
        if (minutes < 60)
            return `Il y a ${minutes} minute${minutes > 1 ? 's' : ''}`;

        const hours = Math.floor(minutes / 60);
        if (hours < 24)
            return `Il y a ${hours} heure${hours > 1 ? 's' : ''}`;

        const days = Math.floor(hours / 24);

        if (days === 1) return "Hier";
        if (days < 7)
            return `Il y a ${days} jours`;

        const weeks = Math.floor(days / 7);
        if (weeks < 4)
            return `Il y a ${weeks} semaine${weeks > 1 ? 's' : ''}`;

        const months = Math.floor(days / 30);
        if (months < 12)
            return `Il y a ${months} mois`;

        const years = Math.floor(days / 365);
        return `Il y a ${years} an${years > 1 ? 's' : ''}`;
    },

  async loadChapitres() {
      try {
          const res = await axios.get(`/api/memoires/${this.memoireId}/chapitres`);

          this.mesChapitres = res.data.mesChapitres;
          this.partages = res.data.partages;

          // optionnel : fusion si tu veux garder logique actuelle
          this.chapitres = [
              ...this.mesChapitres,
              ...this.partages
          ];

              this.chapitres = res.data.map(chapitre => {
            chapitre.hasNewRevision = chapitre.revisions?.some(
                r => r.status === 'submitted'
            )

            return chapitre
            })

      } catch (e) {
          console.error(e);
      }
  },
  async loadRevisions(chapitreId) {

    const res = await axios.get(`/chapitres/${chapitreId}/revisions`)

    // 🔥 garder seulement celles à traiter
    this.revisions = res.data.filter(r => r.status === 'submitted')

    if (this.revisions.length > 0) {
        this.currentRevisionIndex = 0
        this.selectRevisionByIndex(0)
    }
},
selectRevisionByIndex(index) {

    if (index < 0 || index >= this.revisions.length) return

    this.currentRevisionIndex = index

    const rev = this.revisions[index]

    this.selectedRevision = rev

    const diffHtml = buildDiffHtml(
        rev.chapitre.contenu,
        rev.contenu
    )

    this.showDiffInEditor(diffHtml)

    this.quill.enable(false)

    this.isDiffMode = true
},

        async selectChapitre(chap) {
        this.current = chap;
        this.currentTitre = chap.titre || '';
        this.quill.root.innerHTML = chap.contenu || '';

        await this.loadPermission(chap.id);
        this.applyPermission();

        this.loadVersions(chap.id);
        this.loadCollaborateurs(chap.id);


    console.log("Chapitre :", chap);
    console.log("user_id du chapitre :", chap.user_id);
    console.log("auth id :", @json(auth()->id()));

    this.current = chap;
    this.isAuteur = chap.user_id === @json(auth()->id());

    console.log("isAuteur =", this.isAuteur);

        },


      async promptNewChapter() {
        const { value: titre } = await Swal.fire({
          title: 'Nouveau chapitre',
          input: 'text',
          inputLabel: 'Titre du chapitre',
          inputPlaceholder: 'Ex: Méthodologie',
          showCancelButton: true
        });
        if (titre) this.createChapitre(titre.trim());
      },

      async createChapitre(titre) {
        try {
          const payload = { memoire_id: this.memoireId, titre, contenu: '' };
          const res = await axios.post(`/api/memoires/${this.memoireId}/chapitres`, payload);
          const created = res.data.chapitre ?? res.data;
          this.chapitres.push(created);
          this.selectChapitre(created);
          Swal.fire('✅', 'Chapitre créé', 'success');
        } catch (e) {
          console.error('createChapitre', e);
          Swal.fire('Erreur', 'Impossible de créer le chapitre', 'error');
        }
      },

      async deleteChapitre(chapitre) {
        const ok = await Swal.fire({
          title: 'Supprimer ce chapitre ?',
          text: chapitre.titre || '',
          icon: 'warning',
          showCancelButton: true
        });
        if (!ok.isConfirmed) return;

        try {
          await axios.delete(`/api/chapitres/${chapitre.id}`);
          this.chapitres = this.chapitres.filter(c => c.id !== chapitre.id);
          if (this.current && this.current.id === chapitre.id) {
            this.current = null;
            this.quill.root.innerHTML = '';
            this.versions = [];
            this.collaborateurs = [];
          }
          Swal.fire('Supprimé', '', 'success');
        } catch (e) {
          console.error('deleteChapitre', e);
          Swal.fire('Erreur', 'Impossible de supprimer', 'error');
        }
      },

      //---------------------

async saveCurrent(isAuto = false) {

    if (!this.current) return;

    const contenu = this.quill.root.innerHTML;

    this.saving = true;

    try {

        const res = await axios.put(`/api/chapitres/${this.current.id}`, {
            titre: this.currentTitre,
            contenu: contenu,
            type: "add"
        });

        if (!isAuto) {
            this.message = "Chapitre enregistré";
            setTimeout(() => this.message = '', 2000);
        }

        this.autosaveStatus = "Sauvegardé";
        this.current.isDirty = false;

    } catch (err) {

        console.error(err);
        this.autosaveStatus = "Erreur de sauvegarde";

    } finally {

        this.saving = false;

    }

},

      forceAutosave() {
        clearTimeout(this.autosaveTimer);
        this.autosaveStatus = 'Forçage sauvegarde...';
        this.saveCurrent(true);
      },

      /* Versions */
      async loadVersions(chapitreId) {
        try {
          const res = await axios.get(`/api/chapitres/${chapitreId}/versions`);
          this.versions = Array.isArray(res.data) ? res.data : (res.data.versions ?? []);
        } catch (e) {
          console.warn('loadVersions', e);
          this.versions = [];
        }
      },


            previewVersion(v) {
                // ouvre une nouvelle fenêtre
                const win = window.open('', '_blank', 'width=900,height=700,scrollbars=yes');

                // protége le titre et la date (texte simple)
                const safeTitre = this.escapeHtml(v.titre || 'Sans titre');
                const safeDate = this.escapeHtml(this.formatDatetime(v.created_at) || '');

                // on écrit une coquille HTML (sans injecter le contenu riche directement)
                const html = `
                <html><body><div id="content"></div></body></html>
                `;
                win.document.write(html);
                win.document.close();
                win.document.getElementById('content').innerHTML = v.contenu || '';


                // écrire la coquille
                win.document.open();
                win.document.write(shell);
                win.document.close();

                // maintenant injecter le HTML riche **via innerHTML** (évite rupture du template literal)
                // ATTENTION : on suppose ici que v.contenu est du HTML sûr provenant de ton éditeur.
                // Si tu veux filtrer/assainir (recommandé), passe par une fonction de sanitation côté serveur ou une librairie.
                try {
                    const container = win.document.getElementById('preview-content');
                    if (container) {
                        container.innerHTML = v.contenu || '';
                    }
                } catch (err) {
                    // fallback : si injection échoue, on montre le HTML encodé en texte
                    const container = win.document.getElementById('preview-content');
                    if (container) container.textContent = v.contenu || '';
                    console.warn('Impossible d’injecter le HTML riche dans la fenêtre d’aperçu :', err);
                }
            },


      async restoreVersion(v) {
        const ok = await Swal.fire({
          title: 'Restaurer cette version ?',
          text: 'Le contenu actuel sera remplacé et sauvegardé.',
          icon: 'warning',
          showCancelButton: true
        });
        if (!ok.isConfirmed) return;
        if (this.quill) this.quill.root.innerHTML = v.contenu || '';
        this.currentTitre = v.titre || this.currentTitre;
        await this.saveCurrent(false);
        Swal.fire({ icon: 'success', title: 'Version restaurée', timer: 1500, showConfirmButton: false });
      },

      escapeHtml(str) {
        if (!str) return '';
        return String(str)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#039;');
      },

      /* Collaborateurs */
      async loadCollaborateurs(chapitreId) {
    if (!chapitreId) return;

    axios.get('/sanctum/csrf-cookie')
        .then(() =>
            axios.get(`/chapitres/${chapitreId}/collaborateurs`)

        )
        .then(res => {
            this.collaborateurs = res.data;
        })
        .catch(err => {
            console.error("loadCollaborateurs", err);
        });
        },


      refreshCollaborateurs() {
        if (this.current && this.current.id) this.loadCollaborateurs(this.current.id);
      },

      async loadUsers() {
        try {
          const res = await axios.get('/users');
          this.users = Array.isArray(res.data) ? res.data : res.data.users ?? [];
        } catch (e) {
          console.error('loadUsers', e);
        }
      },

      async ajouterCollaborateur() {
        if (!this.selectedUser) return Swal.fire('Sélectionnez un utilisateur (email).');
        if (!this.current || !this.current.id) return Swal.fire('Sélectionnez un chapitre.');

        try {
        await axios.post(`/chapitres/${this.current.id}/collaborateurs`, {
        email: this.selectedUser,
        permission: this.permission
        });

        this.selectedUser = '';
        this.loadCollaborateurs(this.current.id);
          Swal.fire('✅', 'Collaborateur ajouté', 'success');
        }
        catch (e) {
        console.log('STATUS:', e.response.status);
        console.log('DATA:', e.response.data);
        Swal.fire('Erreur', JSON.stringify(e.response.data), 'error');
        }

      },

      async supprimerCollaborateur(id) {
        try {
          await axios.delete(`/api/collaborateurs/${id}`);
          this.loadCollaborateurs(this.current.id);
        } catch (e) {
          console.error('supprimerCollaborateur', e);
          Swal.fire('Erreur', 'Impossible de supprimer', 'error');
        }
      },


      async loadPermission(chapitreId) {
        try {
            const res = await axios.get(`/chapitres/${chapitreId}/permission`);
            this.currentPermission = res.data.permission;
        } catch (e) {
            console.error('loadPermission', e);
            this.currentPermission = 'read';
        }
        },

        applyPermission() {
        if (!this.quill) return;

        if (this.currentPermission === 'edit') {
            this.quill.enable(true);
        }

        if (this.currentPermission === 'read') {
            this.quill.enable(false);
        }

        if (this.currentPermission === 'comment') {
            this.quill.enable(false);
            // Préparation pour étape 4 (commentaires)
        }
        },



    partagerChapitre() {
        const ids = this.collaborateurs.map(c => c.receiver.id);

        axios.post(`chapitres/${this.current.id}/partager`, {
            collaborateurs: ids
        })
        .then(() => {
            Swal.fire('✅ Partagé', 'Chapitre partagé avec succès', 'success');
        })
        .catch(err => {
            console.error(err.response.data);
            Swal.fire('Erreur', 'Validation échouée', 'error');
        });
        },

async loadSharedChapitres() {
    try {
        const res = await axios.get('/chapitres/partages');
        this.sharedChapitres = res.data;
    } catch (e) {
        console.error('loadSharedChapitres', e);
    }
},


togglePin(chapitre) {
    if (this.pinnedId === chapitre.id) {
        this.pinnedId = null;
        localStorage.removeItem('pinnedChapitre');
    } else {
        this.pinnedId = chapitre.id;
        localStorage.setItem('pinnedChapitre', chapitre.id);
    }
},
toggleFavorite(chapitre) {
    chapitre.isFavorite = !chapitre.isFavorite;

    // Optionnel : persistance backend
    axios.post(`/chapitres/${chapitre.id}/favorite`, {
        isFavorite: chapitre.isFavorite
    });
}, 

closePanel() {
    this.showPanel = false
},

async proposerSuggestion(type = 'add') {

if (!this.range || this.range.length === 0) {
    alert("Sélectionne du texte");
    return;
}

const text = this.quill.getText(this.range.index, this.range.length);

await axios.post(`/chapitres/${chapitreId}/revisions`, {
    old: oldText,
    new: newText,
    start: range.start,
    end: range.end
})

this.loadSuggestions(this.current.id);

},

renderSuggestions() {

let delta = this.quill.getContents();

this.suggestions.forEach(s => {

if (s.status !== 'pending') return;

this.quill.formatText(
    s.start,
    s.end - s.start,
    {
        background: s.type === 'add' ? '#dbeafe' : '#fee2e2'
    }
);

});

},


async loadCommentaires(id){
const res = await axios.get(`/revisions/${id}/commentaires`);
this.commentaires[id] = res.data;
},

async addComment(){

const id = this.selectedSuggestion.id;

const res = await axios.post(`/revisions/${id}/commentaires`, {
contenu: this.newComment
});

this.commentaires[id].push(res.data);
this.newComment = '';

},

async saveDraft() {
    const contenu = this.quill.root.innerHTML;

    const res = await axios.post(
        `/chapitres/${this.current.id}/draft`,
        { contenu }
    );

    this.currentRevision = res.data;
}, 

async sendToAuthor() {
    if (!this.currentRevision) return;

    await axios.post(
        `/revisions/${this.currentRevision.id}/submit`
    );

    alert("Envoyé à l’auteur");
},

async acceptRevision(id) {
    await axios.post(`/revisions/${id}/accept`);
    this.loadChapitre();
},

async rejectRevision(id) {
    await axios.post(`/revisions/${id}/reject`);
},

selectRevision(rev) {

    this.selectedRevision = rev

    this.diffHtml = buildDiff(
        rev.chapitre.contenu, // ancien
        rev.contenu           // nouveau
    )
},
selectRevision(rev) {
    this.selectedRevision = rev

    const diffHtml = buildDiffHtml(
        rev.chapitre.contenu,
        rev.contenu
    )

    this.showDiffInEditor(diffHtml)

    this.quill.enable(false) // 🔥 important
},

showDiffInEditor(html) {

    // ⚠️ remplace le contenu de l'éditeur
    this.quill.setContents([])

    this.quill.clipboard.dangerouslyPasteHTML(html)
},

resetEditor() {
    this.showDiffInEditor(this.current.contenu)

    this.quill.enable(true)
},
nextRevision() {
    this.selectRevisionByIndex(this.currentRevisionIndex + 1)
},
prevRevision() {
    this.selectRevisionByIndex(this.currentRevisionIndex - 1)
},
async acceptCurrent() {

    const rev = this.selectedRevision

    await axios.post(`/revisions/${rev.id}/accept`)

    this.afterAction()
},
async rejectCurrent() {

    const rev = this.selectedRevision

    await axios.post(`/revisions/${rev.id}/reject`)

    this.afterAction()
},
afterAction() {

    // supprimer la révision actuelle
    this.revisions.splice(this.currentRevisionIndex, 1)

    if (this.revisions.length === 0) {
        this.exitDiffMode()
        return
    }

    // ajuster index
    if (this.currentRevisionIndex >= this.revisions.length) {
        this.currentRevisionIndex = this.revisions.length - 1
    }

    this.selectRevisionByIndex(this.currentRevisionIndex)
},

exitDiffMode() {

    this.selectedRevision = null
    this.isDiffMode = false

    this.quill.enable(true)

    this.quill.setContents([])
    this.quill.clipboard.dangerouslyPasteHTML(
        this.current.contenu
    )
},




    }

  });

  app.mount('#redaction-app');
});

function buildDiffHtml(oldText, newText) {

    const diff = diffWords(oldText, newText)

    return diff.map(part => {

        if (part.added) {
            return `<span style="background:#d4f8d4; color:green;">
                        ${part.value}
                    </span>`
        }

        if (part.removed) {
            return `<span style="background:#ffd6d6; color:red; text-decoration:line-through;">
                        ${part.value}
                    </span>`
        }

        return part.value

    }).join('')
    
}

</script>
@endsection
