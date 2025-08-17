<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompetencyResource\Pages;
use App\Models\Competency;
use App\Models\GradeSubject;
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

class CompetencyResource extends Resource
{
    protected static ?string $model = Competency::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'Curriculum Management';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'competency_english';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Competency Details')
                    ->description('Define the competency for a specific grade-subject combination')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Forms\Components\Select::make('grade_subject_id')
                                    ->label('Grade & Subject')
                                    ->relationship('gradeSubject')
                                    ->getOptionLabelFromRecordUsing(fn ($record) =>
                                        $record->grade->grade_name . ' - ' . $record->subject->subject_name
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->createOptionForm([
                                        Forms\Components\Select::make('grade_id')
                                            ->label('Grade')
                                            ->relationship('grade', 'grade_name')
                                            ->required(),
                                        Forms\Components\Select::make('subject_id')
                                            ->label('Subject')
                                            ->relationship('subject', 'subject_name')
                                            ->required(),
                                    ]),

                                Forms\Components\TextInput::make('competency_code')
                                    ->label('Competency Code')
                                    ->required()
                                    ->numeric()
                                    ->placeholder('e.g., 101, 102, 103...')
                                    ->helperText('Unique code within the grade-subject'),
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
                            ->helperText('Only active competencies are visible to users'),
                    ]),

                Section::make('Competency Content')
                    ->description('Enter competency descriptions in multiple languages')
                    ->schema([
                        Forms\Components\Textarea::make('competency_english')
                            ->label('Competency (English)')
                            ->required()
                            ->rows(3)
                            ->placeholder('Describe the competency in English...'),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\Textarea::make('competency_tamil')
                                    ->label('Competency (Tamil)')
                                    ->rows(3)
                                    ->placeholder('Tamil description (optional)...'),

                                Forms\Components\Textarea::make('competency_sinhala')
                                    ->label('Competency (Sinhala)')
                                    ->rows(3)
                                    ->placeholder('Sinhala description (optional)...'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Forms\Components\Textarea::make('competency_tamil_unicode')
                                    ->label('Competency (Tamil Unicode)')
                                    ->rows(3)
                                    ->placeholder('Tamil Unicode description (optional)...'),

                                Forms\Components\Textarea::make('competency_sinhala_unicode')
                                    ->label('Competency (Sinhala Unicode)')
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
                Tables\Columns\TextColumn::make('competency_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('gradeSubject.grade.grade_name')
                    ->label('Grade')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('gradeSubject.subject.subject_name')
                    ->label('Subject')
                    ->sortable()
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('competency_english')
                    ->label('Competency')
                    ->searchable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),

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
                    ->relationship('gradeSubject.grade', 'grade_name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('subject')
                    ->relationship('gradeSubject.subject', 'subject_name')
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
            ->defaultSort('competency_code')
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
            'index' => Pages\ListCompetencies::route('/'),
            'create' => Pages\CreateCompetency::route('/create'),
          //  'view' => Pages\ViewCompetency::route('/{record}'),
            'edit' => Pages\EditCompetency::route('/{record}/edit'),
            'bulk-entry' => Pages\BulkCompetencyEntry::route('/bulk-entry')
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getHeaderActions(): array
    {
        return [
           ////
        ];
    }
}
