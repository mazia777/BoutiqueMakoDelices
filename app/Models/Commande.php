<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Termwind\Components\Li;

class Commande extends Model
{
    protected $fillable = [
        'user_id',
        'montant',
        'payed',
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function lignecoms()
    {
        return $this->hasMany(LigneCom::class)->withPivot('quantity')->withTimestamps();
    }
}
    