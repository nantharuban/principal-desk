<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Competency
 *
 * @property int $id
 * @property int $grade_subject_id
 * @property int $competency_code
 * @property string $competency_english
 * @property string|null $competency_tamil
 * @property string|null $competency_tamil_unicode
 * @property string|null $competency_sinhala
 * @property string|null $competency_sinhala_unicode
 * @property string $content_format
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\GradeSubject $gradeSubject
 */
class Competency extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'grade_subject_id',
        'competency_code',
        'competency_english',
        'competency_tamil',
        'competency_tamil_unicode',
        'competency_sinhala',
        'competency_sinhala_unicode',
        'content_format',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'competency_code' => 'integer',
    ];

    /**
     * Get the grade subject that owns the competency.
     */
    public function gradeSubject(): BelongsTo
    {
        return $this->belongsTo(GradeSubject::class);
    }

    /**
 * Get the competency levels for the competency.
 */
public function competencyLevels(): HasMany
{
    return $this->hasMany(CompetencyLevel::class);
}

/**
 * Get the active competency levels for the competency.
 */
public function activeCompetencyLevels(): HasMany
{
    return $this->hasMany(CompetencyLevel::class)->where('is_active', true);
}

/**
 * Get learning outcomes through competency levels.
 */
public function learningOutcomes()
{
    return $this->hasManyThrough(
        LearningOutcome::class,
        CompetencyLevel::class,
        'competency_id',        // Foreign key on competency_levels table
        'competency_level_id',  // Foreign key on learning_outcomes table
        'id',                   // Local key on competencies table
        'id'                    // Local key on competency_levels table
    );
}


}
