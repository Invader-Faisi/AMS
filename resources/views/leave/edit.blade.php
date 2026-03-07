<x-app-layout>
    <div class="container mx-auto">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <!-- Form Header -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-clipboard-check text-indigo-600 mr-2"></i>
                    Update Leave Status
                </h3>
                <p class="text-sm text-gray-500 mt-1">Update Student leave status</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('leave.update', $leave) }}" class="px-6 py-6 space-y-6">
                @method('PUT')
                @csrf
                <!-- Input Field -->
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-id-card text-gray-400 mr-1"></i> User ID
                    </label>
                    <input
                        type="text"
                        name="user_id"
                        id="user_id"
                        value="{{ old('user_id', $leave->user_id) }}"
                        placeholder="ID No number (e.g., 001, 102)"
                        class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('roll_no') border-red-500 @enderror"
                        readonly
                    >
                    @error('user_id')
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
                            <option value="" disabled {{ old('status', $leave->status) ? '' : 'selected' }}>Select leave status</option>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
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
                <p><span class="text-indigo-500">Leave</span> : {{\Carbon\Carbon::parse($leave->from_date)->format('Y M d')}} - {{\Carbon\Carbon::parse($leave->to_date)->format('Y M d')}}</p>
                <!-- Input Field -->
                <div>
                    <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-comments text-gray-400 mr-1"></i> Comments
                    </label>
                    <input
                        type="text"
                        name="comment"
                        id="comment"
                        value="{{ old('comment', $leave->comment) }}"
                        placeholder="Enter the comments please... "
                        class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('comment') border-red-500 @enderror"
                    >
                    @error('comment')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('leave.index') }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                    <button
                        type="submit"
                        class="px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-200 transition-all flex items-center"
                    >
                        <i class="fas fa-save mr-2"></i>
                        Update Leave
                    </button>
                </div>

            </form>
        </div>

    </div>
</x-app-layout>
