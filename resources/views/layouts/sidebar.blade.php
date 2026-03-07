<!-- Sidebar -->
<aside
    :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}"
    class="fixed top-0 left-0 z-30 h-full w-64 bg-white border-r border-gray-200 transform transition-transform duration-300 ease-in-out lg:translate-x-0 overflow-y-auto flex flex-col"
>
    <!-- Sidebar Header -->
    <div class="flex items-center justify-between h-16 px-6 border-b border-gray-200 bg-white shrink-0">
        <div class="shrink-0 flex items-center">
            <a href="{{ route('dashboard') }}" class="flex items-center">
                <x-application-logo class="block h-9 w-auto fill-current text-indigo-600" />
                <span class="ml-2 text-xl font-bold text-gray-800 hidden lg:block">{{ config('app.name', 'AMS') }}</span>
            </a>
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100">
            <i class="fas fa-times text-lg"></i>
        </button>
    </div>

    <!-- Sidebar Navigation -->
    <div class="py-4 px-3 flex-1 overflow-y-auto">

        <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 mb-3 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
            <i class="fas fa-home w-5 mr-3 {{ request()->routeIs('dashboard') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
            {{ __('Dashboard') }}
        </a>

        <!-- Admin Group -->
        @role('admin|teacher|hr')
        <div class="mb-6">
            <h3 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                <i class="fas fa-shield-alt mr-1"></i> {{ __('Admin') }}
            </h3>
            <nav class="space-y-1">
                @role('admin')
                <a href="{{route('users.index')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('users.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-users w-5 mr-3 {{ request()->routeIs('users.index') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Registered Users') }}
                </a>
                @endrole
                @role('admin|teacher')
                <a href="{{route('attendance.index')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('attendance.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-clock w-5 mr-3 {{ request()->routeIs('attendance.index') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Attendance Management') }}
                </a>
                @endrole
                @role('admin|teacher|hr')
                <a href="{{route('leave.index')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('leave.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-umbrella-beach w-5 mr-3 {{ request()->routeIs('leave.index') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Leaves') }}
                </a>
                @endrole
                @role('admin|hr')
                <a href="{{route('attendance.report')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('attendance.report') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-file-alt w-5 mr-3 {{ request()->routeIs('attendance.report') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Attendance Report') }}
                </a>
                @endrole
                @role('admin|teacher|hr')
                <a href="{{route('attendance.grading')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('attendance.grading') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-graduation-cap w-5 mr-3 {{ request()->routeIs('attendance.grading') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Grading') }}
                </a>
                @endrole
                @role('admin')
                <a href="{{route('tasks.index')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('tasks.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-tasks w-5 mr-3 {{ request()->routeIs('tasks.index') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Task Management') }}
                </a>
                @endrole
                @role('admin')
                <a href="{{route('roles-permissions.index')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('roles-permissions.index') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-user-shield w-5 mr-3 {{ request()->routeIs('roles-permissions.index') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Roles & Permissions') }}
                </a>
                @endrole
            </nav>
        </div>
        @endrole
        <!-- Users Group -->
        @role('student')
        <div class="mb-6">
            <h3 class="px-3 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">
                <i class="fas fa-user mr-1"></i> {{ __('Users') }}
            </h3>
            <nav class="space-y-1">
                <a href="{{route('attendance.student-attendance')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('attendance.student-attendance') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-fingerprint w-5 mr-3 {{ request()->routeIs('attendance.student-attendance') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Attendance') }}
                </a>

                <a href="{{route('leave.create')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('leave.create') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-calendar-minus w-5 mr-3 {{ request()->routeIs('leave.create') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Leave') }}
                </a>

                <a href="{{route('tasks.create')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('tasks.create') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-tasks w-5 mr-3 {{ request()->routeIs('tasks.create') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Tasks') }}
                </a>

                <a href="{{route('profile.edit')}}" class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors {{ request()->routeIs('profile.edit') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="fas fa-id-card w-5 mr-3 {{ request()->routeIs('profile.edit') ? 'text-indigo-500' : 'text-gray-400' }}"></i>
                    {{ __('Profile') }}
                </a>
            </nav>
        </div>
        @endrole
    </div>

    <!-- User Profile Summary (Bottom of Sidebar) -->
    <div class="shrink-0 mt-auto pt-4 border-t border-gray-200 bg-gray-50">
        <div class="flex items-center px-4 py-3">
            <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                <i class="fas fa-user text-indigo-600"></i>
            </div>
            <div class="ml-3 min-w-0">
                <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name ?? 'User' }}</p>
                <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email ?? 'user@example.com' }}</p>
            </div>
        </div>
    </div>
</aside>
