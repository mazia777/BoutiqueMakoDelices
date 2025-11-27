<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'designation',
        'image',
        'price',
        'new',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function panier()
    {
        return $this->belongsToMany(Panier::class);
    }
    public function lignecom()
    {
        return $this->hasMany(LigneCom::class);
    }
    public function users()
    {
        return $this->belongsToMany(User::class, 'panier', 'product_id', 'user_id')
        ->withPivot('quantity')
        ->withTimestamps();

    }
}

