<template>
    <div>
        <nav>
            <router-link :to="{name: 'books.overview'}">Books Overview</router-link>
            <router-link :to="{name: 'books.create'}">New Boek</router-link>
            <!-- <router-link :to="{name: 'books.edit', params: {id: book.id} }">Edit Book</router-link> -->
            <router-link :to="{name: 'authors.overview'}">Authors Overview</router-link>
        </nav>
    </div>

    <div>
        <router-view></router-view>
    </div>
</template>