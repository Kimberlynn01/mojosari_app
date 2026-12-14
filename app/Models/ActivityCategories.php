<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ActivityCategories extends Model
{
    use HasFactory;

    protected $table = "activity_categories";
    protected $guarded = ["id"];

    public function activities() : HasMany
    {
        return $this->hasMany(Activities::class, "activity_category_id");
    }
}
