<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'cook_time', 'instructions'];

    public function ingredients(): HasMany
    {
        return $this->hasMany(Ingredient::class); // One-to-many relationship:  One recipe has many ingredients
    }
}
