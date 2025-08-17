<!DOCTYPE html>
<html>
<head>
    <title>Learning Outcomes Bulk Import</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto py-8 px-4">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="flex items-center justify-between">
                <h1 class="text-3xl font-bold text-gray-800">🚀 Learning Outcomes Bulk Import</h1>
                <a href="/admin/learning-outcomes"
                   class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition-colors">
                   ← Back to Learning Outcomes
                </a>
            </div>
            <p class="text-gray-600 mt-2">Select target location, then upload CSV to import multiple learning outcomes</p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- Instructions -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
            <h3 class="text-lg font-medium text-blue-800 mb-3">📋 How to Import Learning Outcomes</h3>
            <ol class="list-decimal list-inside space-y-2 text-blue-700">
                <li><strong>Step 1:</strong> Select Grade → Subject → Competency → Competency Level (Required)</li>
                <li><strong>Step 2:</strong> Upload CSV file with learning outcomes data</li>
                <li><strong>Step 3:</strong> All learning outcomes will be saved under the selected competency level</li>
            </ol>
        </div>

        <!-- Complete Form -->
        <form action="/admin-tools/learning-outcomes/bulk-import" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Step 1: Selection -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Step 1: Select Target Location</h2>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Grade *</label>
                        <select name="grade_id" id="grade_id" required
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Grade...</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade->id }}">{{ $grade->grade_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                        <select name="subject_id" id="subject_id" required disabled
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100">
                            <option value="">Select Subject...</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Competency *</label>
                        <select name="competency_id" id="competency_id" required disabled
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100">
                            <option value="">Select Competency...</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Competency Level *</label>
                        <select name="competency_level_id" id="competency_level_id" required disabled
                                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:bg-gray-100">
                            <option value="">Select Level...</option>
                        </select>
                    </div>
                </div>

                <p class="text-sm text-gray-500 mt-3">
                    * All fields are required. Learning outcomes will be imported under the selected competency level.
                </p>
            </div>

            <!-- Step 2: CSV Upload -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Step 2: Upload CSV File</h2>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">CSV File *</label>
                        <input type="file"
                               name="csv_file"
                               accept=".csv"
                               required
                               class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Only CSV files are accepted</p>
                    </div>

                    <div class="flex space-x-4">
                        <button type="submit"
                                class="bg-blue-600 text-white px-6 py-3 rounded-md hover:bg-blue-700 transition-colors flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
                                id="submitBtn" disabled>
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <span>Upload & Import Learning Outcomes</span>
                        </button>

                        <button type="reset"
                                class="bg-gray-500 text-white px-4 py-3 rounded-md hover:bg-gray-600 transition-colors">
                            Reset Form
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- CSV Format Example -->
        <div class="bg-green-50 border border-green-200 rounded-lg p-6">
            <h3 class="text-lg font-medium text-green-800 mb-3">📊 CSV Format Example</h3>
            <p class="text-green-700 mb-3">Your CSV file should have these columns in this exact order:</p>

            <div class="bg-white border rounded p-4 overflow-x-auto">
                <pre class="text-xs font-mono text-gray-800"><strong>Code,English,Tamil,Tamil_Unicode,Sinhala,Sinhala_Unicode,Content,Periods,Term,Order,Teaching_Methodology,Quality_Inputs,Reference</strong>
