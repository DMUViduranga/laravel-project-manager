<div>

    {{-- Breadcrumb Navigation Button --}}
    <div class="mb-6 flex items-center">
        <a href="{{ route('projects.index') }}"
            wire:navigate
            class="inline-flex items-center gap-2 px-3 py-1.5 bg-gray-50 hover:bg-indigo-50 border border-gray-200 hover:border-indigo-200 text-gray-600 hover:text-indigo-600 rounded-lg text-sm font-medium transition-all duration-200 shadow-sm">

            <span> <- Back to Projects</span>
        </a>
    </div>

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ $project->name }}</h1>
        @if ($project->description)
        <p class="text-gray-500 mt-1">{{ $project->description }}</p>
        @endif

        {{-- Task summary badge --}}
        <div class="mt-3 flex items-center gap-3">

            <span class="inline-flex items-center bg-indigo-50 text-indigo-700 text-sm font-semibold px-3 py-1 rounded-full">
                {{ $project->tasks()->where('is_completed', true)->count() }}/{{ $project->tasks()->count() }} Tasks Completed
            </span>

            @if ($project->tasks()->count() > 0 && $project->tasks()->where('is_completed', true)->count() === $project->tasks()->count())
            <span class="text-green-600 text-sm font-medium"> All done!</span>
            @endif

        </div>
    </div>


    {{-- Success and Error Messages --}}
    @if (session()->has('success'))
    <div wire:key="project-success-msg"
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 3000)"
        class="bg-green-100 border border-green-400 text-green-700 rounded-lg px-4 py-3 mb-4 text-sm font-medium transition-opacity duration-500">
        ✅ {{ session('success') }}
    </div>
    @endif

    @if (session()->has('error'))
    <div wire:key="project-error-msg"
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 3000)"
        class="bg-red-100 border border-red-400 text-red-700 rounded-lg px-4 py-3 mb-4 text-sm font-medium transition-opacity duration-500">
        ❌ {{ session('error') }}
    </div>
    @endif


    {{-- Add Task Form --}}
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 mb-6">
        <h2 class="text-base font-semibold text-gray-700 mb-3">Add New Task</h2>
        <form wire:submit.prevent="addTask" class="flex gap-3">
            <div class="flex-1">
                <input
                    type="text"
                    wire:model="newTaskTitle"
                    placeholder="Enter task title..."
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                @error('newTaskTitle') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2 rounded-lg transition shrink-0">
                Add Task
            </button>
        </form>
    </div>

    {{-- Task List --}}
    @if ($tasks->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
        </svg>
        <p class="text-lg font-medium">No tasks yet.</p>
        <p class="text-sm mt-1">Use the form above to add your first task.</p>
    </div>
    @else
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <ul class="divide-y divide-gray-100">
            @foreach ($tasks as $task)
            <li class="px-5 py-4 flex items-center gap-4 hover:bg-gray-50 transition group" wire:key="task-{{ $task->id }}">

                {{-- Edit Mode --}}
                @if ($editingTaskId === $task->id)
                <form wire:submit.prevent="updateTask" class="flex-1 flex items-center gap-3">
                    <input
                        type="text"
                        wire:model="editTaskTitle"
                        class="flex-1 border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    @error('editTaskTitle') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-1.5 rounded-lg transition">
                        Save
                    </button>
                    <button type="button" wire:click="cancelEditingTask"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-1.5 rounded-lg transition">
                        Cancel
                    </button>
                </form>

                {{-- View Mode --}}
                @else
                {{-- Checkbox --}}
                <input
                    type="checkbox"
                    wire:click="toggleTask({{ $task->id }})"
                    {{ $task->is_completed ? 'checked' : '' }}
                    class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer shrink-0" />

                {{-- Task Title --}}
                <span class="flex-1 text-gray-800 text-sm {{ $task->is_completed ? 'line-through text-gray-400' : '' }}">
                    {{ $task->title }}
                </span>

                {{-- Status badge --}}
                @if ($task->is_completed)
                <span class="text-xs text-green-600 font-medium bg-green-50 px-2 py-0.5 rounded-full">Done</span>
                @else
                <span class="text-xs text-yellow-600 font-medium bg-yellow-50 px-2 py-0.5 rounded-full">Pending</span>
                @endif

                {{-- Action Buttons (shown on hover) --}}
                <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition">
                    <button wire:click="startEditingTask({{ $task->id }})"
                        class="text-yellow-600 hover:text-yellow-800 text-sm font-medium px-2 py-1 rounded hover:bg-yellow-50 transition">
                        Edit
                    </button>
                    <button wire:click="confirmDeleteTask({{ $task->id }})"
                        class="text-red-600 hover:text-red-800 text-sm font-medium px-2 py-1 rounded hover:bg-red-50 transition">
                        Delete
                    </button>
                </div>
                @endif
            </li>
            @endforeach
        </ul>
    </div>
    @endif


    {{-- Custom Delete Confirmation Popup Modal --}}
    @if ($taskToDeleteId)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50 animate-fade-in">
        <div class="bg-white rounded-xl shadow-lg p-6 max-w-sm w-full mx-4 border border-gray-100">
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    ❌
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Are you sure?</h3>
                <p class="text-sm text-gray-500 mb-6">
                    Do you really want to delete this project? This action cannot be undone.
                </p>
            </div>
            <div class="flex gap-3">

                <button type="button" wire:click="$set('taskToDeleteId', null)"
                    class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold py-2 rounded-lg transition">
                    Cancel
                </button>

                <button type="button" wire:click="deleteTask"
                    class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-2 rounded-lg transition shadow-sm">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>
    @endif
</div>