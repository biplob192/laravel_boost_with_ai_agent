<?php

namespace Modules\AcademicModule\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;

class Subject extends Model
{
    use BelongsToTenant, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'class_id',
        'tenant_id',
    ];

    /**
     * Get the class that owns the subject.
     */
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /**
     * Get the exam marks for the subject.
     */
    public function examMarks()
    {
        return $this->hasMany(ExamMark::class);
    }
}
