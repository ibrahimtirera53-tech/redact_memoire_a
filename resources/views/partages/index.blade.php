@extends('layouts.app')

@section('title', 'Partages reçus')

@section('content')
<div id="inbox-app" class="inbox-wrapper">

    <h2 class="inbox-title">Boîte de réception</h2>

    <div class="inbox-list">

        <div v-for="p in sharedChapitres"
             :key="p.id"
             class="inbox-item">

            <div class="inbox-main">

                <div class="inbox-chapter">
                    @{{ truncateTitle(p.chapitre.titre) }}
                </div>

                <div class="inbox-meta">
                    Envoyé par @{{ p.sender.name }}
                    · @{{ formatRelativeTime(p.created_at) }}
                </div>

                <div class="inbox-permission">
                    Permission : @{{ p.permission }}
                </div>

            </div>

            <div class="inbox-actions">

                <a :href="'/revision/' + p.chapitre.id"
                   class="inbox-link">
                    Réviser
                </a>

                <button @click="openChapitre(p)"
                        class="inbox-link secondary">
                    Ouvrir
                </button>

            </div>

        </div>

        <div v-if="!sharedChapitres.length"
             class="inbox-empty">
            Aucun partage reçu
        </div>

    </div>

</div>
@endsection

@section('scripts')

<script src="https://unpkg.com/vue@3"></script>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
  axios.defaults.withCredentials = true; 
const app = Vue.createApp({
  data() {
    return {
      sharedChapitres: []
    }
  },

  mounted() {
    this.loadShared();
  },

  methods: {

    async loadShared() {
      try {
        const res = await axios.get('/chapitres/partages');
        this.sharedChapitres = res.data;
      } catch (e) {
        console.error(e);
      }
    },

formatRelativeTime(dateString) {

  const now = new Date();
  const date = new Date(dateString);

  const diff = Math.floor((now - date) / 1000);

  if (diff < 60) return "À l’instant";

  const minutes = Math.floor(diff / 60);
  if (minutes < 60)
    return `Il y a ${minutes} minute${minutes > 1 ? 's' : ''}`;

  const hours = Math.floor(minutes / 60);
  if (hours < 24)
    return `Il y a ${hours} heure${hours > 1 ? 's' : ''}`;

  const days = Math.floor(hours / 24);
  if (days === 1) return "Hier";
  if (days < 7) return `Il y a ${days} jours`;

  const weeks = Math.floor(days / 7);
  if (weeks < 4) return `Il y a ${weeks} semaine${weeks > 1 ? 's' : ''}`;

  const months = Math.floor(days / 30);
  if (months < 12) return `Il y a ${months} mois`;

  const years = Math.floor(days / 365);
  return `Il y a ${years} an${years > 1 ? 's' : ''}`;
},
truncateTitle(title) {
  if (!title) return 'Sans titre';
  return title.length > 60 ? title.substring(0, 60) + '…' : title;
},

    openChapitre(p) {
      window.location.href =
        `/redaction/${p.chapitre.memoire_id}?chapitre=${p.chapitre.id}`;
    }

  }
});

app.mount('#inbox-app');
</script>

@endsection

<style>
  .inbox-wrapper {
    max-width: 900px;
    margin: 80px auto;
    font-family: Georgia, serif;
}

.inbox-title {
    font-size: 32px;
    margin-bottom: 50px;
    color: #2f2a26;
}

.inbox-list {
    display: flex;
    flex-direction: column;
}

.inbox-item {
    display: flex;
    justify-content: space-between;
    padding: 28px 0;
    border-bottom: 1px solid #e6e0d8;
}

.inbox-chapter {
    font-size: 18px;
    font-weight: 500;
    color: #2f2a26;

    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 500px;
}

.inbox-meta {
    font-size: 14px;
    color: #9c9287;
    margin-top: 6px;
}

.inbox-permission {
    font-size: 13px;
    color: #7a6c5d;
    margin-top: 4px;
}

.inbox-actions {
    display: flex;
    gap: 20px;
    align-items: center;
}

.inbox-link {
    background: none;
    border: none;
    font-style: italic;
    color: #6f655a;
    cursor: pointer;
    text-decoration: none;
}

.inbox-link:hover {
    opacity: .7;
}

.inbox-link.secondary {
    color: #9c9287;
}

.inbox-empty {
    padding: 40px 0;
    color: #9c9287;
    text-align: center;
}
</style>