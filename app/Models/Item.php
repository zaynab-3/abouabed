<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['category_id', 'name', 'description', 'active', 'price_cents', 'calories', 'sort', 'image_path'];

    protected $casts = ['name' => 'array', 'description' => 'array'];

    public function hiddenAt()
    {
        return $this->belongsToMany(Branch::class, 'hidden_items');
    }

    public function scopeAvailable($query, $branch)
    {
        return $query->where('active', 1)->whereHas('category', fn ($q) => $q->where('active', 1))->whereDoesntHave('hiddenAt', fn ($q) => $q->whereKey($branch));
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
