<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ add this
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_number',
        'first_name',
        'last_name',
        'dob',
        'gender',
        'photo',
    ];

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'student_subjs')
                    ->withPivot('grade')
                    ->withTimestamps();
    }
}


