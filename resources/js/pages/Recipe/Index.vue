<script setup>
import { Head } from '@inertiajs/vue3';
import { ChefHat } from '@lucide/vue';
import Recipes from '@/components/Recipes.vue';

defineProps({
    recipes: {
        type: Array,
        required: true,
    },
});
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

    <div
        v-if="recipes.length"
        class="grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3"
    >
        <Recipes v-for="recipe in recipes" :key="recipe.id" :recipe="recipe" />
    </div>

    <div
        v-else
        class="flex flex-col items-center gap-3 rounded-xl border border-dashed border-border px-6 py-16 text-center"
    >
        <ChefHat class="size-10 text-muted-foreground" />
        <p class="font-medium">No recipes yet</p>
        <p class="text-sm text-muted-foreground">
            Recipes you add will show up here.
        </p>
    </div>
</template>
