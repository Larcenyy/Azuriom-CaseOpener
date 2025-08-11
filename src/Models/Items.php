<?php

namespace Azuriom\Plugin\CaseOpener\Models;

use Illuminate\Database\Eloquent\Model;

class Items extends Model
{
    protected $table = 'caseopener_items'; // Spécifiez ici le nom de la table correct

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id', 'name', 'image', 'rent', 'is_item', 'price', 'created_at'
    ];
}
