<x-app-layout>
    <div class="py-2">
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-8 md:px-8 md:py-10">
                <div class="text-center md:text-left mb-6">
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-2">
                        Welcome, {{ auth()->user()->name }}! 👋
                    </h1>
                    <p class="text-indigo-200 text-lg">
                        {{ now()->format('l, F j, Y') }}
                    </p>
                </div>

                <div class="bg-white/10 backdrop-blur-sm rounded-xl border border-white/20 p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="text-indigo-200 text-sm font-medium uppercase tracking-wider">Your Role:</span>
                        @foreach(auth()->user()->roles as $role)
                            <span class="inline-flex items-center px-4 py-1.5 rounded-full bg-white text-indigo-700 font-semibold text-sm shadow-sm">
                        <i class="fas fa-user-tag mr-2"></i>{{ ucfirst($role->name) }}
                    </span>
                        @endforeach
                    </div>

                    <div>
                <span class="text-indigo-200 text-sm font-medium uppercase tracking-wider block mb-3">
                    <i class="fas fa-key mr-1"></i>Your Permissions:
                </span>
                        <div class="flex flex-wrap gap-2">
                            @forelse(auth()->user()->permissions as $permission)
                                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-indigo-500/30 text-white text-sm border border-indigo-400/30">
                            {{ str_replace('_', ' ', $permission->name) }}
                        </span>
                            @empty
                                @foreach(auth()->user()->getPermissionsViaRoles() as $permission)
                                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-indigo-500/30 text-white text-sm border border-indigo-400/30">
                                {{ str_replace('_', ' ', $permission->name) }}
                            </span>
                                @endforeach
                            @endforelse
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
