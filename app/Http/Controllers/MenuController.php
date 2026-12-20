<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Recipe;
use App\Services\RecipeApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use Inertia\ResponseFactory;
use Throwable;

class MenuController extends Controller
{
    /**
     * Display the recipes that are on the menu.
     */
    public function index(): Response|ResponseFactory
    {
        $recipes = Menu::query()
            ->with('recipe.ingredients')
            ->orderBy('id')
            ->get()
            ->pluck('recipe')
            ->filter()
            ->values();

        return inertia('Menu/Index',
            [
                'recipes' => $recipes,
            ]);
    }

    /**
     * Replace the menu with seven randomly selected recipes.
     */
    public function store(): RedirectResponse
    {
        DB::transaction(function (): void {
            // $recipeIds = Recipe::orderBy(DB::raw('RAND()'))->take(7)->get()->pluck('id');
            $recipeIds = Recipe::query()
                ->inRandomOrder()
                ->limit(7)
                ->pluck('id');

            Menu::query()->delete();

            foreach ($recipeIds as $recipeId) {
                Menu::create(['recipe_id' => $recipeId]);
            }
        });

        Inertia::flash('toast', ['type' => 'success', 'message' => 'New menu created.']);

        return to_route('recipes.menu');
    }

    /**
     * Write the current menu's ingredients to the shopping API.
     */
    public function writeShopping(RecipeApi $api): RedirectResponse
    {
        $recipes = Menu::query()
            ->with('recipe.ingredients')
            ->orderBy('id')
            ->get()
            ->pluck('recipe')
            ->filter()
            ->values();

        $lines = $recipes->flatMap(function (Recipe $recipe): array {
            $heading = $recipe->title.':';

            $ingredients = $recipe->ingredients->map(function ($ingredient): string {
                $quantity = null;

                if (! is_null($ingredient->quantity)) {
                    $quantity = rtrim(rtrim(number_format((float) $ingredient->quantity, 2, '.', ''), '0'), '.');
                }

                $parts = array_filter([
                    $quantity,
                    $ingredient->unit ?: null,
                    $ingredient->ingredient,
                ], fn ($part) => $part !== null && $part !== '');

                return '- '.implode(' ', $parts);
            })->all();

            return array_merge([$heading], $ingredients, ['']);
        })->all();

        $text = trim(implode("\n", $lines));

        if ($text === '') {
            Inertia::flash('toast', ['type' => 'error', 'message' => 'There are no menu ingredients to write.']);

            return to_route('recipes.menu');
        }

        try {
            $api->write($text);
        } catch (Throwable $e) {
            report($e);

            Inertia::flash('toast', ['type' => 'error', 'message' => 'Could not write to shopping.']);

            return to_route('recipes.menu');
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Shopping list written.']);

        return to_route('recipes.menu');
    }
}
