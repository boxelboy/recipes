<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, Clock, Pencil } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { edit, index } from '@/routes/admin/recipes';

defineProps({
    recipe: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head :title="recipe.title" />

    <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                {{ recipe.title }}
            </h1>
            <p class="mt-2 flex items-center gap-1.5 text-sm text-muted-foreground">
                <Clock class="size-4" />
                {{ recipe.cook_time }} min
            </p>
        </div>

        <div class="flex items-center gap-2">
            <Button variant="outline" as-child>
                <Link :href="index()">
                    <ArrowLeft />
                    Back to recipes
                </Link>
            </Button>
            <Button as-child>
                <Link :href="edit(recipe.id)">
                    <Pencil />
                    Edit recipe
                </Link>
            </Button>
        </div>
    </div>

    <div class="grid max-w-3xl gap-8">
        <p class="text-muted-foreground">
            {{ recipe.description }}
        </p>

        <section
            v-if="recipe.ingredients?.length"
            class="rounded-xl border border-border bg-card p-5"
        >
            <h2 class="mb-3 text-lg font-semibold">Ingredients</h2>
            <ul class="grid gap-2 text-sm">
                <li
                    v-for="ingredient in recipe.ingredients"
                    :key="ingredient.id"
                    class="flex items-baseline gap-2"
                >
                    <span class="font-medium">
                        {{ ingredient.quantity }} {{ ingredient.unit }}
                    </span>
                    <span class="text-muted-foreground">
                        {{ ingredient.ingredient }}
                    </span>
                </li>
            </ul>
        </section>

        <section v-if="recipe.instructions">
            <h2 class="mb-3 text-lg font-semibold">Instructions</h2>
            <p class="whitespace-pre-line text-sm leading-relaxed">
                {{ recipe.instructions }}
            </p>
        </section>
    </div>
</template>
