<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['active', 'slug', 'image_path', 'emoji', 'sort', 'name'];

    protected $casts = ['name' => 'array'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
