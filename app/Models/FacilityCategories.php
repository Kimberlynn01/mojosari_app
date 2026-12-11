<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FacilityCategories extends Model
{
    use HasFactory;


    protected $table = "facility_categories";
    protected $guarded = ["id"];

    public function facilities() : HasMany
    {
        return $this->hasMany(Facilities::class, "facility_category_id");
    }

}
