<x-app-layout>
    <div class="py-6">
        <div class="container mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Page Header -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-indigo-600 text-center font-bold text-3xl mb-2">
                    <i class="fas fa-user-shield mr-2"></i>Roles & Permissions Management
                </h2>
                <p class="text-center text-gray-500 text-sm">Manage user roles and access permissions</p>
            </div>

            <!-- Create Role -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-plus-circle text-indigo-600 mr-2"></i> Create New Role
                </h3>
                <form method="POST" action="{{ route('roles.store') }}" class="flex gap-4">
                    @csrf
                    <input
                        type="text"
                        name="name"
                        placeholder="Enter role name (e.g., Teacher, HR)"
                        class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        required
                    >
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                        <i class="fas fa-save mr-1"></i> Create Role
                    </button>
                </form>
            </div>

            <!-- Create Permission -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-key text-indigo-600 mr-2"></i> Create New Permission
                </h3>
                <form method="POST" action="{{ route('permissions.store') }}" class="flex gap-4">
                    @csrf
                    <input
                        type="text"
                        name="name"
                        placeholder="Enter permission name (e.g., mark attendance, approve leave)"
                        class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        required
                    >
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition-colors">
                        <i class="fas fa-save mr-1"></i> Create Permission
                    </button>
                </form>
            </div>

            <!-- Roles & Permissions Matrix -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-th-list text-indigo-600 mr-2"></i> Role Permissions Matrix
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Permission</th>
                            @foreach($roles as $role)
                                <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">
                                    {{ ucfirst($role->name) }}
                                    @if(!in_array($role->name, ['admin', 'super-admin']))
                                        <form method="POST" action="{{ route('roles.destroy', $role) }}" class="inline ml-2">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700" onclick="return confirm('Delete this role?')">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @forelse($permissions as $permission)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ str_replace('_', ' ', $permission->name) }}
                                    <form method="POST" action="{{ route('permissions.destroy', $permission) }}" class="inline ml-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-600" onclick="return confirm('Delete this permission?')">
                                            <i class="fas fa-times text-xs"></i>
                                        </button>
                                    </form>
                                </td>
                                @foreach($roles as $role)
                                    <td class="px-4 py-3 text-center">
                                        @if($role->hasPermissionTo($permission->name))
                                            <i class="fas fa-check-circle text-green-500 text-lg"></i>
                                        @else
                                            <i class="fas fa-times-circle text-gray-300 text-lg"></i>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($roles) + 1 }}" class="px-4 py-8 text-center text-gray-500">
                                    No permissions created yet.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Assign Permissions to Role -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <h4 class="text-md font-semibold text-gray-700 mb-3">Assign Permissions to Role</h4>
                    <form method="POST" action="{{ route('roles.permissions.assign', $roles->first()) }}" id="role-permission-form" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Select Role</label>
                                <select name="role_id" id="role-select" class="w-full border border-gray-300 rounded-lg px-3 py-2" onchange="updateRolePermissions(this.value)">
                                    <option value="">__Select__</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Select Permissions</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-48 overflow-y-auto border border-gray-300 rounded-lg p-3" id="permissions-container">
                                    @foreach($permissions as $permission)
                                        <label class="flex items-center space-x-2 cursor-pointer permission-item">
                                            <input type="checkbox"
                                                   name="permissions[]"
                                                   value="{{ $permission->id }}"
                                                   class="rounded text-indigo-600 focus:ring-indigo-500 permission-checkbox"
                                                   data-permission-id="{{ $permission->id }}">
                                            <span class="text-sm text-gray-700">{{ str_replace('_', ' ', $permission->name) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-save mr-1"></i> Update Permissions
                        </button>
                    </form>
                </div>
            </div>

            <!-- Assign Roles to Users -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-user-cog text-indigo-600 mr-2"></i> Assign Roles to Users
                </h3>

                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-left border-collapse">
                        <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Email</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Current Roles</th>
                            <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider text-center">Action</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <span class="font-medium text-gray-900">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-600 text-sm">{{ $user->email }}</td>
                                <td class="px-4 py-3">
                                    @forelse($user->roles as $role)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 mr-1">
                                                {{ ucfirst($role->name) }}
                                            </span>
                                    @empty
                                        <span class="text-gray-400 text-sm">No roles assigned</span>
                                    @endforelse
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button onclick="toggleUserRoles({{ $user->id }})" class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                                        <i class="fas fa-edit mr-1"></i> Edit Roles
                                    </button>
                                </td>
                            </tr>
                            <tr id="user-roles-{{ $user->id }}" class="hidden bg-gray-50">
                                <td colspan="4" class="px-4 py-4">
                                    <form method="POST" action="{{ route('users.roles.assign', $user) }}" class="flex flex-wrap items-center gap-4">
                                        @csrf
                                        <div class="flex flex-wrap gap-3">
                                            @foreach($roles as $role)
                                                <label class="inline-flex items-center space-x-2 bg-white px-3 py-2 rounded-lg border border-gray-300 cursor-pointer hover:border-indigo-500">
                                                    <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                                           {{ $user->hasRole($role->name) ? 'checked' : '' }}
                                                           class="rounded text-indigo-600 focus:ring-indigo-500">
                                                    <span class="text-sm text-gray-700">{{ ucfirst($role->name) }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700 transition-colors">
                                            <i class="fas fa-save mr-1"></i> Save
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Store role permissions data from server
        const rolePermissions = {
            @foreach($roles as $role)
                {{ $role->id }}: [{{ $role->permissions->pluck('id')->join(',') }}],
            @endforeach
        };

        function updateRolePermissions(roleId) {
            // Update form action URL
            const form = document.getElementById('role-permission-form');
            form.action = `/roles/${roleId}/permissions`;

            // Uncheck all permissions first
            document.querySelectorAll('.permission-checkbox').forEach(checkbox => {
                checkbox.checked = false;
            });

            // Get permissions for selected role
            const permissions = rolePermissions[roleId] || [];

            // Check the permissions that belong to this role
            permissions.forEach(permissionId => {
                const checkbox = document.querySelector(`.permission-checkbox[data-permission-id="${permissionId}"]`);
                if (checkbox) {
                    checkbox.checked = true;
                }
            });
        }

        function toggleUserRoles(userId) {
            const row = document.getElementById(`user-roles-${userId}`);
            row.classList.toggle('hidden');
        }

        // Initialize with first role's permissions on page load
        document.addEventListener('DOMContentLoaded', function() {
            const firstRoleId = document.getElementById('role-select').value;
            if (firstRoleId) {
                updateRolePermissions(firstRoleId);
            }
        });
    </script>
</x-app-layout>
