<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class product extends Model
{
    //
    use HasFactory;

    protected $fillable = ['brand_id' , 'name' , 'slug' ,'sku' ,'image' ,'description' ,'price' ,'quantity' ,'type' ,'is_visible' , 'is_featured', 'published_at'];

    public function brand() :belongsTo{
        return $this->belongsTo(Brand::class);
    }
    public function categories() :BelongsToMany{
        return $this->belongsToMany(Category::class)->withTimestamps();
    }
}
