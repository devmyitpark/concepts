<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = 'prod'; // Custom table name
    protected $fillable = ['price', 'category_id', 'stock_status', 'sale_ends_at'];

    // This links the product to its category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
