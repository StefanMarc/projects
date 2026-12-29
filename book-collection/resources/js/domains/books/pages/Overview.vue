<script setup>
    import { fetchBooks, getAllBooks, deleteBook } from "./../store";
    import { useRouter } from "vue-router";

    const router = useRouter();

    fetchBooks();

</script>

<template>
    <table>
        <tr>
            <th>Title</th>
            <th>Author</th>
            <th>Publication Date</th>
        </tr>
        <tr v-for="book in getAllBooks" :key="book.id">
            <td>{{ book.title }}</td>
            <td>{{ book.author_id }}</td>
            <td>{{ book.publication_date}}</td>
            <button @click="router.push({name: 'books.edit', params: {id: book.id}})">Edit</button>
            <button @click="deleteBook(book.id)">Delete</button>
        </tr>
    </table>
</template>