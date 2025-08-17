<?php

namespace App\Filament\Resources\LearningOutcomeResource\Pages;

use App\Filament\Resources\LearningOutcomeResource;
use Filament\Resources\Pages\Page;

class ImportLearningOutcomes extends Page
{
    protected static string $resource = LearningOutcomeResource::class;

    protected static string $view = 'filament.resources.learning-outcome-resource.pages.import-learning-outcomes';
}
