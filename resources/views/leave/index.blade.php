<x-app-layout>
<!-- Users Management Page -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <!-- Table Header with Actions -->
    <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 flex items-center">
                <i class="fas fa-clock text-indigo-600 mr-2"></i>
                Leave Management
            </h2>
            <p class="text-sm text-gray-500 mt-1">Manage student leaves</p>
        </div>


        <!-- Search -->
        <form method="GET" action="{{ route('leave.index') }}">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}"  placeholder="Search Leave..."  class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 w-64 transition-all">
                    @if(request('search'))
                        <a href="{{ route('leave.index') }}"
                           class="text-sm text-red-500 ml-2">
                            Clear
                        </a>
                    @endif
                </div>

                <button class="inline-flex items-center px-4 py-3 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors shadow-sm hover:shadow-md">
                  <i class="fas fa-search mr-2"></i>
                </button>
            </div>
        </form>

    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider cursor-pointer hover:text-gray-700">
                    Student <i class="fas fa-sort ml-1 text-gray-400"></i>
                </th>
                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Dates
                </th>
                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Reason
                </th>
                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Status
                </th>
                <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">
                    Actions
                </th>
            </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">

            <!-- Row  -->
            @forelse($leaves as $leave)
                <tr class="hover:bg-gray-50 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                                {{strtoupper(substr($leave->user?->name, 0, 2))}}
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-semibold text-gray-900">{{$leave->user?->name ?? ''}}</div>
                                <div class="text-sm text-gray-500">{{$leave->user?->email ?? ''}}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="ml-4">
                            <div class="text-sm font-semibold text-indigo-500"><span class="text-gray-500">From</span> : {{\Carbon\Carbon::create($leave->from_date)->toFormattedDateString()}}</div>
                            <div class="text-sm text-primary-500"><span class="text-gray-500">To</span> : {{\Carbon\Carbon::create($leave->to_date)->toFormattedDateString()}}</div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <p class="text-sm font-semibold text-gray-500">{{$leave->reason}}</p>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            switch($leave->status) {
                                case 'pending':
                                    $bg = 'bg-yellow-100 text-yellow-800';
                                    $icon = 'fa-person-circle-minus';
                                    break;
                                case 'approved':
                                    $bg = 'bg-green-100 text-green-800';
                                    $icon = 'fa-person-circle-check';
                                    break;
                                case 'rejected':
                                default:
                                    $bg = 'bg-red-100 text-red-800';
                                    $icon = 'fa-person-circle-xmark';
                                    break;
                            }
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $bg }}">
                            <i class="fas {{ $icon }} mr-1 text-xs"></i> {{ $leave->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right cursor-pointer">
                        <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                            @can('leave summary')
                            <a href="{{route('leave.show', $leave->id)}}" class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors" title="View Attendance Summary">
                                <i class="fas fa-eye"></i>
                            </a>
                            @endcan
                            @can('approve leave')
                            <a href="{{route('leave.edit', $leave->id)}}" class="p-2 text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors"  title="Edit Attendance">
                                <i class="fas fa-edit"></i>
                            </a>
                            <x-delete-modal :object="$leave" action="leave.destroy" message="Delete leave record for '{{ $leave->user?->name ?? '' }}'?"/>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                        No Leave record found.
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
                <span class="font-semibold text-gray-900">{{ $leaves->firstItem() }}</span>
                to
                <span class="font-semibold text-gray-900">{{ $leaves->lastItem() }}</span>
                of
                <span class="font-semibold text-gray-900">{{ $leaves->total() }}</span>
                results
            </div>

            <!-- Pagination Buttons Only -->
            <div class="flex items-center justify-center sm:justify-end">
                {{ $leaves->links() }}
            </div>
        </div>
    </div>
</div>

</x-app-layout>
