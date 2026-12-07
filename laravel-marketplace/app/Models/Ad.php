<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'price', 'category_id'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class); // Assuming each ad belongs to a single category
    }

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
