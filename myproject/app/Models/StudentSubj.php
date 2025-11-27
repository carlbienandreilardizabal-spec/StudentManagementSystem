<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSubj extends Model
{
    use HasFactory;

    protected $table = 'student_subjs';

    protected $fillable = ['student_id','subject_id','grade'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}

