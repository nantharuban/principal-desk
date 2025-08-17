<?php

namespace App\Filament\Resources\CompetencyLevelResource\Pages;

use App\Filament\Resources\CompetencyLevelResource;
use App\Models\CompetencyLevel;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Competency;
use Filament\Actions\Action;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BulkCompetencyLevelEntry extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = CompetencyLevelResource::class;

    protected static string $view = 'filament.resources.competency-level-resource.pages.bulk-competency-level-entry';

    protected static ?string $title = 'Bulk Competency Level Entry';

    protected static ?string $navigationLabel = 'Bulk Entry';

    public ?array $data = [];
    public ?array $csvData = [];
    public ?array $validationErrors = [];

    public function mount(): void
    {
        $this->form->fill([
            'grade_id' => null,
            'subject_id' => null,
            'competency_id' => null,
            'csv_file' => null,
        ]);

        $this->csvData = [];
        $this->validationErrors = [];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Grade, Subject & Competency Selection')
                    ->description('Choose the grade, subject, and competency for all levels')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                Select::make('grade_id')
                                    ->label('Grade')
                                    ->options(Grade::active()->ordered()->pluck('grade_name', 'id'))
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function (callable $set) {
                                        $set('subject_id', null);
                                        $set('competency_id', null);
                                    })
                                    ->searchable(),

                                Select::make('subject_id')
                                    ->label('Subject')
                                    ->options(function (callable $get) {
                                        $gradeId = $get('grade_id');
                                        if (!$gradeId) {
                                            return [];
                                        }
                                        return Subject::whereHas('grades', function ($query) use ($gradeId) {
                                            $query->where('grade_id', $gradeId)
                                                  ->where('grade_subjects.is_active', true);
                                        })->pluck('subject_name', 'id');
                                    })
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn (callable $set) => $set('competency_id', null))
                                    ->searchable()
                                    ->disabled(fn (callable $get) => !$get('grade_id'))
                                    ->helperText('Select grade first'),

                                Select::make('competency_id')
                                    ->label('Competency')
                                    ->options(function (callable $get) {
                                        $gradeId = $get('grade_id');
                                        $subjectId = $get('subject_id');

                                        if (!$gradeId || !$subjectId) {
                                            return [];
                                        }

                                        return Competency::whereHas('gradeSubject', function ($query) use ($gradeId, $subjectId) {
                                            $query->where('grade_id', $gradeId)
                                                  ->where('subject_id', $subjectId)
                                                  ->where('is_active', true);
                                        })
                                        ->where('is_active', true)
                                        ->get()
                                        ->mapWithKeys(function ($competency) {
                                            return [
                                                $competency->id => 'C' . $competency->competency_code . ': ' . $competency->competency_english
                                            ];
                                        });
                                    })
                                    ->required()
                                    ->searchable()
                                    ->disabled(fn (callable $get) => !$get('grade_id') || !$get('subject_id'))
                                    ->helperText('Select grade and subject first'),
                            ]),
                    ]),

                Section::make('CSV Upload')
                    ->description('Upload a CSV file with competency level data')
                    ->schema([
                        \Filament\Forms\Components\FileUpload::make('csv_file')
                            ->label('CSV File')
                            ->acceptedFileTypes(['text/csv', '.csv'])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (callable $set, $state) {
                                if ($state) {
                                    $this->processCsvFile($state);
                                }
                            })
                            ->helperText('Upload a CSV file with competency level data'),

                        \Filament\Forms\Components\Placeholder::make('csv_format')
                            ->label('Expected CSV Format')
                            ->content('Code,English,Tamil,Tamil_Unicode,Sinhala,Sinhala_Unicode,Periods')
                            ->extraAttributes(['class' => 'text-sm font-mono bg-gray-100 p-2 rounded']),

                        \Filament\Forms\Components\Actions::make([
                            \Filament\Forms\Components\Actions\Action::make('process_csv')
                                ->label('Process CSV Manually')
                                ->icon('heroicon-o-arrow-path')
                                ->action(function () {
                                    $data = $this->form->getState();
                                    if ($data['csv_file']) {
                                        $this->processCsvFile($data['csv_file']);
                                        Notification::make()
                                            ->title('CSV Processed')
                                            ->body('CSV file has been processed. Check preview below.')
                                            ->success()
                                            ->send();
                                    }
                                })
                                ->visible(fn (callable $get) => !empty($get('csv_file'))),
                        ]),
                    ]),

                Section::make('CSV Preview')
                    ->description('Preview and validate uploaded data')
                    ->schema([
                        \Filament\Forms\Components\Placeholder::make('csv_preview')
                            ->label('Data Preview')
                            ->content(function () {
                                return $this->getCsvPreview();
                            })
                            ->visible(fn () => !empty($this->csvData)),

                        \Filament\Forms\Components\Placeholder::make('validation_errors')
                            ->label('Validation Errors')
                            ->content(function () {
                                return $this->getValidationErrors();
                            })
                            ->visible(fn () => !empty($this->validationErrors))
                            ->extraAttributes(['class' => 'text-red-600']),
                    ])
                    ->visible(fn () => !empty($this->csvData) || !empty($this->validationErrors)),
            ])
            ->statePath('data');
    }

    public function processCsvFile($filePath): void
    {
        Log::info('processCsvFile called with: ' . $filePath);

        try {
            $path = storage_path('app/public/' . $filePath);

            Log::info('Looking for file at: ' . $path);
            Log::info('File exists: ' . (file_exists($path) ? 'YES' : 'NO'));

            if (!file_exists($path)) {
                $this->csvData = [];
                $this->validationErrors = ['File not found at: ' . $path];
                Log::error('File not found: ' . $path);
                return;
            }

            $csvContent = file_get_contents($path);
            Log::info('CSV content length: ' . strlen($csvContent));

            $lines = str_getcsv($csvContent, "\n");
            Log::info('CSV lines count: ' . count($lines));

            if (empty($lines)) {
                $this->csvData = [];
                $this->validationErrors = ['Empty CSV file'];
                return;
            }

            // Parse header
            $header = str_getcsv($lines[0]);
            Log::info('CSV header: ' . json_encode($header));

            // Parse data rows
            $data = [];
            for ($i = 1; $i < count($lines); $i++) {
                if (trim($lines[$i]) === '') continue;

                $row = str_getcsv($lines[$i]);
                $rowData = [];

                for ($j = 0; $j < count($header); $j++) {
                    $rowData[$header[$j]] = $row[$j] ?? '';
                }

                $data[] = $rowData;
            }

            $this->csvData = $data;
            Log::info('Parsed CSV data count: ' . count($this->csvData));

            $this->validateCsvData();

            Log::info('Validation errors count: ' . count($this->validationErrors));

        } catch (\Exception $e) {
            $this->csvData = [];
            $this->validationErrors = ['Error processing CSV: ' . $e->getMessage()];
            Log::error('CSV processing error: ' . $e->getMessage());
        }
    }

    public function validateCsvData(): void
    {
        $this->validationErrors = [];

        if (empty($this->csvData)) {
            $this->validationErrors[] = 'No data found in CSV';
            return;
        }

        $requiredColumns = ['Code', 'English'];
        $firstRow = $this->csvData[0];

        // Check required columns
        foreach ($requiredColumns as $column) {
            if (!array_key_exists($column, $firstRow)) {
                $this->validationErrors[] = "Missing required column: {$column}";
            }
        }

        // Validate each row
        foreach ($this->csvData as $index => $row) {
            $rowNumber = $index + 2; // +2 because of header and 0-index

            if (empty($row['Code'] ?? '')) {
                $this->validationErrors[] = "Row {$rowNumber}: Code is required";
            }

            if (empty($row['English'] ?? '')) {
                $this->validationErrors[] = "Row {$rowNumber}: English description is required";
            }

            if (!empty($row['Code']) && !is_numeric($row['Code'])) {
                $this->validationErrors[] = "Row {$rowNumber}: Code must be numeric";
            }

            if (!empty($row['Periods']) && !is_numeric($row['Periods'])) {
                $this->validationErrors[] = "Row {$rowNumber}: Periods must be numeric";
            }
        }
    }

    public function getCsvPreview(): string
    {
        if (empty($this->csvData)) {
            return '<div class="text-gray-500 italic">No data to preview</div>';
        }

        $preview = '<div class="overflow-x-auto">';
        $preview .= '<table class="min-w-full border border-gray-300 text-sm">';

        // Header
        $preview .= '<thead class="bg-gray-50"><tr>';
        $firstRow = $this->csvData[0];
        foreach (array_keys($firstRow) as $header) {
            $preview .= "<th class='border border-gray-300 px-2 py-1 text-left font-semibold'>{$header}</th>";
        }
        $preview .= '</tr></thead>';

        // Data rows (show first 10)
        $preview .= '<tbody>';
        $rowsToShow = array_slice($this->csvData, 0, 10);
        foreach ($rowsToShow as $row) {
            $preview .= '<tr>';
            foreach ($row as $cell) {
                $preview .= "<td class='border border-gray-300 px-2 py-1'>" . htmlspecialchars($cell) . "</td>";
            }
            $preview .= '</tr>';
        }

        if (count($this->csvData) > 10) {
            $remaining = count($this->csvData) - 10;
            $preview .= "<tr><td colspan='" . count($firstRow) . "' class='text-center py-2 text-gray-500 bg-gray-50'>... and {$remaining} more rows</td></tr>";
        }

        $preview .= '</tbody></table></div>';

        $preview .= '<div class="mt-2 text-sm text-gray-600">';
        $preview .= 'Total rows: ' . count($this->csvData);
        $preview .= '</div>';

        return $preview;
    }

    public function getValidationErrors(): string
    {
        if (empty($this->validationErrors)) {
            return '';
        }

        $errors = '<div class="bg-red-50 border border-red-200 rounded p-3">';
        $errors .= '<h4 class="font-semibold text-red-800 mb-2">Validation Errors:</h4>';
        $errors .= '<ul class="list-disc list-inside space-y-1">';

        foreach ($this->validationErrors as $error) {
            $errors .= "<li class='text-red-700'>{$error}</li>";
        }

        $errors .= '</ul></div>';

        return $errors;
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Validation
        if (!$data['grade_id'] || !$data['subject_id'] || !$data['competency_id']) {
            Notification::make()
                ->title('Validation Error')
                ->body('Please select grade, subject, and competency.')
                ->danger()
                ->send();
            return;
        }

        if (empty($this->csvData)) {
            Notification::make()
                ->title('No CSV Data')
                ->body('Please upload and process a CSV file first.')
                ->warning()
                ->send();
            return;
        }

        if (!empty($this->validationErrors)) {
            Notification::make()
                ->title('Validation Errors')
                ->body('Please fix the validation errors before saving.')
                ->danger()
                ->send();
            return;
        }

        $competencyId = $data['competency_id'];
        $savedCount = 0;
        $errors = [];

        DB::transaction(function () use ($competencyId, &$savedCount, &$errors) {
            foreach ($this->csvData as $index => $rowData) {
                try {
                    $levelCode = $rowData['Code'] ?? '';
                    $levelEnglish = $rowData['English'] ?? '';

                    // Skip empty rows
                    if (empty($levelCode) || empty($levelEnglish)) {
                        continue;
                    }

                    // Check for duplicate level code in this competency
                    $exists = CompetencyLevel::where('competency_id', $competencyId)
                        ->where('competency_level_code', $levelCode)
                        ->exists();

                    if ($exists) {
                        $errors[] = "Row " . ($index + 2) . ": Level code {$levelCode} already exists.";
                        continue;
                    }

                    CompetencyLevel::create([
                        'competency_id' => $competencyId,
                        'competency_level_code' => $levelCode,
                        'period_allocated' => $rowData['Periods'] ?? null,
                        'competency_level_english' => $levelEnglish,
                        'competency_level_tamil' => $rowData['Tamil'] ?? null,
                        'competency_level_tamil_unicode' => $rowData['Tamil_Unicode'] ?? null,
                        'competency_level_sinhala' => $rowData['Sinhala'] ?? null,
                        'competency_level_sinhala_unicode' => $rowData['Sinhala_Unicode'] ?? null,
                        'content_format' => 'plaintext',
                        'is_active' => true,
                    ]);

                    $savedCount++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
                }
            }
        });

        // Show results
        if ($savedCount > 0) {
            Notification::make()
                ->title('Success!')
                ->body("Successfully imported {$savedCount} competency levels from CSV.")
                ->success()
                ->send();

            // Reset form for next entry
            $this->mount();
        }

        if (!empty($errors)) {
            Notification::make()
                ->title('Some Import Errors Occurred')
                ->body(implode("\n", array_slice($errors, 0, 5)) . (count($errors) > 5 ? "\n... and " . (count($errors) - 5) . " more errors" : ""))
                ->warning()
                ->send();
        }

        if ($savedCount === 0 && empty($errors)) {
            Notification::make()
                ->title('No Data Imported')
                ->body('No valid data found to import.')
                ->warning()
                ->send();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('save')
                ->label('Save All Levels')
                ->icon('heroicon-o-check')
                ->color('success')
                ->action('save')
                ->disabled(fn () => empty($this->csvData) || !empty($this->validationErrors)),

            Action::make('back')
                ->label('Back to List')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(CompetencyLevelResource::getUrl('index')),
        ];
    }
}
