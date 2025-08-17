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
                        📋 How to use CSV Bulk Import
                    </h3>
                    <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>Step 1:</strong> Select Grade and Subject</li>
                            <li><strong>Step 2:</strong> Upload CSV file with format: Code,English,Tamil,Tamil_Unicode,Sinhala,Sinhala_Unicode</li>
                            <li><strong>Step 3:</strong> Review the preview and validation errors</li>
                            <li><strong>Step 4:</strong> Click "Save All Competencies" to import</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Form --}}
        <form wire:submit="save">
            {{ $this->form }}
        </form>

    </div>
</x-filament-panels::page>
