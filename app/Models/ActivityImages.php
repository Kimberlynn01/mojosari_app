<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityImages extends Model
{
    use HasFactory;

    protected $table = "activity_images";
    protected $guarded = ["id"];


    public function activity() : BelongsTo
    {
        return $this->belongsTo(Activities::class, "activity_id");
    }
}
