<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GradeSubjectResource\Pages;
use App\Models\GradeSubject;
use App\Models\Grade;
use App\Models\Subject;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Actions\BulkAction;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;

class GradeSubjectResource extends Resource
{
    protected static ?string $model = GradeSubject::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Grade Subjects';
    protected static ?string $modelLabel = 'Grade Subject Assignment';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('grade_id')
                    ->label('Grade')
                    ->relationship('grade', 'grade_name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Select::make('subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'subject_name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('grade.grade_name')
                    ->label('Grade')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('subject.subject_name')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('grade.grade_order')
                    ->label('Grade Order')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Assigned Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('grade.grade_order')
            ->filters([
                SelectFilter::make('grade_id')
                    ->label('Grade')
                    ->relationship('grade', 'grade_name'),

                SelectFilter::make('subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'subject_name'),

                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Bulk Activate
                    BulkAction::make('activate')
                        ->label('Activate Selected')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(function (Collection $records) {
                            $records->each->activate();

                            Notification::make()
                                ->title('Assignments Activated')
                                ->body($records->count() . ' grade-subject assignments have been activated.')
                                ->success()
                                ->send();
                        }),

                    // Bulk Deactivate
                    BulkAction::make('deactivate')
                        ->label('Deactivate Selected')
                        ->icon('heroicon-o-x-circle')
                        ->color('warning')
                        ->action(function (Collection $records) {
                            $records->each->deactivate();

                            Notification::make()
                                ->title('Assignments Deactivated')
                                ->body($records->count() . ' grade-subject assignments have been deactivated.')
                                ->warning()
                                ->send();
                        }),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                // Bulk Assignment Action
                Tables\Actions\Action::make('bulk_assign')
                    ->label('Bulk Assign Subjects')
                    ->icon('heroicon-o-plus-circle')
                    ->color('primary')
                    ->form([
                        Select::make('grade_ids')
                            ->label('Select Grades')
                            ->multiple()
                            ->options(Grade::active()->orderBy('grade_order')->pluck('grade_name', 'id'))
                            ->searchable()
                            ->required(),

                        Select::make('subject_ids')
                            ->label('Select Subjects')
                            ->multiple()
                            ->options(Subject::active()->orderBy('subject_name')->pluck('subject_name', 'id'))
                            ->searchable()
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Active Status')
                            ->default(true),
                    ])
                    ->action(function (array $data) {
                        $created = 0;
                        $existing = 0;

                        foreach ($data['grade_ids'] as $gradeId) {
                            foreach ($data['subject_ids'] as $subjectId) {
                                $exists = GradeSubject::where('grade_id', $gradeId)
                                    ->where('subject_id', $subjectId)
                                    ->exists();

                                if (!$exists) {
                                    GradeSubject::create([
                                        'grade_id' => $gradeId,
                                        'subject_id' => $subjectId,
                                        'is_active' => $data['is_active'],
                                    ]);
                                    $created++;
                                } else {
                                    $existing++;
                                }
                            }
                        }

                        if ($created > 0) {
                            Notification::make()
                                ->title('Bulk Assignment Successful')
                                ->body("Created {$created} new assignments. {$existing} combinations already existed.")
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('No New Assignments')
                                ->body('All selected grade-subject combinations already exist.')
                                ->warning()
                                ->send();
                        }
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGradeSubjects::route('/'),
           // 'create' => Pages\CreateGradeSubject::route('/create'),
           // 'edit' => Pages\EditGradeSubject::route('/{record}/edit'),
        ];
    }
}
