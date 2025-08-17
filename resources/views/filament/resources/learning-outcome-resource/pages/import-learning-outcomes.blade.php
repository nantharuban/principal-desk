<x-filament-panels::page>
    <form method="POST" action="{{ route('learning-outcomes.import') }}" enctype="multipart/form-data">
        @csrf

        <div class="space-y-4">
            <label class="block">
                <span class="text-sm font-medium text-gray-700">CSV File</span>
                <input type="file" name="csv_file" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            </label>

            <button type="submit" class="px-4 py-2 bg-primary text-white rounded">
                Import CSV
            </button>
        </div>
    </form>
</x-filament-panels::page>
