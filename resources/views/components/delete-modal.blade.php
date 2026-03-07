@props([
    'id' => null,
    'title' => 'Confirm Delete',
    'message' => 'Are you sure? This cannot be undone.',
    'confirmText' => 'Delete',
    'cancelText' => 'Cancel',
    'action' => '',
    'object' => null,
    'buttonClass' => 'text-red-600 hover:text-white hover:bg-red-600',
    'icon' => true,
])

@php
    $modalId = ($id ?? 'delete-' . ($object?->id ?? uniqid())) . '-modal';
    $formAction = $object ? route($action, $object) : $action;
    $displayName = $object?->name ?? $object?->student?->name ?? $object?->title ?? 'Unknown';
@endphp

@if(!$object)
    <span class="text-red-500 text-xs">Error: No object passed</span>
@else
    <button
        type="button"
        onclick="document.getElementById('{{ $modalId }}').showModal()"
        class="{{ $buttonClass }} inline-flex items-center gap-1 transition-colors px-2 py-1 rounded" title="Delete"
    >
        @if($icon)
            <i class="fas fa-trash-alt"></i>
        @endif
        {{ $slot ?? 'Delete' }}
    </button>

    {{-- Modal --}}
    <dialog
        id="{{ $modalId }}"
        class="backdrop:bg-gray-900/50 rounded-xl shadow-2xl p-0 w-full max-w-md open:animate-fade-in"
    >
        <div class="bg-white p-6 text-left">
            <h3 class="text-lg font-bold mb-2 text-gray-900">{{ $title }}</h3>
            <p class="text-gray-600 mb-4">{{ $message }}</p>

            <p class="text-sm bg-gray-100 p-3 rounded mb-4 text-left">
                Deleting: <strong class="text-gray-900">{{ $displayName }}</strong>
            </p>

            <div class="flex justify-end gap-2">
                <button
                    type="button"
                    onclick="document.getElementById('{{ $modalId }}').close()"
                    class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded transition-colors"
                >
                    {{ $cancelText }}
                </button>

                <form action="{{ $formAction }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition-colors"
                    >
                        {{ $confirmText }}
                    </button>
                </form>
            </div>
        </div>
    </dialog>
@endif
