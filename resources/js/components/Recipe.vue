<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({recipe: Object})
</script>

<template>
    <div>
        <Link
            :href="recipe.id"
        >
            {{recipe.title}}
        </Link>
    </div>
</template>

<style scoped lang="scss">

</style>
