<?php

namespace Azuriom\Plugin\CaseOpener\Models;

use Azuriom\Models\Traits\HasUser;
use Illuminate\Database\Eloquent\Model;
use Azuriom\Models\User;
use Azuriom\Plugin\CaseOpener\Models\Items;

class Logs extends Model
{
    use HasUser;

    protected $table = 'caseopener_logs';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id', 'item_id', 'price', 'created_at', 'updated_at'
    ];

    /**
     * Get the user who created this ticket.
     */
    public function player()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function item()
    {
        return $this->belongsTo(Items::class, 'item_id');
    }
}
