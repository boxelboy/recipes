<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ChefHat, Clock, Pencil, Plus } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { create, edit, show } from '@/routes/admin/recipes';

defineProps({
    recipes: {
        type: Array,
        required: true,
    },
});
</script>

<template>
    <Head title="Manage recipes" />

    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                Manage recipes
            </h1>
            <p class="mt-2 max-w-2xl text-muted-foreground">
                Add, edit and remove the recipes in your collection.
            </p>
        </div>

        <Button as-child>
            <Link :href="create()">
                <Plus />
                Add recipe
            </Link>
        </Button>
    </div>

    <div
        v-if="recipes.length"
        class="overflow-hidden rounded-xl border border-border bg-card text-card-foreground"
    >
        <ul class="divide-y divide-border">
            <li
                v-for="recipe in recipes"
                :key="recipe.id"
                class="flex flex-wrap items-center justify-between gap-4 px-5 py-4"
            >
                <div class="min-w-0">
                    <p class="truncate font-medium">{{ recipe.title }}</p>
                    <p
                        class="mt-1 flex items-center gap-1.5 text-xs text-muted-foreground"
                    >
                        <Clock class="size-3.5" />
                        {{ recipe.cook_time }} min
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-2">
                    <Button variant="ghost" size="sm" as-child>
                        <Link :href="show(recipe.id)">View</Link>
                    </Button>
                    <Button variant="outline" size="sm" as-child>
                        <Link :href="edit(recipe.id)">
                            <Pencil />
                            Edit
                        </Link>
                    </Button>
                </div>
            </li>
        </ul>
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
        <Button class="mt-2" as-child>
            <Link :href="create()">
                <Plus />
                Add your first recipe
            </Link>
        </Button>
    </div>
</template>
