<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LearningOutcomeResource\Pages;
use App\Models\LearningOutcome;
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
use Filament\Actions;

class LearningOutcomeResource extends Resource
{
    protected static ?string $model = LearningOutcome::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';

    protected static ?string $navigationGroup = 'Curriculum Management';

    protected static ?int $navigationSort = 6;

    protected static ?string $recordTitleAttribute = 'learning_outcome_english';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Learning Outcome Details')
                    ->description('Define a learning outcome for a specific competency level')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('competency_level_id')
                                    ->label('Competency Level')
                                    ->relationship('competencyLevel')
                                    ->getOptionLabelFromRecordUsing(fn ($record) =>
                                        $record->competency->gradeSubject->grade->grade_name . ' - ' .
                                        $record->competency->gradeSubject->subject->subject_name . ' - ' .
                                        'C' . $record->competency->competency_code . ' - ' .
                                        'L' . $record->competency_level_code . ': ' . $record->competency_level_english
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->createOptionForm([
                                        Forms\Components\Select::make('competency_id')
                                            ->label('Competency')
                                            ->relationship('competency')
                                            ->getOptionLabelFromRecordUsing(fn ($record) =>
                                                $record->gradeSubject->grade->grade_name . ' - ' .
                                                $record->gradeSubject->subject->subject_name . ' - ' .
                                                'C' . $record->competency_code . ': ' . $record->competency_english
                                            )
                                            ->required(),
                                        Forms\Components\TextInput::make('competency_level_code')
                                            ->label('Level Code')
                                            ->required()
                                            ->numeric(),
                                        Forms\Components\Textarea::make('competency_level_english')
                                            ->label('Level (English)')
                                            ->required(),
                                    ]),

                                Forms\Components\TextInput::make('learning_outcome_code')
                                    ->label('Outcome Code')
                                    ->required()
                                    ->numeric()
                                    ->placeholder('1001, 1002, 1003...')
                                    ->helperText('Unique code within the competency level'),
                            ]),

                        Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('required_periods')
                                    ->label('Required Periods')
                                    ->numeric()
                                    ->placeholder('Number of periods')
                                    ->helperText('Teaching periods needed'),

                                Forms\Components\Select::make('term')
                                    ->label('Term')
                                    ->options([
                                        '1' => 'Term 1',
                                        '2' => 'Term 2',
                                        '3' => 'Term 3',
                                        'annual' => 'Annual',
                                    ])
                                    ->default('1')
                                    ->required()
                                    ->helperText('When to teach this outcome'),

                                Forms\Components\TextInput::make('order_of_implementation')
                                    ->label('Implementation Order')
                                    ->numeric()
                                    ->placeholder('1, 2, 3...')
                                    ->helperText('Teaching sequence order'),
                            ]),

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

                        Forms\Components\Toggle::make('is_active')
                            ->label('Active Status')
                            ->default(true)
                            ->helperText('Only active outcomes are visible to users'),
                    ]),

                Section::make('Learning Outcome Content')
                    ->description('Enter outcome descriptions in multiple languages')
                    ->schema([
                        Forms\Components\Textarea::make('learning_outcome_english')
                            ->label('Learning Outcome (English)')
                            ->required()
                            ->rows(3)
                            ->placeholder('Describe the learning outcome in English...'),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\Textarea::make('learning_outcome_tamil')
                                    ->label('Learning Outcome (Tamil)')
                                    ->rows(3)
                                    ->placeholder('Tamil description (optional)...'),

                                Forms\Components\Textarea::make('learning_outcome_sinhala')
                                    ->label('Learning Outcome (Sinhala)')
                                    ->rows(3)
                                    ->placeholder('Sinhala description (optional)...'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\Textarea::make('learning_outcome_tamil_unicode')
                                    ->label('Learning Outcome (Tamil Unicode)')
                                    ->rows(3)
                                    ->placeholder('Tamil Unicode description (optional)...'),

                                Forms\Components\Textarea::make('learning_outcome_sinhala_unicode')
                                    ->label('Learning Outcome (Sinhala Unicode)')
                                    ->rows(3)
                                    ->placeholder('Sinhala Unicode description (optional)...'),
                            ]),

                        Forms\Components\Textarea::make('content')
                            ->label('Detailed Content')
                            ->required()
                            ->rows(4)
                            ->placeholder('Detailed content and explanation of the learning outcome...')
                            ->helperText('Comprehensive description of what students will learn'),
                    ]),

                Section::make('Academic Planning')
                    ->description('Teaching methodology and resources')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Textarea::make('teaching_methodology')
                                    ->label('Teaching Methodology')
                                    ->rows(3)
                                    ->placeholder('Describe the recommended teaching approach...')
                                    ->helperText('How should this outcome be taught?'),

                                Forms\Components\Textarea::make('quality_inputs')
                                    ->label('Teaching Aids / Quality Inputs')
                                    ->rows(3)
                                    ->placeholder('List required teaching aids, materials, equipment...')
                                    ->helperText('Resources needed for effective teaching'),
                            ]),

                        Forms\Components\Textarea::make('reference')
                            ->label('References')
                            ->rows(2)
                            ->placeholder('Textbooks, resources, standards references...')
                            ->helperText('Academic references and source materials'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('learning_outcome_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('competencyLevel.competency.gradeSubject.grade.grade_name')
                    ->label('Grade')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('competencyLevel.competency.gradeSubject.subject.subject_name')
                    ->label('Subject')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('competencyLevel.competency.competency_code')
                    ->label('Competency')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn ($state) => "C{$state}")
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('competencyLevel.competency_level_code')
                    ->label('Level')
                    ->sortable()
                    ->searchable()
                    ->formatStateUsing(fn ($state) => "L{$state}")
                    ->badge()
                    ->color('purple'),

                Tables\Columns\TextColumn::make('learning_outcome_english')
                    ->label('Learning Outcome')
                    ->searchable()
                    ->limit(40)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 40 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('required_periods')
                    ->label('Periods')
                    ->sortable()
                    ->alignCenter()
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('term')
                    ->label('Term')
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        '1' => 'Term 1',
                        '2' => 'Term 2',
                        '3' => 'Term 3',
                        'annual' => 'Annual',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        '1' => 'success',
                        '2' => 'warning',
                        '3' => 'danger',
                        'annual' => 'primary',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('order_of_implementation')
                    ->label('Order')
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
                    ->relationship('competencyLevel.competency.gradeSubject.grade', 'grade_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('subject')
                    ->relationship('competencyLevel.competency.gradeSubject.subject', 'subject_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('competency')
                    ->relationship('competencyLevel.competency', 'competency_english')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('competency_level')
                    ->relationship('competencyLevel', 'competency_level_english')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('term')
                    ->options([
                        '1' => 'Term 1',
                        '2' => 'Term 2',
                        '3' => 'Term 3',
                        'annual' => 'Annual',
                    ]),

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

                    Tables\Actions\BulkAction::make('set_term')
                        ->label('Set Term')
                        ->icon('heroicon-o-calendar')
                        ->color('warning')
                        ->form([
                            Forms\Components\Select::make('term')
                                ->label('Term')
                                ->options([
                                    '1' => 'Term 1',
                                    '2' => 'Term 2',
                                    '3' => 'Term 3',
                                    'annual' => 'Annual',
                                ])
                                ->required(),
                        ])
                        ->action(function (array $data, $records) {
                            $records->each->update(['term' => $data['term']]);
                        })
                        ->deselectRecordsAfterCompletion()
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('order_of_implementation')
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
            'index' => Pages\ListLearningOutcomes::route('/'),
            'create' => Pages\CreateLearningOutcome::route('/create'),
            'view' => Pages\ViewLearningOutcome::route('/{record}'),
            'edit' => Pages\EditLearningOutcome::route('/{record}/edit'),
            'bulk-entry' => Pages\BulkLearningOutcomeEntry::route('/bulk-entry'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

}
