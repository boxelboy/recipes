<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ChefHat } from '@lucide/vue';
import { onBeforeUnmount, ref, watch } from 'vue';
import Recipes from '@/components/Recipes.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { index } from '@/routes/recipes';

const props = defineProps({
    recipes: {
        type: Array,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({ search: '' }),
    },
});

const search = ref(props.filters.search ?? '');

let lastRequested = props.filters.search ?? '';
let debounce;

function applySearch(value) {
    const term = value.trim();

    if (term === lastRequested) {
        return;
    }

    lastRequested = term;

    router.cancelAll();
    router.get(index().url, term ? { search: term } : {}, {
        preserveScroll: true,
        preserveState: true,
        replace: true,
    });
}

watch(search, (value) => {
    clearTimeout(debounce);
    debounce = setTimeout(() => applySearch(value), 300);
});

function submitSearch() {
    clearTimeout(debounce);
    applySearch(search.value);
}

onBeforeUnmount(() => clearTimeout(debounce));
</script>

<template>
    <Head title="Recipes" />

    <div class="mb-8">
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
        >
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                What's cooking?
            </h1>

            <form class="w-full sm:w-64" @submit.prevent="submitSearch">
                <Input
                    v-model="search"
                    aria-label="Search"
                    placeholder="Search"
                    type="search"
                />
            </form>
        </div>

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
        <template v-if="filters.search">
            <p class="font-medium">No recipes found</p>
            <p class="text-sm text-muted-foreground">
                No recipes have "{{ filters.search }}" as an ingredient.
            </p>
            <Button as-child variant="outline" size="sm" class="mt-1">
                <Link :href="index()">Clear search</Link>
            </Button>
        </template>
        <template v-else>
            <p class="font-medium">No recipes yet</p>
            <p class="text-sm text-muted-foreground">
                Recipes you add will show up here.
            </p>
        </template>
    </div>
</template>
