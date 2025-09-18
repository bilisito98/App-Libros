<template>
  <form @submit.prevent="submitReview" style="display:flex; flex-direction:column; gap:10px; max-width:400px;">
    <label>
      ID del Libro:
      <input type="number" v-model="bookId" required />
    </label>

    <label>
      Calificación (1 a 5):
      <input type="number" v-model="rating" min="1" max="5" required />
    </label>

    <label>
      Comentario:
      <textarea v-model="comment" required></textarea>
    </label>

    <button type="submit" :disabled="loading">
      {{ loading ? "Enviando..." : "Enviar Reseña" }}
    </button>
  </form>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const bookId = ref('')
const rating = ref('')
const comment = ref('')
const loading = ref(false)

const submitReview = async () => {
  loading.value = true
  try {
    const res = await axios.post('http://127.0.0.1:8000/api/reviews', {
      book_id: Number(bookId.value),
      rating: Number(rating.value),
      comment: comment.value
    })
    alert("Reseña creada con ID: " + res.data.id)

    bookId.value = ''
    rating.value = ''
    comment.value = ''
  } catch (err) {
    console.error(err)
    if (err.response?.data?.errors) {
      alert("Errores: " + JSON.stringify(err.response.data.errors))
    } else {
      alert("Error al enviar reseña")
    }
  } finally {
    loading.value = false
  }
}
</script>
