<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $table = 'enrollments';
    protected $primaryKey = 'id';
    protected $fillable = ['enroll_no','batche_id','join_date','fee'];
    use HasFactory;

    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollment_student', 'enrollment_id', 'student_id');
    }


    public function batche()
    {
        return $this->belongsTo(Batche::class);
    }

    public function fee()
    {
        return $this->fee. " DH ";    
    }
}
