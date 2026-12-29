<template>
    <div>
        <h2>Edit Book</h2>
        <Form v-if="book" :book="book" @submit="handleSubmit" />
    </div>
</template>

<script setup>
import { useRoute, useRouter } from 'vue-router';
import Form from '../components/Form.vue';
import { fetchBooks, getBookById, updateBook } from '../store';

const route = useRoute();
const router = useRouter();

fetchBooks();

const id = Number(route.params.id);

const book = getBookById(id);

const handleSubmit = async (data) => {
    await updateBook(id, data);
    router.push({name: 'books.overview'});
}
</script>