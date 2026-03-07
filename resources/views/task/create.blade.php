<x-app-layout>
    <div class="py-6">
        <div class="container mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Header -->
            <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 rounded-xl shadow-lg p-6">
                <div class="flex flex-col">
                    <div class="font-bold text-2xl text-white">{{ strtoupper(Auth::user()->name) }}</div>
                    <div class="text-indigo-200 text-sm mt-1">Role: {{ strtoupper(Auth::user()->roles->first()?->name ?? 'STUDENT') }}</div>
                </div>
                <p class="text-indigo-100 text-sm mt-4">{{ now()->format('l, F j, Y') }}</p>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="bg-gray-100 rounded-xl p-4 border border-gray-200 text-center">
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</p>
                    <p class="text-xs text-gray-600 uppercase">Total</p>
                </div>
                <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-200 text-center">
                    <p class="text-2xl font-bold text-yellow-700">{{ $stats['pending'] }}</p>
                    <p class="text-xs text-yellow-600 uppercase">Pending</p>
                </div>
                <div class="bg-blue-50 rounded-xl p-4 border border-blue-200 text-center">
                    <p class="text-2xl font-bold text-blue-700">{{ $stats['submitted'] }}</p>
                    <p class="text-xs text-blue-600 uppercase">Submitted</p>
                </div>
                <div class="bg-green-50 rounded-xl p-4 border border-green-200 text-center">
                    <p class="text-2xl font-bold text-green-700">{{ $stats['approved'] }}</p>
                    <p class="text-xs text-green-600 uppercase">Approved</p>
                </div>
                <div class="bg-red-50 rounded-xl p-4 border border-red-200 text-center">
                    <p class="text-2xl font-bold text-red-700">{{ $stats['rejected'] }}</p>
                    <p class="text-xs text-red-600 uppercase">Rejected</p>
                </div>
            </div>


            <!-- Tasks List -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-tasks text-indigo-600 mr-2"></i>My Assigned Tasks
                </h3>

                <div class="space-y-4">
                    @forelse($tasks as $task)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow {{ $task->status === 'pending' ? 'bg-yellow-50/30' : '' }}">

                            <!-- Task Header -->
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex-1">
                                    <h4 class="font-bold text-gray-900 text-lg">{{ $task->title }}</h4>
                                    <div class="flex items-center gap-3 mt-1 text-sm text-gray-500">
                                        <span>
                                            <i class="fas fa-user-tie mr-1"></i>
                                            Assigned by: {{ $task->assignedBy->name ?? 'Admin' }}
                                        </span>
                                        <span>
                                            <i class="fas fa-calendar mr-1"></i>
                                            {{ $task->created_at->format('M d, Y') }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Status Badge -->
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                    {{ $task->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                       ($task->status === 'submitted' ? 'bg-blue-100 text-blue-800' :
                                       ($task->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')) }}">
                                    <i class="fas {{ $task->status === 'pending' ? 'fa-clock' :
                                                      ($task->status === 'submitted' ? 'fa-paper-plane' :
                                                      ($task->status === 'approved' ? 'fa-check' : 'fa-times')) }} mr-1.5"></i>
                                    {{ ucfirst($task->status) }}
                                </span>
                            </div>

                            <!-- Task Description -->
                            <div class="bg-gray-50 rounded-lg p-3 mb-3">
                                <p class="text-sm text-gray-700 prose max-w-none">
                                    {!! Str::limit($task->description, 200) !!}
                                </p>
                                @if(strlen($task->description) > 200)
                                    <button onclick="toggleDescription('{{ $task->id }}')" class="text-indigo-600 text-xs hover:underline mt-1" id="read-more-{{ $task->id }}">
                                        Read more
                                    </button>
                                    <div id="full-desc-{{ $task->id }}" class="hidden mt-2 text-sm text-gray-700 prose max-w-none">
                                        {!! $task->description !!}
                                    </div>
                                @endif
                            </div>

                            <!-- Admin Feedback (if any) -->
                            @if($task->feed_back)
                                <div class="bg-blue-50 border-l-4 border-blue-400 p-3 mb-3">
                                    <p class="text-sm text-blue-800">
                                        <i class="fas fa-comment-alt mr-1"></i>
                                        <strong>Admin Feedback:</strong> {{ $task->feed_back }}
                                    </p>
                                </div>
                            @endif

                            <!-- Action Section -->
                            <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                                <div class="text-xs text-gray-500">
                                    @if($task->submitted_at)
                                        <span>Submitted: {{ $task->submitted_at->format('M d, Y h:i A') }}</span>
                                    @else
                                        <span>Assigned: {{ $task->created_at->format('M d, Y') }}</span>
                                    @endif
                                </div>

                                <!-- Submit Button (only for pending tasks) -->
                                @if($task->status === 'pending')
                                    <form method="GET" action="{{ route('tasks.edit', $task) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                onclick="return confirm('Are you sure you want to submit this task? This action cannot be undone.')"
                                                class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition-colors shadow-sm">
                                            <i class="fas fa-paper-plane mr-2"></i>Submit Task
                                        </button>
                                    </form>
                                @elseif($task->status === 'submitted')
                                    <span class="text-blue-600 text-sm font-medium flex items-center">
                                        <i class="fas fa-clock mr-1"></i>Under Review
                                    </span>
                                @elseif($task->status === 'approved')
                                    <span class="text-green-600 text-sm font-medium flex items-center">
                                        <i class="fas fa-check-circle mr-1"></i>Approved
                                    </span>
                                @else
                                    <span class="text-red-600 text-sm font-medium flex items-center">
                                        <i class="fas fa-times-circle mr-1"></i>Rejected
                                    </span>
                                @endif
                            </div>

                        </div>
                    @empty
                        <div class="text-center py-12 bg-gray-50 rounded-lg border border-gray-200">
                            <i class="fas fa-clipboard-list text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500">No tasks assigned yet.</p>
                            <p class="text-gray-400 text-sm mt-1">Check back later for new assignments.</p>
                        </div>
                    @endforelse
                </div>

            </div>

        </div>
    </div>
</x-app-layout>




