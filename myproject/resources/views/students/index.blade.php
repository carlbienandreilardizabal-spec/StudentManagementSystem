<x-app-layout>
    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">Student Management</h1>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4 shadow">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add Student Form -->
        <div class="mb-8 bg-white shadow-md rounded-lg p-6">
            <h2 class="text-xl font-semibold mb-4 text-gray-700">Add New Student</h2>
            <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                <input type="text" name="student_number" placeholder="Student Number" class="border rounded p-2 focus:ring-2 focus:ring-blue-400" required>
                <input type="text" name="first_name" placeholder="First Name" class="border rounded p-2 focus:ring-2 focus:ring-blue-400" required>
                <input type="text" name="last_name" placeholder="Last Name" class="border rounded p-2 focus:ring-2 focus:ring-blue-400" required>
                <input type="date" name="dob" class="border rounded p-2 focus:ring-2 focus:ring-blue-400" required>
                <select name="gender" class="border rounded p-2 focus:ring-2 focus:ring-blue-400" required>
                    <option value="">Select Gender</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
                <input type="file" name="photo" class="border rounded p-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-black font-semibold px-4 py-2 rounded transition">Add Student</button>
            </form>
        </div>

        <!-- Student List -->
        <h2 class="text-xl font-semibold mb-4 text-gray-700">Students</h2>
        <div class="overflow-x-auto shadow-md rounded-lg">
            <table class="w-full border-collapse">
                <thead class="bg-blue-500 text-black">
                    <tr>
                        <th class="p-3 text-left">ID</th>
                        <th class="p-3 text-left">Student Number</th>
                        <th class="p-3 text-left">First Name</th>
                        <th class="p-3 text-left">Last Name</th>
                        <th class="p-3 text-left">DOB</th>
                        <th class="p-3 text-left">Gender</th>
                        <th class="p-3 text-left">Subjects</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr class="bg-white hover:bg-gray-100 transition-colors">
                            <td class="p-2">{{ $student->id }}</td>
                            <td class="p-2">{{ $student->student_number }}</td>
                            <td class="p-2">{{ $student->first_name }}</td>
                            <td class="p-2">{{ $student->last_name }}</td>
                            <td class="p-2">{{ $student->dob }}</td>
                            <td class="p-2 capitalize">{{ $student->gender }}</td>
                            <td class="p-2">
                                @foreach($student->subjects as $subject)
                                    <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded-full mr-1 mb-1 text-sm">
                                        {{ $subject->code }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="p-2 flex flex-col gap-2">
                                <!-- Enroll Subject -->
                                <form action="{{ route('admin.students.enroll', $student->id) }}" method="POST" class="flex gap-1">
                                    @csrf
                                    <select name="subject_id" class="border rounded p-1">
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}">{{ $subject->code }} - {{ $subject->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-black px-2 rounded transition">Enroll</button>
                                </form>

                                <!-- Drop Subject -->
                                <form action="{{ route('admin.students.drop', $student->id) }}" method="POST" class="flex gap-1">
                                    @csrf
                                    <select name="subject_id" class="border rounded p-1">
                                        <option value="">Select Enrolled Subject</option>
                                        @foreach($student->subjects as $subject)
                                            <option value="{{ $subject->id }}">{{ $subject->code }} - {{ $subject->name }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-black px-2 rounded transition">Drop</button>
                                </form>

                                <!-- Delete Student -->
                                <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-2 rounded transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $students->links() }}
        </div>
    </div>
</x-app-layout>
