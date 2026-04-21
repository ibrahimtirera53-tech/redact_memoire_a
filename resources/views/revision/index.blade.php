@extends('layouts.app')

@section('content')
<style>
    /* =========================
REVISION PAGE
========================= */

.revision-header{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:25px;

}

.revision-title{

font-weight:700;

font-size:26px;

}

/* carte révision */

.revision-card{

background:white;

border-radius:14px;

padding:20px;

margin-bottom:20px;

box-shadow:0 6px 20px rgba(0,0,0,0.04);

}

/* body */

.revision-body{

font-size:17px;

line-height:1.8;

margin-bottom:15px;

}

/* diff */

.revision-diff span{

padding:2px 4px;

border-radius:4px;

}

/* footer */

.revision-footer{

display:flex;

justify-content:space-between;

align-items:center;

border-top:1px solid #f1f5f9;

padding-top:10px;

}

/* utilisateur */

.revision-user{

display:flex;

align-items:center;

gap:10px;

font-size:14px;

}

/* avatar */

.user-avatar{

width:30px;

height:30px;

border-radius:50%;

background:#2563eb;

color:white;

display:flex;

align-items:center;

justify-content:center;

font-weight:600;

}

/* actions */

.revision-actions{

display:flex;

gap:8px;

}

/* état vide */

.empty-state{

background:#f8fafc;

border-radius:10px;

padding:20px;

text-align:center;

color:#64748b;

}

@media (max-width:768px){

.revision-footer{

flex-direction:column;

align-items:flex-start;

gap:10px;

}

.revision-actions{

width:100%;

}

.revision-actions button{

flex:1;

}

}


</style>

<div id="revision-app"
class="container-fluid py-4"
data-id="{{ $chapitre->id }}"
v-cloak>

<div class="card-rounded p-4">

<div class="revision-header">

<h3 class="revision-title">
Révisions du chapitre
</h3>

<a href="/redaction"
class="btn btn-outline-secondary btn-sm">
← Retour rédaction
</a>

</div>


<!-- Chargement -->

<div v-if="loading" class="text-muted">
Chargement des révisions...
</div>


<!-- Aucune révision -->

<div v-if="!loading && revisions.length==0">

<div class="empty-state">

Aucune modification en attente

</div>

</div>


<!-- Liste révisions -->

<div v-for="rev in revisions"
:key="rev.id"
class="revision-card">

<div class="revision-body">

<div
class="revision-diff"
v-html="generateDiff(chapitreContenu,rev.contenu)">
</div>

</div>


<div class="revision-footer">

<div class="revision-user">

<span class="user-avatar">

@{{ rev.user.name.charAt(0) }}

</span>

<span>

Proposé par
<b>@{{ rev.user.name }}</b>

</span>

</div>

<div class="revision-actions">

<button
class="btn btn-success btn-sm"
@click="accept(rev.id)">

✔ Accepter

</button>

<button
class="btn btn-danger btn-sm"
@click="reject(rev.id)">

✖ Refuser

</button>

</div>

</div>

</div>

</div>

</div>


@endsection

@section('scripts')

<script src="https://unpkg.com/vue@3"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://unpkg.com/diff-match-patch"></script>

<script>

const app = Vue.createApp({

data(){
return{

chapitreId:null,
revisions:[],
chapitreContenu:'',
loading:true

}
},

mounted(){

this.chapitreId =
document.getElementById('revision-app').dataset.id;

this.load();

},

methods:{

load(){

axios.get(`/chapitres/${this.chapitreId}/revisions`)
.then(res=>{

this.revisions=res.data.revisions
this.chapitreContenu=res.data.contenu

})
.catch(err=>{
console.error(err)
})
.finally(()=>{
this.loading=false
})

},

generateDiff(oldText,newText){

const dmp = new diff_match_patch()

const diff = dmp.diff_main(oldText || '', newText || '')

dmp.diff_cleanupSemantic(diff)

let html=''

diff.forEach(part=>{

const type = part[0]
const text = part[1]

if(type===1){

html+=`<span style="background:#dcfce7;color:#166534">${text}</span>`

}

else if(type===-1){

html+=`<span style="background:#fee2e2;color:#991b1b;text-decoration:line-through">${text}</span>`

}

else{

html+=text

}

})

return html

},

accept(id){

axios.post(`/revisions/${id}/accept`)
.then(()=>{
this.load()
})

},

reject(id){

axios.post(`/revisions/${id}/reject`)
.then(()=>{
this.load()
})

}

}

})

app.mount('#revision-app')

</script>

@endsection