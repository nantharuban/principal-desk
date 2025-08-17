<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * App\Models\GradeSubject
 *
* @property int $id
 * @property int $grade_id
 * @property int $subject_id
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Grade $grade
 * @property-read \App\Models\Subject $subject
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Competency[] $competencies
 */
class GradeSubject extends Pivot
{
    protected $table = 'grade_subjects';

    protected $fillable = [
        'grade_id',
        'subject_id',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Business logic methods
    public function activate()
    {
        $this->update(['is_active' => true]);
    }

    public function deactivate()
    {
        $this->update(['is_active' => false]);
    }
    // Add this method to your existing GradeSubject model:
    public function competencies()
    {
        return $this->hasMany(Competency::class);
    }
    /**
 * Get competency levels through competencies.
 */
/**
 * Get competency levels for this grade-subject combination.
 */
public function competencyLevels()
{
    return CompetencyLevel::whereHas('competency', function ($query) {
        $query->where('grade_subject_id', $this->id);
    });
}

/**
 * Get competency levels through competencies relationship.
 */
public function getAllCompetencyLevels()
{
    return $this->competencies()->with('competencyLevels')->get()
                ->pluck('competencyLevels')->flatten();
}
/**
 * Get learning outcomes for this grade-subject combination.
 */
public function learningOutcomes()
{
    return LearningOutcome::whereHas('competencyLevel.competency', function ($query) {
        $query->where('grade_subject_id', $this->id);
    });
}

}
