<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activities extends Model
{
    use HasFactory;


    protected $table = "activities";
    protected $fillable = [
        "activity_category_id",
        "name",
        "description",
        "instagram_url",
    ];


    public function category() : BelongsTo
    {
        return $this->belongsTo(ActivityCategories::class, "activity_category_id");
    }

    public function images() : HasMany
    {
        return $this->hasMany(ActivityImages::class, "activity_id");
    }
}
