<template>
  <v-container class="py-5">
    <v-card class="pa-5">
      <v-card-title>🧠 Module 3 – Structuration du mémoire</v-card-title>

      <v-text-field v-model="newChapter" label="Nouveau chapitre" outlined></v-text-field>
      <v-btn class="mt-2" @click="addChapter" color="primary">Ajouter</v-btn>

      <v-divider class="my-4"></v-divider>

      <v-expansion-panels v-model="activePanel" multiple>
        <v-expansion-panel v-for="(chapter, index) in chapters" :key="index">
          <v-expansion-panel-title>{{ chapter.title }}</v-expansion-panel-title>
          <v-expansion-panel-text>
            <div ref="editorContainer" :id="'editor-' + index" class="quill-editor"></div>
          </v-expansion-panel-text>
        </v-expansion-panel>
      </v-expansion-panels>
    </v-card>
  </v-container>
</template>

<script setup>
import { onMounted, reactive, ref, watch } from 'vue';
import Quill from 'quill';
import 'quill/dist/quill.snow.css';

const newChapter = ref('');
const activePanel = ref([]);
const chapters = reactive([]);

const addChapter = () => {
  if (!newChapter.value) return;
  chapters.push({ title: newChapter.value, content: '' });
  newChapter.value = '';
};

watch(chapters, (newVal) => {
  nextTick(() => {
    newVal.forEach((chapter, index) => {
      if (!chapter.quill) {
        const editor = new Quill(`#editor-${index}`, {
          theme: 'snow',
          placeholder: 'Écris ici...',
        });
        editor.on('text-change', () => {
          chapter.content = editor.root.innerHTML;
        });
        chapter.quill = editor;
      }
    });
  });
});
</script>

<style>
.quill-editor {
  height: 200px;
}
</style>
