<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Total Students -->
                <div class="bg-white shadow rounded-xl p-6">
                    <h3 class="text-gray-500">Total Students</h3>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">
                        {{ $totalStudents }}
                    </p>
                </div>

                <!-- Quick Action -->
                <div class="bg-white shadow rounded-xl p-6">
                    <h3 class="text-gray-500">Quick Action</h3>

                    <a href="{{ route('students.create') }}"
                       class="inline-block mt-3 bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                        + Add Student
                    </a>
                </div>

                <!-- View Students -->
                <div class="bg-white shadow rounded-xl p-6">
                    <h3 class="text-gray-500">Students</h3>

                    <a href="{{ route('students.index') }}"
                       class="inline-block mt-3 border px-4 py-2 rounded-lg hover:bg-gray-50">
                        View List
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
