<template>
    <nav>
        <router-link :to="{name: 'books.overview'}">Books Overview</router-link>
        <router-link :to="{name: 'books.create'}">Nieuw Boek</router-link>
        <router-link :to="{name: 'authors.overview'}">Authors Overview</router-link>
    </nav>
    <router-view></router-view>
</template>