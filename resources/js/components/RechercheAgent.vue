<template>
  <div>
    <input v-model="motCle" placeholder="Entrez un mot-clé" />
    <button @click="lancerRecherche">Rechercher</button>

    <div v-if="resultats.length">
      <h3>Résultats :</h3>
      <ul>
        <li v-for="(resultat, index) in resultats" :key="index">
          {{ resultat.titre || resultat.title }} - {{ resultat.annee || resultat.year || '' }}
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'RechercheAgent',
  data() {
    return {
      motCle: '',
      resultats: [],
    };
  },
  methods: {
    async lancerRecherche() {
      try {
        const userToken = localStorage.getItem('token'); // ou récupéré autrement
        const response = await axios.post('/api/agent/recherche', {
          query: this.motCle,
          moteur: 'semantic-scholar'
        }, {
          headers: {
            Authorization: `Bearer ${userToken}`
          }
        });

        this.resultats = response.data.data || response.data || [];
      } catch (error) {
        console.error(error.response?.data || error.message);
      }
    }
  }
};
</script>
