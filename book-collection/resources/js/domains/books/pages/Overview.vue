<script setup>
    import { fetchBooks } from "./../store";
    import { getAllBooks } from "./../store";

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
        </tr>
    </table>
</template>