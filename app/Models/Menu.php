<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menu';

    protected $fillable = ['recipe_id'];

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class); // Every menu entry points at a single recipe
    }
}
