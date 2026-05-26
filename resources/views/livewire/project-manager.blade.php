<div class="max-w-4xl mx-auto py-8 px-4">

    {{-- Header - Title and Create Button --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Projects</h1>
            <p class="text-gray-400 text-xs mt-0.5">Manage your ongoing projects</p>
        </div>
        <button
            wire:click="$toggle('showCreateProjectForm')"
            class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition">
            {{ $showCreateProjectForm ? '✕ Cancel' : '+ New Project' }}
        </button>
    </div>

    {{-- Message Alerts --}}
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

    {{-- Create Project Form --}}
    @if ($showCreateProjectForm)
    <div class="bg-white border border-indigo-100 rounded-xl shadow-sm p-5 mb-6">
        <h2 class="text-base font-semibold text-gray-700 mb-3">New Project</h2>
        <form wire:submit.prevent="createProject" class="space-y-3">
            <div>
                <input type="text" wire:model="name" placeholder="Project name *"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror

            </div>
            <div>
                <textarea wire:model="description" rows="2" placeholder="Description (optional)"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-2">
                <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-1.5 rounded-lg transition">
                    Create
                </button>
                <button type="button" wire:click="$set('showCreateProjectForm', false)"
                    class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-1.5 rounded-lg transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
    @endif


    {{-- Projects List --}}
    @if ($projects->isEmpty())
    <div class="text-center py-16 bg-white border border-dashed rounded-xl text-gray-400">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
        </svg>
        <p class="font-medium">No projects yet</p>
        <p class="text-xs mt-1">Click "+ New Project" to get started</p>
    </div>
    @else

    {{-- Projects Cards --}}
    <div class="space-y-3">
        @foreach ($projects as $project)
        <div wire:key="project-{{ $project->id }}" class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 hover:border-indigo-200 hover:shadow-md transition">


            @if ($editingProjectId === $project->id)
            <form wire:submit.prevent="updateProject" class="space-y-3">
                <div>
                    <input type="text" wire:model="editName" placeholder="Project name *"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    @error('editName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <textarea wire:model="editDescription" rows="2" placeholder="Description"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-1.5 rounded-lg transition">Save</button>
                    <button type="button" wire:click="cancelEditingProject" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-1.5 rounded-lg transition">Cancel</button>
                </div>
            </form>

            @else
            <div class="flex items-start justify-between gap-3">
                <div class="flex-1 min-w-0">

                    <h3 class="font-semibold text-gray-900 text-lg">
                        <a href="{{ route('projects.task', $project->id) }}" class="hover:text-indigo-600 hover:underline" wire:navigate>
                            {{ $project->name }}
                        </a>
                    </h3>

                    {{-- Project Description and Progress --}}
                    @if ($project->description)
                    <p class="text-gray-400 text-xs mt-1 line-clamp-2">{{ $project->description }}</p>
                    @endif

                    {{-- Progress Bar --}}
                    <div class="mt-3 flex items-center gap-3">
                        <span class="text-xs text-gray-500 font-medium whitespace-nowrap">
                            {{ $project->completed_tasks_count }}/{{ $project->tasks_count }} Tasks Done
                        </span>
                        <div class="flex-1 bg-gray-100 rounded-full h-1.5 max-w-xs">
                            <div class="bg-green-500 h-1.5 rounded-full transition-all duration-300 w-[{{ $project->progress_percentage }}%]"></div>
                        </div>
                    </div>
                </div>

                {{-- Edit and Delete Buttons --}}
                <div class="flex gap-1 shrink-0">
                    <button wire:click="startEditingProject({{ $project->id }})"
                        class="text-yellow-600 hover:bg-yellow-50 text-xs font-medium px-2.5 py-1.5 rounded-lg transition">
                        Edit
                    </button>
                    <button wire:click="confirmDelete({{ $project->id }})" class="text-red-600 hover:text-red-900">
                        Delete
                    </button>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>
    @endif

    {{-- Custom Delete Confirmation Popup Modal --}}
    @if ($projectToDelete)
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

                <button type="button" wire:click="$set('projectToDelete', null)"
                    class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold py-2 rounded-lg transition">
                    Cancel
                </button>

                <button type="button" wire:click="deleteProject"
                    class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-2 rounded-lg transition shadow-sm">
                    Yes, Delete
                </button>
            </div>
        </div>
    </div>
    @endif

</div>