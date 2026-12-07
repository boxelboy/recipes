<script setup>
import Recipe from '@/components/Recipe.vue'
import {onMounted} from "vue";

defineProps({
    recipes: Array,
})
onMounted(() => {
    console.log("Component mounted.")
})

</script>

<template>
    <Recipe v-for="recipe in recipes" :key="recipe.id" :recipe="recipe" />
</template>

<style scoped lang="scss">

</style>
