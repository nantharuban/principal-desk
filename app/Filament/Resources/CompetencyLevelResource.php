<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompetencyLevelResource\Pages;
use App\Models\CompetencyLevel;
use App\Models\Competency;
use App\Models\Grade;
use App\Models\Subject;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;

class CompetencyLevelResource extends Resource
{
    protected static ?string $model = CompetencyLevel::class;

    protected static ?string $navigationIcon = 'heroicon-o-bars-3-bottom-left';

    protected static ?string $navigationGroup = 'Curriculum Management';

    protected static ?int $navigationSort = 5;

    protected static ?string $recordTitleAttribute = 'competency_level_english';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Competency Level Details')
                    ->description('Define a competency level for a specific competency')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('competency_id')
                                    ->label('Competency')
                                    ->relationship('competency')
                                    ->getOptionLabelFromRecordUsing(fn ($record) =>
                                        $record->gradeSubject->grade->grade_name . ' - ' .
                                        $record->gradeSubject->subject->subject_name . ' - ' .
                                        'C' . $record->competency_code . ': ' . $record->competency_english
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->createOptionForm([
                                        Forms\Components\Select::make('grade_subject_id')
                                            ->label('Grade & Subject')
                                            ->relationship('gradeSubject')
                                            ->getOptionLabelFromRecordUsing(fn ($record) =>
                                                $record->grade->grade_name . ' - ' . $record->subject->subject_name
                                            )
                                            ->required(),
                                        Forms\Components\TextInput::make('competency_code')
                                            ->label('Competency Code')
                                            ->required()
                                            ->numeric(),
                                        Forms\Components\Textarea::make('competency_english')
                                            ->label('Competency (English)')
                                            ->required(),
                                    ]),

                                Forms\Components\TextInput::make('competency_level_code')
                                    ->label('Level Code')
                                    ->required()
                                    ->numeric()
                                    ->placeholder('1, 2, 3...')
                                    ->helperText('Unique code within the competency'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('period_allocated')
                                    ->label('Periods Allocated')
                                    ->numeric()
                                    ->placeholder('Number of teaching periods')
                                    ->helperText('How many periods for this level'),

                                Forms\Components\Select::make('content_format')
                                    ->label('Content Format')
                                    ->options([
                                        'plaintext' => 'Plain Text',
                                        'html' => 'HTML',
                                        'latex' => 'LaTeX (Mathematical)',
                                        'mixed' => 'Mixed (HTML + LaTeX)',
                                    ])
                                    ->default('plaintext')
                                    ->required()
                                    ->helperText('Choose format based on content type'),
                            ]),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active Status')
                            ->default(true)
                            ->helperText('Only active levels are visible to users'),
                    ]),

                Section::make('Level Content')
                    ->description('Enter level descriptions in multiple languages')
                    ->schema([
                        Forms\Components\Textarea::make('competency_level_english')
                            ->label('Level Description (English)')
                            ->required()
                            ->rows(3)
                            ->placeholder('Describe this competency level in English...'),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\Textarea::make('competency_level_tamil')
                                    ->label('Level Description (Tamil)')
                                    ->rows(3)
                                    ->placeholder('Tamil description (optional)...'),

                                Forms\Components\Textarea::make('competency_level_sinhala')
                                    ->label('Level Description (Sinhala)')
                                    ->rows(3)
                                    ->placeholder('Sinhala description (optional)...'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\Textarea::make('competency_level_tamil_unicode')
                                    ->label('Level Description (Tamil Unicode)')
                                    ->rows(3)
                                    ->placeholder('Tamil Unicode description (optional)...'),

                                Forms\Components\Textarea::make('competency_level_sinhala_unicode')
                                    ->label('Level Description (Sinhala Unicode)')
                                    ->rows(3)
                                    ->placeholder('Sinhala Unicode description (optional)...'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('competency_level_code')
                    ->label('Level Code')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('competency.gradeSubject.grade.grade_name')
                    ->label('Grade')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('competency.gradeSubject.subject.subject_name')
                    ->label('Subject')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('competency.competency_code')
                    ->label('Competency')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn ($state) => "C{$state}")
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('competency_level_english')
                    ->label('Level Description')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('period_allocated')
                    ->label('Periods')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('content_format')
                    ->label('Format')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'html' => 'warning',
                        'latex' => 'danger',
                        'mixed' => 'primary',
                        default => 'gray',
                    }),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('grade')
                    ->relationship('competency.gradeSubject.grade', 'grade_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('subject')
                    ->relationship('competency.gradeSubject.subject', 'subject_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('competency')
                    ->relationship('competency', 'competency_english')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('content_format')
                    ->options([
                        'plaintext' => 'Plain Text',
                        'html' => 'HTML',
                        'latex' => 'LaTeX',
                        'mixed' => 'Mixed',
                    ]),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Active Status')
                    ->boolean()
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only')
                    ->native(false),
            ])
            ->actions([
                 Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),

                    Tables\Actions\BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function ($records) {
                            $records->each->update(['is_active' => true]);
                        })
                        ->deselectRecordsAfterCompletion()
                        ->requiresConfirmation(),

                    Tables\Actions\BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(function ($records) {
                            $records->each->update(['is_active' => false]);
                        })
                        ->deselectRecordsAfterCompletion()
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('competency_level_code')
            ->striped();
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompetencyLevels::route('/'),
            'create' => Pages\CreateCompetencyLevel::route('/create'),
            'edit' => Pages\EditCompetencyLevel::route('/{record}/edit'),
             'bulk-entry' => Pages\BulkCompetencyLevelEntry::route('/bulk-entry'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}
