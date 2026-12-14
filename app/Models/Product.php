<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
class Product extends Model
{
    protected $fillable = [
    'name',
    'category',
    'category_id',
    'price',
    'stock',
    'description',
    'image_path',
];
   public function categoryRelation()
{
    return $this->belongsTo(Category::class, 'category_id');
}
}