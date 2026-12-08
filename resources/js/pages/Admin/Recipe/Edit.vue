<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Save } from '@lucide/vue';
import RecipeForm from '@/components/RecipeForm.vue';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { index, update } from '@/routes/admin/recipes';

const props = defineProps({
    recipe: {
        type: Object,
        required: true,
    },
    units: {
        type: Object,
        required: true,
    },
});

const existingIngredients = props.recipe.ingredients ?? [];

const form = useForm({
    title: props.recipe.title,
    description: props.recipe.description,
    cook_time: props.recipe.cook_time,
    instructions: props.recipe.instructions ?? '',
    ingredients: existingIngredients.length
        ? existingIngredients.map((ingredient) => ({
              ingredient: ingredient.ingredient,
              quantity: ingredient.quantity ?? '',
              unit: ingredient.unit ?? '',
          }))
        : [{ ingredient: '', quantity: '', unit: '' }],
});

function submit() {
    form.put(update(props.recipe.id));
}
</script>

<template>
    <Head :title="`Edit ${recipe.title}`" />

    <div class="mb-8">
        <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
            Edit recipe
        </h1>
        <p class="mt-2 max-w-2xl text-muted-foreground">
            Update the details for {{ recipe.title }}.
        </p>
    </div>

    <form class="max-w-2xl" @submit.prevent="submit">
        <RecipeForm :form="form" :units="units" />

        <div class="mt-6 flex items-center gap-3">
            <Button type="submit" :disabled="form.processing">
                <Spinner v-if="form.processing" />
                <Save v-else />
                Save changes
            </Button>
            <Button variant="outline" as-child>
                <Link :href="index()">Cancel</Link>
            </Button>
        </div>
    </form>
</template>
