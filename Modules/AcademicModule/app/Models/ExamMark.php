<?php

namespace Modules\AcademicModule\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

class ExamMark extends Model
{
    use BelongsToTenant, CentralConnection, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'exam_marks';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'enrollment_id',
        'subject_id',
        'exam_type',
        'marks_obtained',
        'total_marks',
        'remarks',
        'tenant_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'marks_obtained' => 'decimal:2',
            'total_marks' => 'decimal:2',
        ];
    }

    /**
     * Get the enrollment that owns the exam mark.
     */
    public function enrollment()
    {
        return $this->belongsTo(Enrollment::class);
    }

    /**
     * Get the subject that owns the exam mark.
     */
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Calculate the percentage of marks obtained.
     */
    public function getPercentageAttribute(): float
    {
        if ($this->total_marks == 0) {
            return 0;
        }

        return ($this->marks_obtained / $this->total_marks) * 100;
    }

    /**
     * Determine if the student passed based on a passing percentage.
     */
    public function isPassed(float $passingPercentage = 40): bool
    {
        return $this->percentage >= $passingPercentage;
    }
}
