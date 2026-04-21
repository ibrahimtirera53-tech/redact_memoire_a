<template>
    <div class="overlay">
        <div class="modal">
            <h3>Collaborateurs du chapitre</h3>

            <!-- Bouton fermer -->
            <button class="close-btn" @click="$emit('close')">×</button>

            <!-- Section ajout collaborateur -->
            <div class="add-section">
                <label>Ajouter un utilisateur</label>
                <select v-model="selectedUser" class="form-control">
                    <option value="" disabled>Choisir un utilisateur…</option>
                    <option v-for="u in users" :key="u.id" :value="u.id">
                        {{ u.name }} ({{ u.email }})
                    </option>
                </select>

                <button class="btn btn-primary mt-2" @click="addCollaborateur">
                    Ajouter
                </button>
            </div>

            <hr>

            <!-- Liste des collaborateurs -->
            <h4>Déjà partagés :</h4>
            <ul>
                <li v-for="c in collaborateurs" :key="c.id" class="collab-item">
                    <strong>{{ c.user.name }}</strong> — {{ c.user.email }}
                </li>
            </ul>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    name: "CollaborateursModal",
    props: {
        chapitreId: {
            type: Number,
            required: true
        }
    },

    data() {
        return {
            collaborateurs: [],
            users: [],
            selectedUser: ""
        };
    },

    mounted() {
        this.loadCollaborateurs();
        this.loadUsers();
    },

    methods: {
        // Charger les collaborateurs du chapitre
        loadCollaborateurs() {
            axios.get(`/api/chapitres/${this.chapitreId}/collaborateurs`)
                .then(res => {
                    this.collaborateurs = res.data;
                });
        },

        // Charger tous les utilisateurs pour la liste déroulante
        loadUsers() {
            axios.get("/api/users")
                .then(res => {
                    this.users = res.data;
                });
        },

        // Ajouter un collaborateur
        addCollaborateur() {
            if (!this.selectedUser) return;

            axios.post(`/api/chapitres/${this.chapitreId}/partager`, {
                receiver_id: this.selectedUser
            })
            .then(() => {
                this.selectedUser = "";
                this.loadCollaborateurs();
            });
        }
    }
};
</script>

<style scoped>
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.55);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 3000;
}

.modal {
    background: #fff;
    padding: 22px;
    width: 420px;
    border-radius: 10px;
    position: relative;
    animation: fadeIn .2s ease-in-out;
}

.close-btn {
    position: absolute;
    top: 6px;
    right: 10px;
    font-size: 22px;
    border: none;
    background: none;
    cursor: pointer;
}

.collab-item {
    padding: 6px 0;
}

@keyframes fadeIn {
    from { opacity: 0; transform: scale(.95); }
    to { opacity: 1; transform: scale(1); }
}
</style>
