<x-app-layout>
<!-- Users Management Page -->

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

    <!-- Table Header with Actions -->
    <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-users text-indigo-600 mr-2"></i>
                Registered Users
            </h2>
            <p class="text-sm text-gray-500 mt-1">Manage your team members and their account permissions</p>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider cursor-pointer hover:text-gray-700">
                    User <i class="fas fa-sort ml-1 text-gray-400"></i>
                </th>
                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Role
                </th>
                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Registration
                </th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">

            <!-- User Row -->
            @forelse($users as $user)
            <tr class="hover:bg-gray-50 transition-colors group">
                <td class="px-6 py-4">
                    <div class="flex items-center">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                            JD
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-semibold text-gray-900">{{$user->name}}</div>
                            <div class="text-sm text-gray-500">{{$user->email}}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            @if($user->roles && $user->roles->isNotEmpty())
                                <i class="fas fa-shield-alt mr-1 text-xs"></i>
                            @endif
                            {{ $user->roles?->first()?->name ?? 'Not Assigned Yet' }}
                        </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500">
                    <i class="far fa-clock mr-1"></i> {{\Carbon\Carbon::parse($user->date)->format('F Y')}}
                </td>
            </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                        No Users found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <!-- Left: Results Info (Manual) -->
            <div class="text-sm text-gray-600">
                Showing
                <span class="font-semibold text-gray-900">{{ $users->firstItem() }}</span>
                to
                <span class="font-semibold text-gray-900">{{ $users->lastItem() }}</span>
                of
                <span class="font-semibold text-gray-900">{{ $users->total() }}</span>
                results
            </div>

            <!-- Right: Pagination Buttons Only -->
            <div class="flex items-center justify-center sm:justify-end">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
</x-app-layout>
