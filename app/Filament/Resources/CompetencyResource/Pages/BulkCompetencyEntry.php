<?php

namespace App\Filament\Resources\CompetencyResource\Pages;

use App\Filament\Resources\CompetencyResource;
use App\Models\Competency;
use App\Models\Grade;
use App\Models\GradeSubject;
use App\Models\Subject;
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

class BulkCompetencyEntry extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string $resource = CompetencyResource::class;

    protected static string $view = 'filament.resources.competency-resource.pages.bulk-competency-entry';

    protected static ?string $title = 'Bulk Competency Entry';

    protected static ?string $navigationLabel = 'Bulk Entry';

    public ?array $data = [];
    public ?array $csvData = [];
    public ?array $validationErrors = [];

    public function mount(): void
    {
        $this->form->fill([
            'grade_id' => null,
            'subject_id' => null,
            'csv_file' => null,
        ]);

        $this->csvData = [];
        $this->validationErrors = [];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Grade & Subject Selection')
                    ->description('Choose the grade and subject for all competencies')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('grade_id')
                                    ->label('Grade')
                                    ->options(Grade::active()->ordered()->pluck('grade_name', 'id'))
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(fn (callable $set) => $set('subject_id', null))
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
                                    ->searchable()
                                    ->disabled(fn (callable $get) => !$get('grade_id'))
                                    ->helperText('Select grade first'),
                            ]),
                    ]),

                Section::make('CSV Upload')
                    ->description('Upload a CSV file with competency data')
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
                            ->helperText('Upload a CSV file with competency data'),

                        \Filament\Forms\Components\Placeholder::make('csv_format')
                            ->label('Expected CSV Format')
                            ->content('Code,English,Tamil,Tamil_Unicode,Sinhala,Sinhala_Unicode')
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
        if (!$data['grade_id'] || !$data['subject_id']) {
            Notification::make()
                ->title('Validation Error')
                ->body('Please select both grade and subject.')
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

        // Get or create GradeSubject
        $gradeSubject = GradeSubject::firstOrCreate([
            'grade_id' => $data['grade_id'],
            'subject_id' => $data['subject_id'],
        ], [
            'is_active' => true,
        ]);

        $savedCount = 0;
        $errors = [];

        DB::transaction(function () use ($gradeSubject, &$savedCount, &$errors) {
            foreach ($this->csvData as $index => $rowData) {
                try {
                    $competencyCode = $rowData['Code'] ?? '';
                    $competencyEnglish = $rowData['English'] ?? '';

                    // Skip empty rows
                    if (empty($competencyCode) || empty($competencyEnglish)) {
                        continue;
                    }

                    // Check for duplicate competency code in this grade-subject
                    $exists = Competency::where('grade_subject_id', $gradeSubject->id)
                        ->where('competency_code', $competencyCode)
                        ->exists();

                    if ($exists) {
                        $errors[] = "Row " . ($index + 2) . ": Competency code {$competencyCode} already exists.";
                        continue;
                    }

                    Competency::create([
                        'grade_subject_id' => $gradeSubject->id,
                        'competency_code' => $competencyCode,
                        'competency_english' => $competencyEnglish,
                        'competency_tamil' => $rowData['Tamil'] ?? null,
                        'competency_tamil_unicode' => $rowData['Tamil_Unicode'] ?? null,
                        'competency_sinhala' => $rowData['Sinhala'] ?? null,
                        'competency_sinhala_unicode' => $rowData['Sinhala_Unicode'] ?? null,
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
                ->body("Successfully imported {$savedCount} competencies from CSV.")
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
                ->label('Save All Competencies')
                ->icon('heroicon-o-check')
                ->color('success')
                ->action('save')
                ->disabled(fn () => empty($this->csvData) || !empty($this->validationErrors)),

            Action::make('back')
                ->label('Back to List')
                ->icon('heroicon-o-arrow-left')
                ->color('gray')
                ->url(CompetencyResource::getUrl('index')),
        ];
    }
}
