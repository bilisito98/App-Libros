<template>
  <div>
    <button @click="fetchBooks" :disabled="loading" style="margin-bottom:10px;">
      {{ loading ? "Cargando..." : "Refrescar Libros" }}
    </button>

    <ul v-if="books.length">
      <li v-for="b in books" :key="b.title" style="margin-bottom: 8px;">
        <strong>{{ b.title }}</strong> — {{ b.author }} ({{ b.publishedYear }})
        <br />
        ⭐ Promedio:
        <span v-if="b.average_rating !== null">{{ b.average_rating }}</span>
        <span v-else>Sin reseñas</span>
      </li>
    </ul>

    <p v-else>No hay libros disponibles.</p>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const books = ref([])
const loading = ref(false)

const fetchBooks = async () => {
  loading.value = true
  try {
    const res = await axios.get('http://127.0.0.1:8000/api/books')
    books.value = res.data
  } catch (err) {
    console.error(err)
    alert('Error al cargar libros')
  } finally {loading.value = false}
}

onMounted(fetchBooks)
</script>
