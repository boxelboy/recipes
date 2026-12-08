<script setup>
import { Plus, Trash2 } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';

defineProps({
    form: {
        type: Object,
        required: true,
    },
    units: {
        type: Object,
        required: true,
    },
});

function addIngredient(form) {
    form.ingredients.push({
        ingredient: '',
        quantity: '',
        unit: '',
    });
}

function removeIngredient(form, index) {
    if (form.ingredients.length > 1) {
        form.ingredients.splice(index, 1);
    }
}
</script>

<template>
    <div class="grid gap-6">
        <div class="grid gap-2">
            <Label for="title">Title *</Label>
            <Input
                id="title"
                v-model="form.title"
                name="title"
                required
                autofocus
                placeholder="Title of recipe"
            />
            <InputError :message="form.errors.title" />
        </div>

        <div class="grid gap-3">
            <div class="flex items-center justify-between">
                <Label>Ingredients *</Label>
                <Button
                    type="button"
                    variant="outline"
                    size="sm"
                    @click="addIngredient(form)"
                >
                    <Plus />
                    Add ingredient
                </Button>
            </div>

            <p class="text-xs text-muted-foreground">
                At least one ingredient is required.
            </p>

            <div
                v-for="(ingredient, index) in form.ingredients"
                :key="index"
                class="grid gap-2 sm:grid-cols-[minmax(0,1.5fr)_minmax(0,0.6fr)_minmax(0,0.9fr)_auto] sm:items-start"
            >
                <div class="grid gap-1">
                    <Input
                        v-model="ingredient.ingredient"
                        :name="`ingredients[${index}][ingredient]`"
                        placeholder="Ingredient"
                        required
                        :aria-label="`Ingredient ${index + 1}`"
                    />
                    <InputError
                        :message="form.errors[`ingredients.${index}.ingredient`]"
                    />
                </div>

                <div class="grid gap-1">
                    <Input
                        v-model="ingredient.quantity"
                        :name="`ingredients[${index}][quantity]`"
                        type="number"
                        step="0.01"
                        min="0"
                        placeholder="Qty"
                        :aria-label="`Quantity for ingredient ${index + 1}`"
                    />
                    <InputError
                        :message="form.errors[`ingredients.${index}.quantity`]"
                    />
                </div>

                <div class="grid gap-1">
                    <Select
                        v-model="ingredient.unit"
                        :name="`ingredients[${index}][unit]`"
                    >
                        <SelectTrigger
                            class="w-full"
                            :aria-label="`Unit for ingredient ${index + 1}`"
                        >
                            <SelectValue placeholder="Unit" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="(label, value) in units"
                                :key="value"
                                :value="value"
                            >
                                {{ label }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                    <InputError
                        :message="form.errors[`ingredients.${index}.unit`]"
                    />
                </div>

                <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    class="text-muted-foreground"
                    aria-label="Remove ingredient"
                    :disabled="form.ingredients.length === 1"
                    @click="removeIngredient(form, index)"
                >
                    <Trash2 />
                </Button>
            </div>

            <InputError :message="form.errors.ingredients" />
        </div>

        <div class="grid gap-2">
            <Label for="description">Description</Label>
            <Textarea
                id="description"
                v-model="form.description"
                name="description"
                required
                rows="3"
                placeholder="A short summary of the recipe."
            />
            <InputError :message="form.errors.description" />
        </div>

        <div class="grid gap-2">
            <Label for="cook_time">Cook time (minutes) *</Label>
            <Input
                id="cook_time"
                v-model="form.cook_time"
                name="cook_time"
                type="number"
                min="1"
                max="120"
                required
            />
            <InputError :message="form.errors.cook_time" />
        </div>

        <div class="grid gap-2">
            <Label for="instructions">Instructions *</Label>
            <Textarea
                id="instructions"
                v-model="form.instructions"
                name="instructions"
                rows="8"
                placeholder="Step by step instructions."
            />
            <InputError :message="form.errors.instructions" />
        </div>
    </div>
</template>
