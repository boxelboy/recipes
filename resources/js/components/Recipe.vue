<script setup>
import { Link } from '@inertiajs/vue3';
import { Clock } from '@lucide/vue';

defineProps({
    recipe: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div class="h-2 bg-gradient-to-r from-amber-400 to-rose-500 dark:from-amber-500 dark:to-rose-600" />
    <div class="flex flex-1 flex-col gap-3 p-5">
        <h2
            class="text-2xl leading-snug font-semibold tracking-tight group-hover:underline group-hover:underline-offset-4"
        >
            {{ recipe.title }}
        </h2>
        <ul>
            <li v-for="ingredient in recipe.ingredients" :key="ingredient.id">
                {{ Math.round(ingredient.quantity*100)/100 }} {{ ingredient.unit }} {{ ingredient.ingredient }}
            </li>
        </ul>
        <p class="line-clamp-3 text-lg text-muted-foreground" v-html="recipe.instructions.replace(/\n/g, '<br>')"></p>
        <div
            class="mt-auto flex items-center gap-1.5 pt-2 text-xs font-medium text-muted-foreground"
        >
            <Clock class="size-4" />
            {{ recipe.cook_time }} min
        </div>
    </div>
</template>

<style scoped lang="scss">

</style>
