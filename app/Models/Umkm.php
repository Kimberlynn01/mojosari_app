<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Umkm extends Model
{
    use HasFactory;

    protected $table = "umkms";
    protected $fillable = [
        "umkm_category_id",
        "name",
        "description",
        "address",
        "maps_url",
        "instagram_url",
    ];


    public function category() : BelongsTo
    {
        return $this->belongsTo(UmkmCategories::class, "umkm_category_id");
    }


    public function images() : HasMany
    {
        return $this->hasMany(UmkmImages::class, "umkm_id");
    }
}
