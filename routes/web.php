<?php

use Illuminate\Support\Facades\Route;
use App\Models\LearningOutcome;

Route::get('/', function () {
    return view('welcome');
});

// GET route to show the form
Route::get('/admin-tools/learning-outcomes/bulk-import', function () {
    $grades = \App\Models\Grade::where('is_active', true)->orderBy('grade_order')->get();
    return view('learning-outcomes-bulk', compact('grades'));
})->middleware(['auth']);

// POST route to handle form submission
Route::post('/admin-tools/learning-outcomes/bulk-import', function (Illuminate\Http\Request $request) {
    if ($request->hasFile('csv_file')) {
        $file = $request->file('csv_file');
        $path = $file->getRealPath();

        $csvData = [];
        $savedCount = 0;
        $errors = [];

        // Parse CSV
        if (($handle = fopen($path, 'r')) !== FALSE) {
            $header = fgetcsv($handle);
            while (($row = fgetcsv($handle)) !== FALSE) {
                $csvData[] = array_combine($header, $row);
            }
            fclose($handle);
        }

        // Save to database
        foreach ($csvData as $index => $rowData) {
            try {
                LearningOutcome::create([
                    'competency_level_id' => $request->competency_level_id,
                    'learning_outcome_code' => $rowData['Code'] ?? '',
                    'learning_outcome_english' => $rowData['English'] ?? '',
                    'learning_outcome_tamil' => $rowData['Tamil'] ?? null,
                    'learning_outcome_tamil_unicode' => $rowData['Tamil_Unicode'] ?? null,
                    'learning_outcome_sinhala' => $rowData['Sinhala'] ?? null,
                    'learning_outcome_sinhala_unicode' => $rowData['Sinhala_Unicode'] ?? null,
                    'content' => $rowData['Content'] ?? '',
                    'required_periods' => is_numeric($rowData['Periods'] ?? '') ? $rowData['Periods'] : null,
                    'term' => in_array($rowData['Term'] ?? '', ['1', '2', '3', 'annual']) ? $rowData['Term'] : '1',
                    'order_of_implementation' => is_numeric($rowData['Order'] ?? '') ? $rowData['Order'] : null,
                    'teaching_methodology' => $rowData['Teaching_Methodology'] ?? null,
                    'quality_inputs' => $rowData['Quality_Inputs'] ?? null,
                    'reference' => $rowData['Reference'] ?? null,
                    'content_format' => 'plaintext',
                    'is_active' => true,
                ]);
                $savedCount++;
            } catch (\Exception $e) {
                $errors[] = "Row " . ($index + 2) . ": " . $e->getMessage();
            }
        }

        if ($savedCount > 0) {
            return back()->with('success', "Successfully saved {$savedCount} learning outcomes to database!");
        } else {
            return back()->with('error', 'No data was saved. Errors: ' . implode(', ', $errors));
        }
    }

    return back()->with('error', 'Please select a CSV file.');
})->middleware(['auth']);

// AJAX routes for cascading dropdowns
Route::get('/admin-tools/learning-outcomes/get-subjects', function (Illuminate\Http\Request $request) {
    $gradeId = $request->grade_id;

    // Get subjects that are linked to this grade through grade_subjects table
    $subjects = \App\Models\Subject::whereHas('grades', function ($query) use ($gradeId) {
        $query->where('grade_id', $gradeId)
            ->where('grade_subjects.is_active', true);
    })
        ->where('is_active', true)
        ->get(['id', 'subject_name']);

    return response()->json($subjects);
})->middleware(['auth']);

Route::get('/admin-tools/learning-outcomes/get-competencies', function (Illuminate\Http\Request $request) {
    $gradeId = $request->grade_id;
    $subjectId = $request->subject_id;
    $gradeSubject = \App\Models\GradeSubject::where('grade_id', $gradeId)
        ->where('subject_id', $subjectId)
        ->where('is_active', true)->first();
    if (!$gradeSubject) return response()->json([]);

    $competencies = \App\Models\Competency::where('grade_subject_id', $gradeSubject->id)
        ->where('is_active', true)->get();
    return response()->json($competencies);
})->middleware(['auth']);

Route::get('/admin-tools/learning-outcomes/get-competency-levels', function (Illuminate\Http\Request $request) {
    $competencyId = $request->competency_id;
    $levels = \App\Models\CompetencyLevel::where('competency_id', $competencyId)
        ->where('is_active', true)
        ->orderBy('competency_level_code')->get();
    return response()->json($levels);
})->middleware(['auth']);
