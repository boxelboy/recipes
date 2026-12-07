<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;
use Inertia\ResponseFactory;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): \Inertia\Response|\Inertia\ResponseFactory
    {
        return inertia('Recipe/Index',
            [
                'recipes' => Recipe::all(),
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response|ResponseFactory
    {
        return inertia('Listing/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'beds' => ['required', 'integer', 'between:1,20'],
            'baths' => ['required', 'integer', 'between:1,10'],
            'area' => ['required', 'integer', 'between:15,65535'],
            'city' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255'],
            'street' => ['required', 'string', 'max:255'],
            'street_nr' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
        ]);

        $listing = Listing::create($validated);

        return to_route('listing.index')
            ->with('success', 'Listing created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe): Response|ResponseFactory
    {
        return inertia('Listing/Show',
            [
                'listing' => $listing,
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
