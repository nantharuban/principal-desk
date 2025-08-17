<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * App\Models\Grade
 *
 * @property int $id
 * @property string $grade_code
 * @property string $grade_name
 * @property int $grade_order
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Subject[] $subjects
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Competency[] $competencies
 */
class Grade extends Model
{
    protected $fillable = [
        'grade_code',
        'grade_name',
        'grade_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'grade_order' => 'integer',
    ];

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'grade_subjects')
            ->withPivot('is_active')
            ->withTimestamps();
    }

     // ADD THESE SCOPES:
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('grade_order');
    }
    // Add this method to access competencies through grade_subjects
public function competencies()
{
    return $this->hasManyThrough(
        Competency::class,
        GradeSubject::class,
        'grade_id',       // Foreign key on grade_subjects table
        'grade_subject_id', // Foreign key on competencies table
        'id',             // Local key on grades table
        'id'              // Local key on grade_subjects table
    );
}
public function competencyLevels(): HasManyThrough
{
    return $this->hasManyThrough(
        CompetencyLevel::class,
        Competency::class,
        'grade_subject_id',     // Foreign key on competencies
        'competency_id',        // Foreign key on competency_levels
        'id',                   // Local key on grades (through grade_subjects)
        'id'                    // Local key on competencies
    );
}
/**
 * Get learning outcomes through the relationship chain.
 */
public function learningOutcomes()
{
    return LearningOutcome::whereHas('competencyLevel.competency.gradeSubject', function ($query) {
        $query->where('grade_id', $this->id);
    });
}

}
