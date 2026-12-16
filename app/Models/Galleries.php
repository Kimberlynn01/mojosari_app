<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Galleries extends Model
{
    use HasFactory;

    protected $table = "galleries";
    protected $guarded = ["id"];

    protected $casts = [
        'event_date' => 'date',
    ];

    protected $appends = [
        'formatted_event_date',
    ];

    protected function formattedEventDate(): Attribute
    {
        return Attribute::get(function () {
            if (!$this->event_date) {
                return '-';
            }

            return Carbon::parse($this->event_date)
                ->locale('id')
                ->translatedFormat('l, d F Y');
        });
    }
}
