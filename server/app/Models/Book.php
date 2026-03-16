<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'isbn', 'quantity', 
        'available_quantity', 'description', 'category'
    ];

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }

    public function isAvailable()
    {
        return $this->available_quantity > 0;
    }

    public function decreaseQuantity()
    {
        if ($this->available_quantity > 0) {
            $this->decrement('available_quantity');
            return true;
        }
        return false;
    }

    public function increaseQuantity()
    {
        if ($this->available_quantity < $this->quantity) {
            $this->increment('available_quantity');
            return true;
        }
        return false;
    }
}