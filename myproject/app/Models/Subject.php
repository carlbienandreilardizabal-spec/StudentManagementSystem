<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = ['name','code','course_id'];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_subjs')->withPivot('grade')->withTimestamps();
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
