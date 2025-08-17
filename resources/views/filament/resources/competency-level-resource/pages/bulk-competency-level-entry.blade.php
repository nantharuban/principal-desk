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
                        📋 How to use Competency Level Bulk Import
                    </h3>
                    <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>Step 1:</strong> Select Grade, Subject, and Competency</li>
                            <li><strong>Step 2:</strong> Upload CSV file with format: Code,English,Tamil,Tamil_Unicode,Sinhala,Sinhala_Unicode,Periods</li>
                            <li><strong>Step 3:</strong> Review the preview and validation errors</li>
                            <li><strong>Step 4:</strong> Click "Save All Levels" to import</li>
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
                        📊 CSV Example for Competency Levels
                    </h3>
                    <div class="mt-2 text-sm text-green-700 dark:text-green-300">
                        <div class="bg-white dark:bg-gray-800 border rounded p-3 font-mono text-xs overflow-x-auto">
                            <strong>Code,English,Tamil,Tamil_Unicode,Sinhala,Sinhala_Unicode,Periods</strong><br>
                            1,Basic understanding,அடிப்படை புரிதல்,அடிப்படை புரிதல்,මූලික අවබෝධය,මූලික අවබෝධය,5<br>
                            2,Intermediate application,இடைநிலை பயன்பாடு,இடைநிலை பயன்பாடு,අන්තර්මධ්‍ය යෙදවීම,අන්තර්මධ්‍ය යෙදවීම,8<br>
                            3,Advanced analysis,மேம்பட்ட பகுப்பாய்வு,மேம்பட்ட பகுப்பாய்வு,උසස් විශ්ලේෂණය,උසස් විශ්ලේෂණය,10
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-filament-panels::page>
