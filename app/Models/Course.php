<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'thumbnail',
        'about',
        'is_popular',
        'category_id',
    ];

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function benefits()
    {
        return $this->hasMany(CourseBenefit::class, 'course_id');
    }

    public function courseSections()
    {
        return $this->hasMany(CourseSection::class, 'course_id');
    }

    public function courseStudents()
    {
        return $this->hasMany(CourseStudent::class, 'course_id');
    }

    public function courseMentors()
    {
        return $this->hasMany(CourseMentor::class, 'course_id');
    }

    public function getContentCountAttribute()
    {
        return $this->courseSections->sum(function ($section) {
            return $section->sectionContents()->count();
        });
    }
}
