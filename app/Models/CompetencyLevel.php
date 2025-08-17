<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\CompetencyLevel
 *
/**
 * App\Models\CompetencyLevel
 *
 * @property int $id
 * @property int $competency_id
 * @property int $competency_level_code
 * @property int|null $period_allocated
 * @property string $competency_level_english
 * @property string|null $competency_level_tamil
 * @property string|null $competency_level_tamil_unicode
 * @property string|null $competency_level_sinhala
 * @property string|null $competency_level_sinhala_unicode
 * @property string $content_format
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Competency $competency
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\LearningOutcome[] $learningOutcomes
 */
class CompetencyLevel extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'competency_id',
        'competency_level_code',
        'period_allocated',
        'competency_level_english',
        'competency_level_tamil',
        'competency_level_tamil_unicode',
        'competency_level_sinhala',
        'competency_level_sinhala_unicode',
        'content_format',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'competency_level_code' => 'integer',
        'period_allocated' => 'integer',
    ];

    /**
     * Get the competency that owns the competency level.
     */
    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class);
    }

    /**
     * Scope a query to only include active competency levels.
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /**
     * Scope a query to only include inactive competency levels.
     */
    public function scopeInactive(Builder $query): void
    {
        $query->where('is_active', false);
    }

    /**
     * Scope a query to filter by competency.
     */
    public function scopeByCompetency(Builder $query, $competencyId): void
    {
        $query->where('competency_id', $competencyId);
    }

    /**
     * Scope a query to filter by grade.
     */
    public function scopeByGrade(Builder $query, $gradeId): void
    {
        $query->whereHas('competency.gradeSubject', function ($q) use ($gradeId) {
            $q->where('grade_id', $gradeId);
        });
    }

    /**
     * Scope a query to filter by subject.
     */
    public function scopeBySubject(Builder $query, $subjectId): void
    {
        $query->whereHas('competency.gradeSubject', function ($q) use ($subjectId) {
            $q->where('subject_id', $subjectId);
        });
    }

    /**
     * Scope a query to filter by content format.
     */
    public function scopeByContentFormat(Builder $query, string $format): void
    {
        $query->where('content_format', $format);
    }

    /**
     * Scope a query to order by level code.
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('competency_level_code');
    }

    /**
     * Get the display name for the competency level.
     */
    public function getDisplayNameAttribute(): string
    {
        return "Level {$this->competency_level_code}: " . $this->competency_level_english;
    }

    /**
     * Get the full code including competency info.
     */
    public function getFullCodeAttribute(): string
    {
        $competency = $this->competency;
        if ($competency) {
            return "{$competency->full_code}-L{$this->competency_level_code}";
        }
        return "L{$this->competency_level_code}";
    }

    /**
     * Check if competency level has mathematical content.
     */
    public function hasMathContent(): bool
    {
        return in_array($this->content_format, ['latex', 'mixed']);
    }

    /**
     * Get learning outcomes count.
     */
    public function getOutcomesCountAttribute(): int
    {
        // Will be implemented when LearningOutcome model is created
        return 0;
    }

    /**
     * Get active learning outcomes count.
     */
    public function getActiveOutcomesCountAttribute(): int
    {
        // Will be implemented when LearningOutcome model is created
        return 0;
    }

    /**
     * Get total periods required.
     */
    public function getTotalPeriodsAttribute(): int
    {
        return $this->period_allocated ?? 0;
    }

    /**
     * Activate the competency level.
     */
    public function activate(): bool
    {
        return $this->update(['is_active' => true]);
    }

    /**
     * Deactivate the competency level.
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
     * Get the learning outcomes for the competency level.
     */
    public function learningOutcomes(): HasMany
    {
        return $this->hasMany(LearningOutcome::class);
    }

    /**
     * Get the active learning outcomes for the competency level.
     */
    public function activeLearningOutcomes(): HasMany
    {
        return $this->hasMany(LearningOutcome::class)->where('is_active', true);
    }

    /**
     * Get the ordered learning outcomes for the competency level.
     */
    public function orderedLearningOutcomes(): HasMany
    {
        return $this->hasMany(LearningOutcome::class)
            ->orderBy('order_of_implementation')
            ->orderBy('learning_outcome_code');
    }
}
