<!-- resources/js/components/MemoireEditor.vue -->
<template>
 <div class="editor-layout">

    <!-- EDITEUR -->
    <div id="editor" class="editor"></div>

    <!-- PANNEAU -->
    <div class="panel">

        <div v-for="rev in revisions"
             :key="rev.id"
             class="suggestion"
             :class="{ active: rev.id === selectedRevisionId }"
             @click="selectRevision(rev)">

            <div v-html="renderDiff(rev.old, rev.new)"></div>

            <div class="actions">
                <button @click.stop="accept(rev.id)">✔</button>
                <button @click.stop="reject(rev.id)">✖</button>
            </div>

        </div>

    </div>

</div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'

// ✅ Récupération du memoireId depuis la page Blade (window.memoireId défini côté Laravel)
const memoireId = window.memoireId || null

// States
const selected = ref(null)     // chapitre sélectionné (id)
const chapters = ref([])       // liste des chapitres [{id, titre}]
const contenu = ref('')        // contenu du chapitre (html)

const revisions = ref([])
const selectedRevisionId = ref(null)
const editor = ref(null) // instance Quill


// ✅ Récupération des chapitres au montage
onMounted(async () => {
  if (!memoireId) {
    alert('Aucun mémoire sélectionné')
    return
  }

  try {
    const res = await axios.get(`/api/memoires/${memoireId}/chapitres`)
    chapters.value = res.data
  } catch (error) {
    console.error("❌ Erreur chargement chapitres :", error)
    alert('Erreur chargement chapitres')
  }


  async function loadRevisions() {
    const res = await axios.get(`/chapitres/${chapitreId}/revisions`)
    revisions.value = res.data
}


    editor.value = new Quill('#editor', {
        theme: 'snow'
    })

    loadRevisions()
})

// ✅ Quand on change de chapitre, charger le contenu
watch(selected, async (id) => {
  if (id) {
    try {
      const res = await axios.get(`/api/chapitres/${id}`)
      contenu.value = res.data.contenu || ''
    } catch (error) {
      console.error("❌ Erreur chargement contenu :", error)
      alert('Erreur chargement contenu')
    }
  } else {
    contenu.value = ''
  }
})

// ✅ Sauvegarde du contenu du chapitre
async function autoSave() {
  if (!selected.value || !memoireId) return

  try {
    await axios.put(`/api/chapitres/${selected.value}`, {
      contenu: contenu.value
    }, {
      headers: { Accept: 'application/json' }
    })

    console.log("✔️ Chapitre sauvegardé avec succès")
  } catch (error) {
    console.error("❌ Erreur lors de la sauvegarde :", error)
  }
}

function highlightInEditor(rev) {
    if (!editor.value) return

    editor.value.setSelection(rev.start, rev.end - rev.start)

    editor.value.formatText(rev.start, rev.end - rev.start, {
        background: '#fef08a'
    })
}

async function accept(id) {
    await axios.post(`/revisions/${id}/accept`)
    await loadRevisions()
}

async function reject(id) {
    await axios.post(`/revisions/${id}/reject`)
    await loadRevisions()
}

function getSelectionRange() {
    const range = editor.value.getSelection()

    if (!range) return null

    return {
        start: range.index,
        end: range.index + range.length
    }
}


async function sendSuggestion(newText) {
    const range = getSelectionRange()

    if (!range) return alert("Sélectionne du texte")

    const oldText = editor.value.getText(range.start, range.end - range.start)

    await axios.post(`/chapitres/${chapitreId}/revisions`, {
        old: oldText,
        new: newText,
        start: range.start,
        end: range.end
    })

    loadRevisions()
}

function selectRevision(rev) {
    selectedRevisionId.value = rev.id
    highlightInEditor(rev)
}
</script>

<style> 
.suggestion {
    padding: 10px;
    border-bottom: 1px solid #eee;
    cursor: pointer;
}

.suggestion.active {
    background: #f3f4f6;
}

.active {
    background: #e5e7eb;
}

.editor-layout {
    display: flex;
    height: 100vh;
}

.editor {
    width: 70%;
}

.panel {
    width: 30%;
    border-left: 1px solid #ddd;
    overflow-y: auto;
}

.suggestion {
    padding: 10px;
    cursor: pointer;
}

.suggestion.active {
    background: #f3f4f6;
}
</style>
