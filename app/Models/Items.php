<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Items extends Model
{
    use HasFactory;
    protected $table = 'items';
    protected $fillable = ['hotel_id', 'name', 'price', 'description'];

    /**
     * Relationship: Item belongs to a Hotel
     */
    public function hotel()
    {
        return $this->belongsTo(Hotels::class, 'hotel_id');
    }
}
