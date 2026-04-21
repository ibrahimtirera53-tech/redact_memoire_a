<template>
  <v-app>
    <v-main class="pa-6 bg-grey-lighten-4">
      <v-container fluid>
        <v-row dense>
          <!-- Éditeur -->
          <v-col cols="12" md="8">
            <Editor />
          </v-col>

          <!-- Gestionnaire de cours -->
          <v-col cols="12" md="4">
            <CourseManager />
          </v-col>

          <!-- Agent IA -->
          <v-col cols="12">
            <AgentIA />
          </v-col>
        </v-row>
      </v-container>
    </v-main>
  </v-app>
</template>

<script setup>
import Editor from './components/Editor.vue'
import CourseManager from './components/CourseManager.vue'
import AgentIA from './components/AgentIA.vue'
</script>

<style scoped>
.v-main {
  background: #f9f9f9;
  min-height: 100vh;
}
</style>
