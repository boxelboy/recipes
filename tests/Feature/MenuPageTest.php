<?php

use App\Models\Menu;
use App\Models\Recipe;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;

it('lists the recipes that are on the menu', function () {
    $onMenu = Recipe::factory()->create(['title' => 'Chicken curry']);
    Recipe::factory()->create(['title' => 'Beef stew']);

    Menu::create(['recipe_id' => $onMenu->id]);

    $this->get(route('recipes.menu'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Menu/Index')
            ->has('recipes', 1)
            ->where('recipes.0.title', 'Chicken curry')
        );
});

it('keeps the order the recipes were added to the menu', function () {
    $first = Recipe::factory()->create(['title' => 'First']);
    $second = Recipe::factory()->create(['title' => 'Second']);

    Menu::create(['recipe_id' => $second->id]);
    Menu::create(['recipe_id' => $first->id]);

    $this->get(route('recipes.menu'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Menu/Index')
            ->has('recipes', 2)
            ->where('recipes.0.title', 'Second')
            ->where('recipes.1.title', 'First')
        );
});

it('shows an empty menu when no recipes have been added', function () {
    Recipe::factory()->create();

    $this->get(route('recipes.menu'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Menu/Index')
            ->has('recipes', 0)
        );
});

it('replaces the menu with seven random recipes', function () {
    $previous = Recipe::factory()->create();
    $previousMenuEntry = Menu::create(['recipe_id' => $previous->id]);

    Recipe::factory()->count(9)->create();

    $this->post(route('recipes.menu.store'))
        ->assertRedirect(route('recipes.menu'));

    $recipeIds = Menu::pluck('recipe_id');

    expect($recipeIds)->toHaveCount(7)
        ->and($recipeIds->unique())->toHaveCount(7)
        ->and(Menu::whereKey($previousMenuEntry->id)->exists())->toBeFalse();
});

it('puts every recipe on the menu when there are fewer than seven', function () {
    Recipe::factory()->count(3)->create();

    $this->post(route('recipes.menu.store'))
        ->assertRedirect(route('recipes.menu'));

    expect(Menu::pluck('recipe_id')->sort()->values())
        ->toEqual(Recipe::pluck('id')->sort()->values());
});

it('writes the menu ingredients to the shopping api', function () {
    config([
        'services.recipe_api.username' => 'user@example.com',
        'services.recipe_api.password' => 'secret',
        'services.recipe_api.url' => 'https://api.example.test/notes',
        'services.recipe_api.sign_in_url' => 'https://api.example.test/sign-in',
    ]);

    Http::fake([
        'https://api.example.test/sign-in' => Http::response(['token' => 'test-token'], 200),
        'https://api.example.test/notes*' => function ($request) {
            if ($request->method() === 'GET') {
                return Http::response(['content' => ''], 200);
            }

            return Http::response(['ok' => true], 200);
        },
    ]);

    $recipe = Recipe::factory()->create(['title' => 'Chicken curry']);
    $recipe->ingredients()->create(['ingredient' => 'Chicken breast', 'quantity' => 500, 'unit' => 'g']);
    Menu::create(['recipe_id' => $recipe->id]);

    $this->post(route('recipes.menu.shopping'))
        ->assertRedirect(route('recipes.menu'));

    Http::assertSent(function ($request) {
        return str_starts_with($request->url(), 'https://api.example.test/notes')
            && $request->method() === 'PATCH'
            && $request->hasHeader('Authorization', 'Bearer test-token')
            && str_contains((string) $request['content'], 'Chicken curry:')
            && str_contains((string) $request['content'], '- 500 g Chicken breast');
    });
});
