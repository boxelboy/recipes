<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Clock } from '@lucide/vue';
import { show } from '@/routes/recipes';

type RecipeSummary = {
    id: number;
    title: string;
    description: string;
    cook_time: number;
};

defineProps<{ recipe: RecipeSummary }>();
</script>

<template>
    <Link
        :href="show(recipe.id)"
        class="group flex h-full flex-col overflow-hidden rounded-xl border border-border bg-card text-card-foreground shadow-sm transition hover:-translate-y-0.5 hover:shadow-md focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
    >
        <div
            class="h-2 bg-gradient-to-r from-amber-400 to-rose-500 dark:from-amber-500 dark:to-rose-600"
        />
        <div class="flex flex-1 flex-col gap-3 p-5">
            <h2
                class="text-lg leading-snug font-semibold tracking-tight group-hover:underline group-hover:underline-offset-4"
            >
                {{ recipe.title }}
            </h2>
            <p class="line-clamp-3 text-sm text-muted-foreground">
                {{ recipe.description }}
            </p>
            <div
                class="mt-auto flex items-center gap-1.5 pt-2 text-xs font-medium text-muted-foreground"
            >
                <Clock class="size-4" />
                {{ recipe.cook_time }} min
            </div>
        </div>
    </Link>
</template>
