<script setup>
import { Head } from '@inertiajs/vue3';
import { ChefHat } from '@lucide/vue';
import Recipe from '@/components/Recipe.vue';

const props = defineProps({
    recipe: Object,
})

</script>

<template>
    <Head title="Recipes" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
            What's cooking?
        </h1>
        <p class="mt-2 max-w-2xl text-muted-foreground">
            Browse your collection of recipes.
        </p>
    </div>

    <div class="grid gap-4 ">
        <Recipe :key="recipe.id" :recipe="recipe" />
    </div>

</template>

<style scoped>

</style>
