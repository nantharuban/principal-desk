<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SubjectResource\Pages;
use App\Filament\Resources\SubjectResource\RelationManagers;
use App\Models\Subject;
//use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;

//use Illuminate\Database\Eloquent\Builder;
//use Illuminate\Database\Eloquent\SoftDeletingScope;

class SubjectResource extends Resource
{
    protected static ?string $model = Subject::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Basic Info')
                    ->schema([
                        TextInput::make('subject_name')
                            ->label('Subject Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('subject_short_name')
                            ->label('Short Name')
                            ->maxLength(100),

                        TextInput::make('subject_code')
                            ->label('Subject Code')
                            ->maxLength(50),
                    ]),
                Section::make('Localization')
                    ->schema([
                        TextInput::make('subject_name_tamil_unicode')
                            ->label('Subject Name (Tamil)')
                            ->maxLength(255),

                        TextInput::make('subject_name_sinhala_unicode')
                            ->label('Subject Name (Sinhala)')
                            ->maxLength(255),
                    ]),
                Section::make('Status & Icon')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Active'),

                        FileUpload::make('icon')
                            ->label('Subject Icon')
                            ->image()
                            ->directory('subject-icons')
                            ->maxSize(1024), // 1MB
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('subject_name')->searchable()->sortable(),
                TextColumn::make('subject_code')->sortable(),
                IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListSubjects::route('/'),
            'create' => Pages\CreateSubject::route('/create'),
            'edit' => Pages\EditSubject::route('/{record}/edit'),
        ];
    }
}
