<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DrugInteraction extends Model
{
    protected $table = 'drug_interactions';

    protected $fillable = [
        'ingredient_id_1',
        'ingredient_id_2',
        'reason',
        'side_effects',
    ];
public $timestamps = false;
    public function ingredientOne()
    {
        return $this->belongsTo(
            ActiveIngredient::class,
            'ingredient_id_1'
        );
    }

    public function ingredientTwo()
    {
        return $this->belongsTo(
            ActiveIngredient::class,
            'ingredient_id_2'
        );
    }
}