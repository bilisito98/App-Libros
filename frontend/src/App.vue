<template>
  <div class="container">
    <header>
      <h1>TideLit - Libros 📚</h1>
    </header>

    <main>
      <section>
        <h2>Lista de Libros</h2>
        <BooksList />
      </section>

      <section>
        <h2>Agregar Reseña ✍️</h2>
        <ReviewForm />
      </section>
    </main>

    <footer>
      <p>© 2025 TideLit | Prueba Técnica Symfony + Vue | William Vargas</p>
    </footer>
  </div>
</template>

<script setup>
import BooksList from './components/BooksList.vue'
import ReviewForm from './components/ReviewForm.vue'
</script>
