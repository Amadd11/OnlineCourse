<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseSection extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'course_id',
        'name',
        'position',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function sectionContents()
    {
        return $this->hasMany(SectionContent::class, 'course_section_id');
    }
}
