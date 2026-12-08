<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import RecipeForm from '@/components/RecipeForm.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { index, store } from '@/routes/admin/recipes';

defineProps({
    units: {
        type: Object,
        required: true,
    },
});

const form = useForm({
    title: '',
    description: '',
    cook_time: '',
    instructions: '',
    ingredients: [{ ingredient: '', quantity: '', unit: '' }],
});

function submit() {
    form.post(store());
}
</script>

<template>
    <Head title="New recipe" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
            New recipe
        </h1>
        <p class="mt-2 max-w-2xl text-muted-foreground">
            Add a recipe to your collection.
        </p>
    </div>

    <form class="max-w-2xl" @submit.prevent="submit">
        <RecipeForm :form="form" :units="units" />

        <div class="mt-6 flex items-center gap-3">
            <Button type="submit" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                <Plus v-else />
                Create recipe
            </Button>
            <Button variant="outline" as-child>
                <Link :href="index()">Cancel</Link>
            </Button>
        </div>
    </form>
</template>
