<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Response;
use Inertia\ResponseFactory;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response|ResponseFactory
    {
        return inertia('Admin/Recipe/Index',
            [
                'recipes' => Recipe::query()->latest()->get(),
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        return inertia('Admin/Recipe/Create',
            [
                'units' => Ingredient::UNITS,
            ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedRecipeData($request);

        DB::transaction(function () use ($data): void {
            $recipe = Recipe::create($data['recipe']);
            $recipe->ingredients()->createMany($data['ingredients']);
        });

        return to_route('admin.recipes.index')
            ->with('success', 'Recipe created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe): Response|ResponseFactory
    {
        $recipe->load('ingredients');

        return inertia('Admin/Recipe/Show',
            [
                'recipe' => $recipe,
            ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe): Response|ResponseFactory
    {
        $recipe->load('ingredients');

        return inertia('Admin/Recipe/Edit',
            [
                'recipe' => $recipe,
                'units' => Ingredient::UNITS,
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Recipe $recipe): RedirectResponse
    {
        $data = $this->validatedRecipeData($request);

        DB::transaction(function () use ($recipe, $data): void {
            $recipe->update($data['recipe']);
            $recipe->ingredients()->delete();
            $recipe->ingredients()->createMany($data['ingredients']);
        });

        return to_route('admin.recipes.index')
            ->with('success', 'Recipe updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Recipe $recipe): RedirectResponse
    {
        $recipe->delete();

        return to_route('admin.recipes.index')
            ->with('success', 'Recipe deleted.');
    }

    /**
     * Validate the incoming recipe data.
     *
     * @return array{
     *     recipe: array{title: string, description: string, cook_time: int, instructions: string|null},
     *     ingredients: array<int, array{ingredient: string, quantity: string|null, unit: string|null}>
     * }
     */
    private function validatedRecipeData(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'cook_time' => ['required', 'integer', 'min:1', 'max:120'],
            'instructions' => ['nullable', 'string'],
            'ingredients' => ['required', 'array', 'min:1'],
            'ingredients.*.ingredient' => ['required', 'string', 'max:255'],
            'ingredients.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'ingredients.*.unit' => ['nullable', 'string', Rule::in(array_keys(Ingredient::UNITS))],
        ], [
            'ingredients.required' => 'Add at least one ingredient.',
            'ingredients.min' => 'Add at least one ingredient.',
        ]);

        $ingredients = $validated['ingredients'] ?? [];
        unset($validated['ingredients']);

        return [
            'recipe' => $validated,
            'ingredients' => $ingredients,
        ];
    }
}