1001,Students will understand basic concepts,மாணவர்கள் அடிப்படை கருத்துக்களைப் புரிந்துகொள்வார்கள்,மாணவர்கள் அடிப்படை கருத்துக்களைப் புரிந்துகொள்வார்கள்,සිසුන් මූලික සංකල්ප තේරුම් ගනීවි,සිසුන් මූලික සංකල්ප තේරුම් ගනීවි,Detailed explanation of basic concepts,5,1,1,Interactive discussion,Textbooks and visual aids,Page 10-15
1002,Students will apply knowledge,மாணவர்கள் அறிவைப் பயன்படுத்துவார்கள்,மாணவர்கள் அறிவைப் பயன்படுத்துவார்கள்,සිසුන් දැනුම යොදාගනීවි,සිසුන් දැනුම යොදාගනීවි,Practical application through exercises,8,1,2,Hands-on activities,Lab equipment,Chapter 2</pre>
            </div>

            <div class="mt-3 text-sm text-green-600">
                <p><strong>Required fields:</strong> Code, English, Content</p>
                <p><strong>Optional fields:</strong> Tamil, Tamil_Unicode, Sinhala, Sinhala_Unicode, Periods, Term, Order, Teaching_Methodology, Quality_Inputs, Reference</p>
                <p><strong>Term values:</strong> 1, 2, 3, or annual</p>
            </div>
        </div>
    </div>

    <!-- jQuery and AJAX for Cascading Dropdowns -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Form validation - enable submit button only when all required fields are selected
            function validateForm() {
                const grade = $('#grade_id').val();
                const subject = $('#subject_id').val();
                const competency = $('#competency_id').val();
                const level = $('#competency_level_id').val();
                const csvFile = $('input[name="csv_file"]')[0].files.length > 0;

                const submitBtn = $('#submitBtn');
                const allSelected = grade && subject && competency && level && csvFile;

                submitBtn.prop('disabled', !allSelected);
            }

            // Grade change - load subjects
            $('#grade_id').change(function() {
                const gradeId = $(this).val();

                // Reset dependent dropdowns
                $('#subject_id').empty().append('<option value="">Select Subject...</option>').prop('disabled', true);
                $('#competency_id').empty().append('<option value="">Select Competency...</option>').prop('disabled', true);
                $('#competency_level_id').empty().append('<option value="">Select Level...</option>').prop('disabled', true);
                validateForm();

                if (gradeId) {
                    $.get('/admin-tools/learning-outcomes/get-subjects', { grade_id: gradeId })
                        .done(function(data) {
                            $('#subject_id').prop('disabled', false);
                            data.forEach(function(subject) {
                                $('#subject_id').append(`<option value="${subject.id}">${subject.subject_name}</option>`);
                            });
                        })
                        .fail(function() {
                            alert('Error loading subjects. Please check your internet connection.');
                        });
                }
            });

            // Subject change - load competencies
            $('#subject_id').change(function() {
                const subjectId = $(this).val();
                const gradeId = $('#grade_id').val();

                // Reset dependent dropdowns
                $('#competency_id').empty().append('<option value="">Select Competency...</option>').prop('disabled', true);
                $('#competency_level_id').empty().append('<option value="">Select Level...</option>').prop('disabled', true);
                validateForm();

                if (subjectId && gradeId) {
                    $.get('/admin-tools/learning-outcomes/get-competencies', {
                        grade_id: gradeId,
                        subject_id: subjectId
                    })
                    .done(function(data) {
                        $('#competency_id').prop('disabled', false);
                        data.forEach(function(competency) {
                            $('#competency_id').append(`<option value="${competency.id}">C${competency.competency_code}: ${competency.competency_english}</option>`);
                        });
                    })
                    .fail(function() {
                        alert('Error loading competencies. Please check your internet connection.');
                    });
                }
            });

            // Competency change - load competency levels
            $('#competency_id').change(function() {
                const competencyId = $(this).val();

                // Reset dependent dropdown
                $('#competency_level_id').empty().append('<option value="">Select Level...</option>').prop('disabled', true);
                validateForm();

                if (competencyId) {
                    $.get('/admin-tools/learning-outcomes/get-competency-levels', { competency_id: competencyId })
                        .done(function(data) {
                            $('#competency_level_id').prop('disabled', false);
                            data.forEach(function(level) {
                                $('#competency_level_id').append(`<option value="${level.id}">L${level.competency_level_code}: ${level.competency_level_english}</option>`);
                            });
                        })
                        .fail(function() {
                            alert('Error loading competency levels. Please check your internet connection.');
                        });
                }
            });

            // Competency Level change - validate form
            $('#competency_level_id').change(function() {
                validateForm();
            });

            // CSV file change - validate form
            $('input[name="csv_file"]').change(function() {
                validateForm();
            });

            // Initialize form validation
            validateForm();
        });
    </script>
</body>
</html>
