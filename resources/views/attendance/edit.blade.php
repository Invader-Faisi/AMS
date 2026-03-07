<x-app-layout>
    <div class="container mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <!-- Form Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-clipboard-check text-indigo-600 mr-2"></i>
                    Update Attendance
                </h3>
                <p class="text-sm text-gray-500 mt-1">Update Student attendance status</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('attendance.update', $attendance->id) }}" class="px-6 py-6 space-y-6">
                @method('PUT')
                @csrf
                <!-- Input Field -->
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-id-card text-gray-400 mr-1"></i> ID No
                    </label>
                    <input
                        type="text"
                        name="user_id"
                        id="user_id"
                        value="{{ old('user_id', $attendance->user_id) }}"
                        placeholder="ID No number (e.g., 001, 102)"
                        class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('user_id') border-red-500 @enderror"
                        readonly
                    >
                    @error('user_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date Field -->
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="far fa-calendar-alt text-gray-400 mr-1"></i> Date
                    </label>
                    <input
                        type="date"
                        name="date"
                        id="date"
                        value="{{ old('date',$attendance->date) }}"
                        class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('date') border-red-500 @enderror"
                        required
                    >
                    @error('date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status Dropdown -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tasks text-gray-400 mr-1"></i> Status
                    </label>
                    <div class="relative">
                        <select
                            name="status"
                            id="status"
                            class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors appearance-none bg-white @error('status') border-red-500 @enderror"
                            required
                        >
                            <option value="" disabled {{ old('status', $attendance->status) ? '' : 'selected' }}>Select attendance status</option>
                            <option value="present" {{ old('status') == 'present' ? 'selected' : '' }}>Present</option>
                            <option value="absent" {{ old('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                            <option value="leave" {{ old('status') == 'leave' ? 'selected' : '' }}>Leave</option>
                        </select>
                        <!-- Custom Dropdown Arrow -->
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fas fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                    @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('attendance.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 transition-all flex items-center"
                    >
                        <i class="fas fa-save mr-2"></i>
                        Update Attendance
                    </button>
                </div>

            </form>
        </div>

        <!-- Quick Tips -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <h4 class="text-sm font-semibold text-blue-800 mb-2 flex items-center">
                <i class="fas fa-lightbulb mr-2"></i> Quick Tips
            </h4>
            <ul class="text-sm text-blue-700 space-y-1 list-disc list-inside">
                <li>You can mark attendance for previous dates</li>
                <li>Status cannot be changed after submission (contact admin)</li>
            </ul>
        </div>
    </div>
</x-app-layout>
