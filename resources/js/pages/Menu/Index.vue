<script setup>
import { Head, router } from '@inertiajs/vue3';
import { UtensilsCrossed } from '@lucide/vue';
import { ref } from 'vue';
import Recipes from '@/components/Recipes.vue';
import { Button } from '@/components/ui/button';
import { shopping, store } from '@/routes/recipes/menu';

defineProps({
    recipes: {
        type: Array,
        required: true,
    },
});

const creating = ref(false);
const writing = ref(false);

function createMenu() {
    router.post(
        store().url,
        {},
        {
            preserveScroll: true,
            onStart: () => (creating.value = true),
            onFinish: () => (creating.value = false),
        },
    );
}

function writeToShopping() {
    console.log(shopping().url)
    router.post(
        shopping().url,
        {},
        {
            preserveScroll: true,
            onStart: () => (writing.value = true),
            onFinish: () => (writing.value = false),
        },
    );
}
</script>

<template>
    <Head title="Menu" />

    <div class="mb-8">
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
        >
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                On the menu
            </h1>

            <Button type="button" :disabled="creating" @click="createMenu">
                New menu
            </Button>
        </div>

        <p class="mt-2 max-w-2xl text-muted-foreground">
            This week's menu.
        </p>
    </div>

    <div
        v-if="recipes.length"
        class="grid gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3"
    >
        <Recipes
            v-for="(recipe, position) in recipes"
            :key="`${recipe.id}-${position}`"
            :recipe="recipe"
        />
    </div>

    <div
        v-else
        class="flex flex-col items-center gap-3 rounded-xl border border-dashed border-border px-6 py-16 text-center"
    >
        <UtensilsCrossed class="size-10 text-muted-foreground" />
        <p class="font-medium">No recipes on the menu</p>
        <p class="text-sm text-muted-foreground">
            Recipes added to the menu will show up here.
        </p>
    </div>

    <div
        v-if="recipes.length"
        class="mt-8 flex flex-col sm:flex-row sm:justify-end"
    >
        <Button type="button" :disabled="writing" @click="writeToShopping">
            Write to shopping
        </Button>
    </div>
</template>
