<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }
}