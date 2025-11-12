<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalendarDate extends Model
{
    use HasFactory;
    protected $fillable = ['calendar_mark_id'];
    public function calendarMark()
    {
        return $this->belongsTo(CalendarMark::class);
    }
}
