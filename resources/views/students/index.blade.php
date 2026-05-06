<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Student System
            </h2>

            <a href="{{ route('students.create') }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                + Add Student
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-xl p-6">
                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                <form method="GET" action="{{ route('students.index') }}" class="mb-4 flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Search students..."
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                    <button class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                        Search
                    </button>

                    <a href="{{ route('students.index') }}"
                        class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-50">
                        Reset
                    </a>
                </form>
                <table class="w-full">
                    <thead>
                        <tr class="border-b text-left text-gray-600">
                            <th class="py-3">#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if ($students->count() == 0)
                            <tr>
                                <td colspan="5" class="text-center py-6 text-gray-500">
                                    No students found
                                </td>
                            </tr>
                        @endif
                        @foreach ($students as $student)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-4">{{ $loop->iteration }}</td>
                                <td class="font-medium">{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td class="text-right space-x-2">
                                    <a href="{{ route('students.edit', $student) }}"
                                        class="text-indigo-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('students.destroy', $student) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button onclick="return confirm('Delete this student?')"
                                            class="text-red-600 hover:underline">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        @if ($students->isEmpty())
                            <tr>
                                <td colspan="4" class="text-center py-8 text-gray-500">
                                    No students found.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                
                 <div class="mt-4">
                    {{ $students->appends(request()->query())->links() }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
