<script setup>
import { Link } from '@inertiajs/vue3';
import { Moon, Sun, UtensilsCrossed } from '@lucide/vue';
import { Toaster } from '@/components/ui/sonner';
import { useAppearance } from '@/composables/useAppearance';
import { index, menu } from '@/routes/recipes';

const { resolvedAppearance, updateAppearance } = useAppearance();

function toggleTheme() {
    updateAppearance(resolvedAppearance.value === 'dark' ? 'light' : 'dark');
}
</script>

<template>
    <div class="flex min-h-screen flex-col bg-background text-foreground">
        <header
            class="sticky top-0 z-10 border-b border-border bg-background/80 backdrop-blur"
        >
            <div
                class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8"
            >
                <Link
                    :href="index()"
                    class="flex items-center gap-2 text-lg font-semibold tracking-tight"
                >
                    <span
                        class="flex size-9 items-center justify-center rounded-lg bg-primary text-primary-foreground"
                    >
                        <UtensilsCrossed class="size-5" />
                    </span>
                    Recipes
                </Link>

                <div class="flex items-center gap-4">
                    <Link
                        :href="menu()"
                        class="text-sm font-medium text-muted-foreground transition-colors hover:text-foreground"
                    >
                        Menu
                    </Link>

                    <button
                        type="button"
                        class="inline-flex size-9 items-center justify-center rounded-lg border border-border text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                        aria-label="Toggle dark mode"
                        @click="toggleTheme"
                    >
                        <Sun class="size-5 dark:hidden" />
                        <Moon class="hidden size-5 dark:block" />
                    </button>
                </div>
            </div>
        </header>

        <main
            class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 sm:py-10 lg:px-8"
        >
            <slot />
        </main>

        <footer
            class="border-t border-border py-6 text-center text-sm text-muted-foreground"
        >
            Made with care in the kitchen
        </footer>

        <Toaster />
    </div>
</template>
