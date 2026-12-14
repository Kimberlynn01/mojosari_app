<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityImages extends Model
{
    use HasFactory;

    protected $table = "facility_images";
    protected $guarded = ["id"];

    public function facility() : BelongsTo
    {
        return $this->belongsTo(Facilities::class, "facility_id");
    }

}
