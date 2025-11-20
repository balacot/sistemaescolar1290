<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    // Gracias al unguard() en AppServiceProvider, no necesitamos $fillable aquí.
    
    public function periods()
    {
        return $this->hasMany(Period::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}