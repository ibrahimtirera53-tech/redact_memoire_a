<template>
  <div class="container py-4">
    <h2 class="mb-4">📚 Gestion des Cours</h2>

    <form @submit.prevent="createCourse" class="mb-4">
      <input v-model="form.title" placeholder="Titre du cours" class="form-control mb-2" required>
      <textarea v-model="form.description" placeholder="Description" class="form-control mb-2"></textarea>

      <select v-model="form.type" class="form-control mb-2">
        <option value="pdf">PDF</option>
        <option value="video">Vidéo</option>
      </select>

      <input type="file" @change="handleFile" class="form-control mb-2">

      <button class="btn btn-primary">Ajouter</button>
    </form>

    <div v-if="courses.length">
      <div v-for="course in courses" :key="course.id" class="card mb-3">
        <div class="card-body">
          <h5>{{ course.title }}</h5>
          <p>{{ course.description }}</p>
          <a v-if="course.file_path" :href="`/storage/${course.file_path}`" target="_blank">Voir le fichier</a>
          <button @click="deleteCourse(course.id)" class="btn btn-sm btn-danger float-end">Supprimer</button>
        </div>
      </div>
    </div>
    <div v-else>Pas de cours encore.</div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      courses: [],
      form: {
        title: '',
        description: '',
        type: 'pdf',
        file: null
      }
    };
  },
  methods: {
    getCourses() {
      axios.get('/api/courses').then(res => {
        this.courses = res.data;
      });
    },
    handleFile(e) {
      this.form.file = e.target.files[0];
    },
    createCourse() {
      const formData = new FormData();
      formData.append('title', this.form.title);
      formData.append('description', this.form.description);
      formData.append('type', this.form.type);
      if (this.form.file) {
        formData.append('file', this.form.file);
      }

      axios.post('/api/courses', formData).then(() => {
        this.getCourses();
        this.form = { title: '', description: '', type: 'pdf', file: null };
      });
    },
    deleteCourse(id) {
      axios.delete(`/api/courses/${id}`).then(() => this.getCourses());
    }
  },
  mounted() {
    this.getCourses();
  }
};
</script>
