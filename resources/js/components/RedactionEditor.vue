<template>
    <div class="flex h-full" v-cloak>

        <!-- ------------------- SIDEBAR GAUCHE : LISTE DES CHAPITRES ------------------- -->
        <div class="w-1/4 border-r p-3 sidebar-chap">
            <h3 class="font-semibold mb-2">Chapitres</h3>

            <ul>
                <li v-for="chap in chapitres"
                    :key="chap.id"
                    class="flex justify-between items-center p-2 border rounded mb-2 cursor-pointer hover:bg-gray-100"
                    @click="loadChapitre(chap.id)"
                >
                    {{ chap.titre }}

                    <!-- Bouton partage -->
                    <button
                        @click.stop="openShareModal(chap)"
                        class="text-blue-600 hover:text-blue-800"
                        title="Partager le chapitre"
                    >
                        🔗
                    </button>
                </li>
            </ul>
        </div>

        <!-- ------------------- ZONE CENTRALE : ÉDITEUR ------------------- -->
        <div class="w-2/4 p-4">
            <h2 class="font-bold text-xl mb-3">{{ currentChapitre?.titre }}</h2>

            <div class="editor-shell border rounded p-3">
                <!-- Ici ton éditeur Quill ou autre -->
                <div v-html="currentChapitre?.content"></div>
            </div>
        </div>

        <!-- ------------------- PANEL DROIT : DISCUSSION / COMMENTAIRES ------------------- -->
        <div class="w-1/4 border-l p-3">
            <h3 class="font-semibold mb-3">Collaborateurs</h3>

            <!-- Liste des collaborateurs -->
            <ul>
                <li v-for="user in collaborateurs"
                    :key="user.id"
                    class="p-2 border rounded mb-2 cursor-pointer hover:bg-gray-100"
                    @click="selectDiscussion(user)"
                >
                    {{ user.name }}
                </li>
            </ul>

            <!-- Discussion -->
            <div v-if="selectedUser" class="mt-4 border-t pt-3">
                <h4 class="font-semibold">
                    Discussion avec {{ selectedUser.name }}
                </h4>

                <div class="h-60 overflow-y-auto mt-2 border rounded p-2 bg-gray-50">
                    <div v-for="msg in messages" :key="msg.id" class="mb-2">

                        <div :class="{
                            'text-right': msg.sender_id === authUserId,
                            'text-left': msg.sender_id !== authUserId
                        }">

                            <span class="px-2 py-1 inline-block rounded bg-white shadow">
                                {{ msg.message }}
                            </span>

                        </div>
                    </div>
                </div>

                <!-- Input d’envoi -->
                <div class="mt-3 flex">
                    <input v-model="newMessage"
                           class="border rounded p-2 flex-1"
                           placeholder="Écrire un message…">

                    <button class="ml-2 px-3 py-2 bg-blue-600 text-white rounded"
                            @click="sendMessage">
                        Envoyer
                    </button>
                </div>
            </div>
        </div>

        <!-- ------------------- MODAL PARTAGE ------------------- -->
        <div v-if="showShareModal"
             class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center">

            <div class="bg-white w-96 p-4 rounded shadow-lg">
                <h3 class="font-semibold mb-4">Partager le chapitre</h3>

                <!-- Sélection utilisateur -->
                <label class="block mb-2">Choisir un utilisateur :</label>
                <select v-model="shareForm.receiver_id" class="w-full border p-2 rounded mb-3">
                    <option value="">-- Sélectionner --</option>
                    <option v-for="u in collaborateurs" :key="u.id" :value="u.id">
                        {{ u.name }}
                    </option>
                </select>

                <!-- Permission -->
                <label class="block mb-2">Permission :</label>
                <select v-model="shareForm.permission" class="w-full border p-2 rounded mb-3">
                    <option value="read">Lecture</option>
                    <option value="write">Écriture</option>
                </select>

                <!-- Boutons -->
                <div class="flex justify-end mt-4">
                    <button class="px-3 py-2 mr-2 border rounded" @click="closeShareModal">
                        Annuler
                    </button>

                    <button class="px-3 py-2 bg-blue-600 text-white rounded"
                            @click="sendShare">
                        Partager
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    props: ['authUserId'],

    data() {
        return {
            chapitres: [],
            collaborateurs: [],
            currentChapitre: null,

            selectedUser: null,
            messages: [],
            newMessage: "",

            showShareModal: false,
            shareForm: {
                chapitre_id: null,
                receiver_id: "",
                permission: "read",
            },
        };
    },

    mounted() {
        this.loadChapitres();
        this.loadCollaborateurs();
    },

    methods: {

        // ----------------- CHARGER CHAPITRES -----------------
        loadChapitres() {
            axios.get('/api/chapitres')
                .then(res => this.chapitres = res.data);
        },

        loadChapitre(id) {
            axios.get('/api/chapitres/' + id)
                 .then(res => this.currentChapitre = res.data);
        },

        // ----------------- COLLABORATEURS -----------------
        loadCollaborateurs() {
            axios.get('/api/users')
                .then(res => this.collaborateurs = res.data);
        },

        selectDiscussion(user) {
            this.selectedUser = user;
            this.loadMessages(user.id);
        },

        loadMessages(userId) {
            axios.get('/api/messages/' + userId)
                .then(res => this.messages = res.data);
        },

        sendMessage() {
            if (!this.newMessage.trim()) return;

            axios.post('/api/messages/send', {
                receiver_id: this.selectedUser.id,
                message: this.newMessage,
            }).then(() => {
                this.newMessage = "";
                this.loadMessages(this.selectedUser.id);
            });
        },

        // ----------------- PARTAGE -----------------
        openShareModal(chap) {
            this.shareForm.chapitre_id = chap.id;
            this.showShareModal = true;
        },

        closeShareModal() {
            this.showShareModal = false;
            this.shareForm.receiver_id = "";
            this.shareForm.permission = "read";
        }

        sendShare() {
            axios.post(`/api/chapitres/${this.shareForm.chapitre_id}/share`, {
                receiver_id: this.shareForm.receiver_id,
                permission: this.shareForm.permission
            }).then(res => {
                alert("Chapitre partagé !");
                this.closeShareModal();
            });
        },


        addCollaborator() {
        axios.post('/api/partage-groupes/add', {
            memoire_id: this.memoire_id,
            collaborator_id: this.selectedUserId
        })
        .then(res => {
            console.log(res.data.message);
            this.loadCollaborators(); // recharger la liste
        });
        },

    }
};
</script>
