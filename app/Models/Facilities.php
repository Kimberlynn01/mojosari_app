<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facilities extends Model
{
    use HasFactory;

    protected $table = "facilities";
    protected $fillable = [
        "facility_category_id",
        "name",
        "description",
        "address",
        "maps_url",
    ];


    public function category() : BelongsTo
    {
        return $this->belongsTo(FacilityCategories::class, "facility_category_id");
    }

    public function images() : HasMany
    {
        return $this->hasMany(FacilityImages::class, "facility_id");
    }
}
