<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

/**
 * App\Models\LearningOutcome
 *
 * @property int $id
 * @property int $competency_level_id
 * @property int $learning_outcome_code
 * @property string $learning_outcome_english
 * @property string|null $learning_outcome_tamil
 * @property string|null $learning_outcome_tamil_unicode
 * @property string|null $learning_outcome_sinhala
 * @property string|null $learning_outcome_sinhala_unicode
 * @property string $content
 * @property int|null $required_periods
 * @property string|null $reference
 * @property string|null $quality_inputs
 * @property string $term
 * @property string|null $teaching_methodology
 * @property int|null $order_of_implementation
 * @property string $content_format
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\CompetencyLevel $competencyLevel
 */
class LearningOutcome extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'competency_level_id',
        'learning_outcome_code',
        'learning_outcome_english',
        'learning_outcome_tamil',
        'learning_outcome_tamil_unicode',
        'learning_outcome_sinhala',
        'learning_outcome_sinhala_unicode',
        'content',
        'required_periods',
        'reference',
        'quality_inputs',
        'term',
        'teaching_methodology',
        'order_of_implementation',
        'content_format',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'learning_outcome_code' => 'integer',
        'required_periods' => 'integer',
        'order_of_implementation' => 'integer',
    ];

    /**
     * Get the competency level that owns the learning outcome.
     */
    public function competencyLevel(): BelongsTo
    {
        return $this->belongsTo(CompetencyLevel::class);
    }

    /**
     * Scope a query to only include active learning outcomes.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive learning outcomes.
     */
    public function scopeInactive(Builder $query): void
    {
        $query->where('is_active', false);
    }

    /**
     * Scope a query to filter by competency level.
     */
    public function scopeByCompetencyLevel(Builder $query, $competencyLevelId): void
    {
        $query->where('competency_level_id', $competencyLevelId);
    }

    /**
     * Scope a query to filter by competency.
     */
    public function scopeByCompetency(Builder $query, $competencyId): void
    {
        $query->whereHas('competencyLevel', function ($q) use ($competencyId) {
            $q->where('competency_id', $competencyId);
        });
    }

    /**
     * Scope a query to filter by grade.
     */
    public function scopeByGrade(Builder $query, $gradeId): void
    {
        $query->whereHas('competencyLevel.competency.gradeSubject', function ($q) use ($gradeId) {
            $q->where('grade_id', $gradeId);
        });
    }

    /**
     * Scope a query to filter by subject.
     */
    public function scopeBySubject(Builder $query, $subjectId): void
    {
        $query->whereHas('competencyLevel.competency.gradeSubject', function ($q) use ($subjectId) {
            $q->where('subject_id', $subjectId);
        });
    }

    /**
     * Scope a query to filter by term.
     */
    public function scopeByTerm(Builder $query, string $term): void
    {
        $query->where('term', $term);
    }

    /**
     * Scope a query to filter by content format.
     */
    public function scopeByContentFormat(Builder $query, string $format): void
    {
        $query->where('content_format', $format);
    }

    /**
     * Scope a query to order by implementation order.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('order_of_implementation')
              ->orderBy('learning_outcome_code');
    }

    /**
     * Get the display name for the learning outcome.
     */
    public function getDisplayNameAttribute(): string
    {
        return "LO{$this->learning_outcome_code}: " . $this->learning_outcome_english;
    }

    /**
     * Get the full code including competency level info.
     */
    public function getFullCodeAttribute(): string
    {
        $competencyLevel = $this->competencyLevel;
        if ($competencyLevel) {
            return "{$competencyLevel->full_code}-LO{$this->learning_outcome_code}";
        }
        return "LO{$this->learning_outcome_code}";
    }

    /**
     * Check if learning outcome has mathematical content.
     */
    public function hasMathContent(): bool
    {
        return in_array($this->content_format, ['latex', 'mixed']);
    }

    /**
     * Get term display name.
     */
    public function getTermDisplayAttribute(): string
    {
        return match($this->term) {
            '1' => 'Term 1',
            '2' => 'Term 2',
            '3' => 'Term 3',
            'annual' => 'Annual',
            default => $this->term,
        };
    }

    /**
     * Get the priority level based on order of implementation.
     */
    public function getPriorityLevelAttribute(): string
    {
        if (!$this->order_of_implementation) {
            return 'Not Set';
        }

        return match(true) {
            $this->order_of_implementation <= 3 => 'High Priority',
            $this->order_of_implementation <= 6 => 'Medium Priority',
            default => 'Low Priority',
        };
    }

    /**
     * Check if this outcome requires teaching aids.
     */
    public function hasTeachingAids(): bool
    {
        return !empty($this->quality_inputs);
    }

    /**
     * Get teaching aids as array.
     */
    public function getTeachingAidsAttribute(): array
    {
        if (empty($this->quality_inputs)) {
            return [];
        }

        return array_filter(
            array_map('trim', explode(',', $this->quality_inputs))
        );
    }

    /**
     * Activate the learning outcome.
     */
    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }

    /**
     * Deactivate the learning outcome.
     */
    public function deactivate(): bool
    {
        return $this->update(['is_active' => false]);
    }

    /**
     * Toggle the active status.
     */
    public function toggleStatus(): bool
    {
        return $this->update(['is_active' => !$this->is_active]);
    }

    /**
     * Get the total teaching time including periods and methodology.
     */
    public function getTotalTeachingTimeAttribute(): string
    {
        $periods = $this->required_periods ?? 0;
        $methodology = $this->teaching_methodology ? ' (' . $this->teaching_methodology . ')' : '';

        return $periods . ' periods' . $methodology;
    }
}
