<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ingredient extends Model
{
    use HasFactory;

    protected $fillable = ['ingredient', 'quantity', 'unit', 'recipe_id'];

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class); // One-to-one relationship:  One ingredient belongs to one recipe
    }

    /**
     * Get the unit value as a string.
     */
    public function getUnitAttribute(): string
    {
        return $this->attributes['unit'] ?? '';
    }

    /**
     * Set the unit value.
     */
    public function setUnitAttribute($value): void
    {
        $this->attributes['unit'] = strtolower((string) $value);
    }

    public function rules(): array
    {
        return [
            'unit' => 'in:cup,g,ml,tsp,tbl', // Example validation rule
        ];
    }
}
