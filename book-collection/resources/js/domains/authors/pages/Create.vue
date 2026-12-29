<template>
    <div>
        <h2>Add New Author</h2>
        <Form :author="author" @submit="handleSubmit" />
    </div>
</template>

<script setup>
import Form from '../components/Form.vue';
import { ref } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();

const author = ref({
    name: '',

})

const handleSubmit = async 
</script>