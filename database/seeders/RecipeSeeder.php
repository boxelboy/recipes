<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\Recipe;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Recipe 1
        $recipe1 = Recipe::factory()->create([
            'title' => 'Chicken quesadillas with beans',
            'description' => 'Chicken, beans and cheese quesadillas.',
            'instructions' => 'Heat olive oil and fry garlic, pepper & onion.
                                Add chicken, sprinkle with turmeric, oregano & basil. Cook til no longer pink.
                                Add sweetcorn & kidney beans and cook for 2-3 mins.
                                Divide between tortillas and add cheese.
                                Fold tortillas and press down on the edges.
                                Heat dry frying pan over medium-high heat and cook tortillas 2mins on each side',
            'cook_time' => 20,
        ]);

        // Add ingredients to Recipe 1
        $ingredients1 = [
            new Ingredient(['ingredient' => 'Sweetcorn', 'quantity' => 2, 'unit' => 'tbsp']),
            new Ingredient(['ingredient' => 'Red onion', 'quantity' => 1, 'unit' => '']),
            new Ingredient(['ingredient' => 'Olive oil', 'quantity' => 1, 'unit' => '']),
            new Ingredient(['ingredient' => 'Kidney beans', 'quantity' => 3, 'unit' => 'tbsp']),
            new Ingredient(['ingredient' => 'Tortillas', 'quantity' => 2, 'unit' => '']),
            new Ingredient(['ingredient' => 'Chopped chicken breast', 'quantity' => 1, 'unit' => '']),
            new Ingredient(['ingredient' => 'Pepper', 'quantity' => 1, 'unit' => '']),
            new Ingredient(['ingredient' => 'Garlic', 'quantity' => 1, 'unit' => 'clove']),
            new Ingredient(['ingredient' => 'Grated cheddar', 'quantity' => 0.5, 'unit' => 'cup']),
            new Ingredient(['ingredient' => 'Turmeric', 'quantity' => 1, 'unit' => 'tsp']),
            new Ingredient(['ingredient' => 'Oregano', 'quantity' => 1, 'unit' => 'tsp']),
            new Ingredient(['ingredient' => 'Basil', 'quantity' => 1, 'unit' => 'tsp']),
        ];

        foreach ($ingredients1 as $ingredient) {
            $ingredient->recipe_id = $recipe1->id;
            $ingredient->save();
        }

        // Recipe 2
        $recipe2 = Recipe::factory()->create([
            'title' => 'Loaded nachos',
            'description' => 'Tortilla chips loaded with beans, sweetcorn, cheese and toppings.',
            'instructions' => 'Put tortillas in a dish, sprinkle beans & sweetcorn (plus jalapenos...maybe).
                                Sprinkle cheese over it and microwave for 1min.
                                Top with salsa & yogurt',
            'cook_time' => 1,
        ]);

        // Add ingredients to Recipe 2
        $ingredients2 = [
            new Ingredient(['ingredient' => 'Plain tortilla chips', 'quantity' => 1, 'unit' => 'g']),
            new Ingredient(['ingredient' => 'Kidney beans', 'quantity' => 3, 'unit' => 'tbsp']),
            new Ingredient(['ingredient' => 'Sweetcorn', 'quantity' => 2, 'unit' => 'tbsp']),
            new Ingredient(['ingredient' => 'Grated cheddar', 'quantity' => 90, 'unit' => 'g']),
            new Ingredient(['ingredient' => 'Salsa sauce', 'quantity' => 1, 'unit' => 'tbsp']),
            new Ingredient(['ingredient' => 'Greek yogurt', 'quantity' => 1, 'unit' => 'tbsp']),
        ];

        foreach ($ingredients2 as $ingredient) {
            $ingredient->recipe_id = $recipe2->id;
            $ingredient->save();
        }
    }
}
