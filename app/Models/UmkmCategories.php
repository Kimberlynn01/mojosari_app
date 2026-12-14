<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UmkmCategories extends Model
{
    use HasFactory;

    protected $table = "umkm_categories";
    protected $guarded = ["id"];
}
