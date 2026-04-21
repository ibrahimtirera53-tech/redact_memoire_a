// Import Vue
import { createApp } from 'vue'

// Import Vuetify
import { createVuetify } from 'vuetify'
import * as components from 'vuetify/components'
import * as directives from 'vuetify/directives'
import 'vuetify/styles'

// Icônes Material Design
import '@mdi/font/css/materialdesignicons.css'

// Import Quill Editor
import { QuillEditor } from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css'

// Import Axios
import axios from 'axios'

// Composant racine (Laravel mix / Vite)
import App from './App.vue'


import CollaborateursModal from './components/Collaborateurs.vue';


import { createApp } from 'vue'
import Editor from './components/Editor.vue'

createApp(Editor).mount('#editor-app')


//******************************** */

axios.defaults.withCredentials = true;

axios.get('/sanctum/csrf-cookie');

window.axios = axios

//**************************** */




// ✅ Création de Vuetify
const vuetify = createVuetify({
  components,
  directives,
  icons: {
    defaultSet: 'mdi',
  },
})

// ✅ Configuration Axios
axios.defaults.baseURL = '/api' // tes routes Laravel API
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'

// ✅ Création de l'app Vue
const app = createApp(App)

// ✅ Plugins
app.use(vuetify)
window.axios = axios

// ✅ Composant global (Quill Editor utilisable partout)
app.component('QuillEditor', QuillEditor)

// ✅ Monte l’app dans Laravel
app.mount('#app')



app.component('collaborateurs-modal', CollaborateursModal);

