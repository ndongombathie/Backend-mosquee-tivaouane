<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class lieu extends Model
{
    /** @use HasFactory<\Database\Factories\LieuFactory> */
    use HasUuids;
    use HasFactory;
    protected $fillable = ['name', 'description', 'image', 'category'];
    
    public function category()
    {
        return $this->belongsTo(categorie::class);
    }
}
