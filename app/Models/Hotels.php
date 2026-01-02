<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotels extends Model
{
    use HasFactory;
    protected $table = 'hotels';
    protected $fillable = ['name', 'total_table', 'description', 'address'];

    /**
     * Relationship: One Hotel has Many Items
     */
    public function items()
    {
        return $this->hasMany(Items::class, 'hotel_id');
    }
}
