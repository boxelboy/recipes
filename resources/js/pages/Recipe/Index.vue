<script setup>
import Recipe from '@/components/Recipe.vue'

defineProps({
    recipes: Array,
})

</script>

<template>
    <Recipe v-for="recipe in recipes" :key="recipe.id" :recipe="recipe" />
</template>

<style scoped lang="scss">

</style>
