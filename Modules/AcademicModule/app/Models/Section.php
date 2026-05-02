<?php

namespace Modules\AcademicModule\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Stancl\Tenancy\Database\Concerns\BelongsToTenant;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

class Section extends Model
{
    use BelongsToTenant, CentralConnection, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'class_id',
        'capacity',
        'room_number',
        'tenant_id',
    ];

    /**
     * Get the class that owns the section.
     */
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /**
     * Get the enrollments for the section.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
