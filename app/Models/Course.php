<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['title', 'description', 'teacher', 'published'];

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }
    
    public function students()
    {
        return $this->belongsToMany(Student::class);
    }
}
