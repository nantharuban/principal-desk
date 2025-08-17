<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * App\Models\Subject
 *
 * @property int $id
 * @property string $subject_name
 * @property string|null $subject_short_name
 * @property string|null $subject_code
 * @property string|null $subject_name_tamil_unicode
 * @property string|null $subject_name_sinhala_unicode
 * @property bool $is_active
 * @property string|null $icon
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
class Subject extends Model
{
    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'subject_name',
        'subject_short_name',
        'subject_code',
        'subject_name_tamil_unicode',
        'subject_name_sinhala_unicode',
        'is_active',
        'icon',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    // ADD THIS RELATIONSHIP HERE:
    public function grades()
    {
        return $this->belongsToMany(Grade::class, 'grade_subjects')
            ->withPivot('is_active')
            ->withTimestamps();
    }

    /**
     * Future relationships (placeholders).
     */
    // ADD THIS SCOPE:
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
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
/**
 * Get competency levels through grade_subjects and competencies.
 */
public function competencyLevels(): HasManyThrough
{
    return $this->hasManyThrough(
        CompetencyLevel::class,
        Competency::class,
        'grade_subject_id',     // Foreign key on competencies
        'competency_id',        // Foreign key on competency_levels
        'id',                   // Local key on subjects (through grade_subjects)
        'id'                    // Local key on competencies
    );
}
/**
 * Get learning outcomes through the relationship chain.
 */
public function learningOutcomes()
{
    return LearningOutcome::whereHas('competencyLevel.competency.gradeSubject', function ($query) {
        $query->where('subject_id', $this->id);
    });
}




    // Example: If subjects belong to a department
    // public function department(): BelongsTo
    // {
    //     return $this->belongsTo(Department::class);
    // }

    // Example: If subjects have many lessons
    // public function lessons(): HasMany
    // {
    //     return $this->hasMany(Lesson::class);
    // }

    // Add more relationships as your schema evolves
}
