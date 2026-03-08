<x-app-layout>
    <div class="py-6">
        <div class="container mx-auto sm:px-6 lg:px-8">

            <!-- Page Header -->
            <div class="bg-white rounded-t-xl shadow-sm border-b border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-indigo-600 font-bold text-3xl mb-1">
                            <i class="fas fa-tasks mr-2"></i>Assign New Task
                        </h2>
                        <p class="text-gray-500 text-sm">Create and assign tasks to students with detailed instructions</p>
                    </div>
                </div>
            </div>

            <!-- Assignment Form -->
            <div class="bg-white border-x border-b border-gray-200 rounded-b-xl shadow-sm p-6">

                <form method="POST" action="{{ route('tasks.store') }}" class="space-y-6" id="taskForm">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Task Title -->
                        <div class="md:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-heading text-indigo-500 mr-1"></i> Task Title <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="text"
                                name="title"
                                id="title"
                                value="{{ old('title') }}"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-500 @enderror"
                                placeholder="Enter a clear, descriptive title for the task..."
                                required
                            >
                            @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Assign To -->
                        <div>
                            <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user-plus text-indigo-500 mr-1"></i> Assign To <span class="text-red-500">*</span>
                            </label>
                            <select
                                name="assigned_to"
                                id="assigned_to"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 @error('assigned_to') border-red-500 @enderror"
                                required
                            >
                                <option value="">Select User...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('assigned_to') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} (Role : {{ $user->roles->first()?->name ?? 'No Role' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_to')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-flag text-indigo-500 mr-1"></i> Status
                            </label>
                            <select
                                name="status"
                                id="status"
                                class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                            >
                                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}> Pending</option>
                                <option value="submitted" {{ old('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                                <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                    </div>

                    <!-- CKEditor Description -->
                    <div class="mt-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-edit text-indigo-500 mr-1"></i> Task Description <span class="text-red-500">*</span>
                        </label>
                        <p class="text-xs text-gray-500 mb-2">Use the rich text editor to format instructions, add lists, images, links, and more.</p>

                        <textarea
                            name="description"
                            id="editor"
                            class="w-full @error('description') border-red-500 @enderror"
                        >{{ old('description') }}</textarea>

                        @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Preview Section -->
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <h4 class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                            <i class="fas fa-eye text-indigo-500 mr-2"></i> Live Preview
                        </h4>
                        <div id="preview" class="prose max-w-none bg-white p-4 rounded border min-h-[100px] text-gray-500 text-sm">
                            Task description preview will appear here...
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-wrap items-center justify-end gap-4 pt-4 border-t border-gray-200">
                        <button type="button" onclick="clearForm()" class="px-6 py-3 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors">
                            <i class="fas fa-eraser mr-1"></i> Clear
                        </button>
                        <button type="submit" name="action" value="assign" class="px-8 py-3 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-200">
                            <i class="fas fa-paper-plane mr-1"></i> Assign Task
                        </button>
                    </div>

                </form>
            </div>

            <!-- Recent Assignments -->
            <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-history text-indigo-600 mr-2"></i> Recently Assigned Tasks
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Task</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Assigned To</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Assigned By</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Assigned On</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Action</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($tasks as $task)
                            <tr class="hover:bg-gray-50 group">
                                <td class="px-4 py-3">
                                    {{ $task->title }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="h-6 w-6 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-xs font-bold">
                                            {{ strtoupper(substr($task->assignedTo->name, 0, 1)) }}
                                        </div>
                                        <span class="text-gray-700">{{ $task->assignedTo->name }}</span>
                                    </div>
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <div class="h-6 w-6 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-xs font-bold">
                                            {{ strtoupper(substr($task->assignedBy->name, 0, 1)) }}
                                        </div>
                                        <span class="text-gray-700">{{ $task->assignedBy->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                        {{ $task->status === 'pending' ? 'bg-gray-100 text-gray-800' :
                           ($task->status === 'submitted' ? 'bg-blue-100 text-blue-800' :
                           ($task->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800')) }}">
                        {{ ucfirst($task->status) }}
                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-500 text-xs">
                                    {{ $task->created_at->diffForHumans() }}
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                        <button command="show-modal" commandfor="approval-dialog"
                                                onclick="setApprovalData('{{ $task->id }}', '{{ $task->title }}', '{{ $task->assignedTo->name }}')"
                                                class="rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                            <i class="fas fa-edit mr-1"></i>Update
                                        </button>
                                        <x-delete-modal :object="$task" action="tasks.destroy" message="Delete task record for '{{ $task->title }}'?"/>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                                    <p>No tasks assigned yet.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- Approval Dialog -->
        <el-dialog>
            <dialog id="approval-dialog" aria-labelledby="approval-dialog-title"
                    class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">

                <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in">
                </el-dialog-backdrop>

                <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                    <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-gray-200 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">

                        <!-- Header -->
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-indigo-100 sm:mx-0 sm:size-10">
                                    <i class="fas fa-clipboard-check text-indigo-600 text-xl"></i>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                    <h3 id="approval-dialog-title" class="text-base font-semibold text-gray-900">
                                        Review Task Submission
                                    </h3>
                                    <div class="mt-2">
                                        <p class="text-sm text-gray-500">
                                            Task: <span id="dialog-task-title" class="font-medium text-gray-900"></span>
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            Student: <span id="dialog-student-name" class="font-medium text-gray-900"></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-3">
                            <form id="approval-form" method="POST" action="" class="w-full space-y-4">
                                @csrf
                                @method('PUT')

                                <!-- Feedback Section -->
                                <div class="bg-white px-4 py-4 rounded-lg border border-gray-200">
                                    <label for="feedback" class="block text-sm font-medium text-gray-700 mb-2">
                                        Admin Feedback <span class="text-red-500">*</span>
                                    </label>
                                    <textarea id="feedback"
                                              name="feed_back"
                                              rows="3"
                                              required
                                              minlength="10"
                                              class="w-full rounded-md border-0 py-2 px-3 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 invalid:ring-red-500 invalid:text-red-600"
                                              placeholder="Enter your comments or feedback (minimum 10 characters)..."></textarea>
                                    <p class="mt-2 text-xs text-red-500 hidden" id="feedback-error">
                                        <i class="fas fa-exclamation-circle mr-1"></i>Feedback is required (minimum 10 characters).
                                    </p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex flex-col sm:flex-row sm:flex-row-reverse gap-3 pt-2">
                                    <!-- Approve Button -->
                                    <button type="submit" name="status" value="approved"
                                            class="inline-flex w-full justify-center rounded-md bg-green-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-green-500 sm:w-auto disabled:opacity-50 disabled:cursor-not-allowed">
                                        <i class="fas fa-check mr-2 mt-0.5"></i>Approve
                                    </button>

                                    <!-- Reject Button -->
                                    <button type="submit" name="status" value="rejected"
                                            class="inline-flex w-full justify-center rounded-md bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 sm:w-auto disabled:opacity-50 disabled:cursor-not-allowed">
                                        <i class="fas fa-times mr-2 mt-0.5"></i>Reject
                                    </button>

                                    <!-- Cancel Button -->
                                    <button type="button" command="close" commandfor="approval-dialog"
                                            class="inline-flex w-full justify-center rounded-md bg-white px-4 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:w-auto">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>

                    </el-dialog-panel>
                </div>
            </dialog>
        </el-dialog>

    </div>



    <script>
        function setApprovalData(taskId, taskTitle, studentName) {
            document.getElementById('dialog-task-title').textContent = taskTitle;
            document.getElementById('dialog-student-name').textContent = studentName;
            document.getElementById('approval-form').action = `/tasks/${taskId}`;
        }

        let editor;
        // Initialize CKEditor
        ClassicEditor
            .create(document.querySelector('#editor'), {
                placeholder: 'Enter detailed task instructions here... Include objectives, requirements, resources, and submission guidelines.'
            })
            .then(newEditor => {
                editor = newEditor;
                // Update preview on change
                editor.model.document.on('change:data', () => {
                    updatePreview();
                });

                // Initial preview
                updatePreview();
            })
            .catch(error => {
                console.error(error);
            });

        // Live Preview Update
        function updatePreview() {
            const preview = document.getElementById('preview');
            const content = editor.getData();

            if (content.trim() === '') {
                preview.innerHTML = '<span class="text-gray-400 italic">Task description preview will appear here...</span>';
            } else {
                preview.innerHTML = content;
            }
        }

        // Clear Form
        function clearForm() {
            if (confirm('Are you sure you want to clear all fields?')) {
                document.getElementById('taskForm').reset();
                editor.setData('');
                updatePreview();
            }
        }

    </script>

    <style>
        /* CKEditor Custom Styles */

        .ck-editor__editable {
            min-height: 300px;
            max-height: 500px;
            padding-left: 2.5rem !important;
            padding-right: 1rem !important;
        }

        .ck-editor__editable p {

            margin-bottom: 0.75em;
        }

        /* Preview Styles */
        #preview h1 { font-size: 1.5em; font-weight: bold; margin-bottom: 0.5em; }
        #preview h2 { font-size: 1.25em; font-weight: bold; margin-bottom: 0.5em; }
        #preview h3 { font-size: 1.1em; font-weight: bold; margin-bottom: 0.5em; }
        #preview ul { list-style-type: disc; padding-left: 1.5em; margin-bottom: 0.75em; }
        #preview ol { list-style-type: decimal; padding-left: 1.5em; margin-bottom: 0.75em; }
        #preview blockquote { border-left: 4px solid #e5e7eb; padding-left: 1em; color: #6b7280; font-style: italic; }
        #preview code { background-color: #f3f4f6; padding: 0.2em 0.4em; border-radius: 3px; font-family: monospace; }
        #preview pre { background-color: #f3f4f6; padding: 1em; border-radius: 5px; overflow-x: auto; }
        #preview img { max-width: 100%; height: auto; border-radius: 4px; }
        #preview table { width: 100%; border-collapse: collapse; margin-bottom: 1em; }
        #preview th, #preview td { border: 1px solid #e5e7eb; padding: 0.5em; text-align: left; }
        #preview th { background-color: #f9fafb; }
    </style>

</x-app-layout>
