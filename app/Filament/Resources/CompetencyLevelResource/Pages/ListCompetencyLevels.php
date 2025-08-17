<?php

namespace App\Filament\Resources\CompetencyLevelResource\Pages;

use App\Filament\Resources\CompetencyLevelResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCompetencyLevels extends ListRecords
{
    protected static string $resource = CompetencyLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
             Actions\Action::make('bulkEntry')
                ->label('Bulk Entry')
                ->icon('heroicon-o-plus-circle')
                ->color('success')
                ->url(fn () => CompetencyLevelResource::getUrl('bulk-entry'))
                ->tooltip('Add multiple competency levels at once'),
        ];
    }
}
