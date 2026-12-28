<template>
    <div>
        <h2>Nieuw Boek Toevoegen</h2>
        <Form :book="book" @submit="handleSubmit" />
    </div>
</template>

<script setup>
import Form from '../components/Form.vue';
import { createBook } from '../store.js';
import { useRouter } from 'vue-router';
import { ref } from 'vue';

const router = useRouter();

const book = ref({
    title: '',
    publication_date: null,
    author_id: null,
});

const handleSubmit = async (data) => {
    await createBook(data);
    console.log('test');
    router.push({name: 'books.overview'});
};
</script>