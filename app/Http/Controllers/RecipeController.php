<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;
use Inertia\ResponseFactory;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response|ResponseFactory
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';

        $recipes = Recipe::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('ingredients', function ($query) use ($search) {
                    $query->where('ingredient', 'like', "%{$search}%");
                });
            })
            ->get();

        return inertia('Recipe/Index',
            [
                'recipes' => $recipes,
                'filters' => [
                    'search' => $search,
                ],
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        return inertia('Recipe/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'cook_time' => ['required', 'integer', 'between:1,60'],
            'instructions' => ['required', 'integer'],
        ]);

        $recipe = Recipe::create($validated);

        return to_route('recipe.index')
            ->with('success', 'Recipe created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe): Response|ResponseFactory
    {
        $recipe->load('ingredients');

        return inertia('Recipe/Show',
            [
                'recipe' => $recipe,
            ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Recipe $recipe): Response|ResponseFactory
    {
        return inertia('Listing/Edit',
            [
                'listing' => $listing,
            ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Listing $listing): RedirectResponse
    {
        $listing->update(
            $request->validate([
                'beds' => ['required', 'integer', 'between:1,20'],
                'baths' => ['required', 'integer', 'between:1,10'],
                'area' => ['required', 'integer', 'between:15,65535'],
                'city' => ['required', 'string', 'max:255'],
                'code' => ['required', 'string', 'max:255'],
                'street' => ['required', 'string', 'max:255'],
                'street_nr' => ['required', 'string', 'max:255'],
                'price' => ['required', 'integer', 'min:0'],
            ])
        );

        return to_route('listing.show', $listing)
            ->with('success', 'Listing updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Listing $listing): RedirectResponse
    {
        $listing->delete();

        return to_route('listing.index', $listing)
            ->with('success', 'Listing deleted.');
    }
}
