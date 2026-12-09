<?php

use App\Models\Recipe;
use Inertia\Testing\AssertableInertia as Assert;

it('lists all recipes when no ingredient is searched for', function () {
    Recipe::factory()->count(3)->create();

    $this->get(route('recipes.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Recipe/Index')
            ->has('recipes', 3)
            ->where('filters.search', '')
        );
});

it('only lists recipes that contain the searched ingredient', function () {
    $chickenCurry = Recipe::factory()->create(['title' => 'Chicken curry']);
    $chickenCurry->ingredients()->create([
        'ingredient' => 'Chicken breast',
        'quantity' => 500,
        'unit' => 'g',
    ]);

    $beefStew = Recipe::factory()->create(['title' => 'Beef stew']);
    $beefStew->ingredients()->create([
        'ingredient' => 'Beef',
        'quantity' => 500,
        'unit' => 'g',
    ]);

    $this->get(route('recipes.index', ['search' => 'chicken']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Recipe/Index')
            ->has('recipes', 1)
            ->where('recipes.0.title', 'Chicken curry')
            ->where('filters.search', 'chicken')
        );
});

it('matches ingredient names partially and case-insensitively', function () {
    $recipe = Recipe::factory()->create();
    $recipe->ingredients()->create([
        'ingredient' => 'Chicken breast',
        'quantity' => 2,
        'unit' => 'g',
    ]);

    $this->get(route('recipes.index', ['search' => 'CHICK']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Recipe/Index')
            ->has('recipes', 1)
            ->where('recipes.0.id', $recipe->id)
        );
});

it('does not match recipes by title or description', function () {
    Recipe::factory()->create([
        'title' => 'Chicken soup',
        'description' => 'A soup made with chicken stock.',
    ]);

    $this->get(route('recipes.index', ['search' => 'chicken']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Recipe/Index')
            ->has('recipes', 0)
            ->where('filters.search', 'chicken')
        );
});

it('trims whitespace from the search term', function () {
    $recipe = Recipe::factory()->create();
    $recipe->ingredients()->create([
        'ingredient' => 'Garlic',
        'quantity' => 2,
        'unit' => 'clove',
    ]);

    $this->get(route('recipes.index', ['search' => '  garlic  ']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Recipe/Index')
            ->has('recipes', 1)
            ->where('filters.search', 'garlic')
        );
});

it('ignores a search value that is not a string', function () {
    Recipe::factory()->create();

    $this->get('/recipes?search[]=chicken')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Recipe/Index')
            ->has('recipes', 1)
            ->where('filters.search', '')
        );
});
