<x-filament-panels::page>
    <div class="space-y-6">

        {{-- Instructions Card --}}
        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">
                        💡 How to use Learning Outcome Bulk Import
                    </h3>
                    <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>Step 1:</strong> Select Grade, Subject, Competency, and Competency Level</li>
                            <li><strong>Step 2:</strong> Upload CSV file with format: Code,English,Tamil,Tamil_Unicode,Sinhala,Sinhala_Unicode,Content,Periods,Term,Order,Teaching_Methodology,Quality_Inputs,Reference</li>
                            <li><strong>Step 3:</strong> Review the preview and validation errors</li>
                            <li><strong>Step 4:</strong> Click "Save All Outcomes" to import</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Form --}}
        <form wire:submit="save">
            {{ $this->form }}
        </form>

        {{-- CSV Example --}}
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-green-800 dark:text-green-200">
                        📊 CSV Example for Learning Outcomes
                    </h3>
                    <div class="mt-2 text-sm text-green-700 dark:text-green-300">
                        <div class="bg-white dark:bg-gray-800 border rounded p-3 font-mono text-xs overflow-x-auto">
                            <strong>Code,English,Tamil,Tamil_Unicode,Sinhala,Sinhala_Unicode,Content,Periods,Term,Order,Teaching_Methodology,Quality_Inputs,Reference</strong><br>
                            1001,Students can identify basic concepts,அடிப்படை கருத்துகளை அடையாளம் காணல்,அடிப்படை கருத்துகளை அடையாளம் காணல்,මූලික සංකල්ප හඳුනාගැනීම,මූලික සංකල්ප හඳුනාගැනීම,Detailed explanation of how students will learn to identify and understand basic concepts in this subject area,3,1,1,Interactive discussion and visual aids,Textbooks and concept maps,Chapter 1 Section 1-3<br>
                            1002,Students can apply knowledge in practice,அறிவை நடைமுறையில் பயன்படுத்துதல்,அறிவை நடைமுறையில் பயன்படுத்துதல்,දැනුම ප්‍රායෝගිකව යෙදවීම,දැනුම ප්‍රායෝගිකව යෙදවීම,Students will demonstrate their understanding by applying learned concepts to solve real-world problems,5,2,2,Hands-on activities and problem-solving,Lab equipment and worksheets,Chapter 2 Activities 1-5<br>
                            1003,Students can analyze and evaluate information,தகවல்களை பகுத்தறிதல் மற்றும் மதிப்பீடு செய்தல்,தகவல்களை பகுத்தறிதல் மற்றும் மதிப்பீடு செய்தல්,තොරතුරු විශ්ලේෂණය සහ ඇගයීම,තොරතුරු විශ්ලේෂණය සහ ඇගයීම,Advanced learning outcome focusing on critical thinking and analytical skills development,4,3,3,Group discussions and case studies,Reference materials and analysis sheets,Chapter 3 Case Studies
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Success Tips --}}
        <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg p-4">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-amber-800 dark:text-amber-200">
                        💡 Pro Tips for Learning Outcomes
                    </h3>
                    <div class="mt-2 text-sm text-amber-700 dark:text-amber-300">
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>Code:</strong> Use unique numeric codes (1001, 1002, 1003...)</li>
                            <li><strong>Content:</strong> Provide detailed explanations for each outcome</li>
                            <li><strong>Term:</strong> Use 1, 2, 3, or annual</li>
                            <li><strong>Order:</strong> Number sequence for implementation (1, 2, 3...)</li>
                            <li><strong>Periods:</strong> Estimated teaching periods needed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-filament-panels::page>
