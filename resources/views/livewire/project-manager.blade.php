<div class="max-w-4xl mx-auto py-8 px-4">

    {{-- Header - Title and Create Button --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Projects</h1>
            <p class="text-gray-400 text-xs mt-0.5">Manage your ongoing projects</p>
        </div>
        <button
            wire:click="$set('showCreateProjectForm', true)"
            class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow transition flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            New Project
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
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-1/2">Project Details</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider w-1/3">Status</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider w-24">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach ($projects as $project)
                    <tr wire:key="project-tr-{{ $project->id }}" class="hover:bg-gray-50/75 transition group">

                        {{-- Row in View Mode --}}

                        <td class="px-6 py-4">
                            <div class="truncate max-w-md">
                                <a href="{{ route('projects.task', $project->id) }}" class="font-semibold text-gray-900 hover:text-indigo-600 hover:underline text-base" wire:navigate>
                                    {{ $project->name }}
                                </a>
                                @if ($project->description)
                                <p class="text-gray-400 text-xs mt-0.5 line-clamp-1 font-normal">{{ $project->description }}</p>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-1 max-w-xs">
                                <span class="text-sm text-gray-600 font-medium whitespace-nowrap">
                                    {{ $project->completed_tasks_count }}/{{ $project->tasks_count }} Tasks Done
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Edit Icon Button --}}
                                <button wire:click="startEditingProject({{ $project->id }})" title="Edit Project"
                                    class="p-1.5 text-yellow-600 hover:text-yellow-700 hover:bg-yellow-50 rounded-md transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                {{-- Delete Icon Button --}}
                                <button wire:click="confirmDelete({{ $project->id }})" title="Delete Project"
                                    class="p-1.5 text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif


    {{-- Create Project Modal Form --}}
    @if ($showCreateProjectForm)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50 transition-opacity">
        <div class="bg-white rounded-xl shadow-lg p-6 max-w-md w-full mx-4 border border-gray-100 animate-fade-in">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Add New Project</h2>
                <button type="button" wire:click="$set('showCreateProjectForm', false)" class="text-gray-400 hover:text-gray-600 text-xl font-bold">
                    &times;
                </button>
            </div>

            <form wire:submit.prevent="createProject" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Project Name *</label>
                    <input type="text" wire:model="name" placeholder="Enter project name..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                    <textarea wire:model="description" rows="3" placeholder="Enter project description..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                    @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-3 justify-end pt-2">
                    <button type="button" wire:click="$set('showCreateProjectForm', false)"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition shadow-sm">
                        Create Project
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- Edit Project Modal Form --}}
    @if ($editingProjectId)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50 transition-opacity">
        <div class="bg-white rounded-xl shadow-lg p-6 max-w-md w-full mx-4 border border-gray-100 animate-fade-in">

            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Edit Project</h2>
                <button type="button" wire:click="cancelEditingProject" class="text-gray-400 hover:text-gray-600 text-xl font-bold">
                    &times;
                </button>
            </div>

            <form wire:submit.prevent="updateProject" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Project Name *</label>
                    <input type="text" wire:model="editName" placeholder="Project name *"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    @error('editName') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                    <textarea wire:model="editDescription" rows="3" placeholder="Description (Optional)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                </div>

                <div class="flex gap-3 justify-end pt-2">
                    <button type="button" wire:click="cancelEditingProject"
                        class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-2 rounded-lg transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white text-sm font-semibold px-5 py-2 rounded-lg transition shadow-sm">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- Custom Delete Confirmation Popup Modal --}}
    @if ($projectToDelete)
    <div class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50 animate-fade-in">
        <div class="bg-white rounded-xl shadow-lg p-6 max-w-sm w-full mx-4 border border-gray-100">
            <div class="text-center">


                @if ($hasIncompleteTasks)
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100 mb-4 text-xl">
                    ⚠️
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Cannot Delete Project</h3>
                <p class="text-sm text-gray-500 mb-6">
                    This project has incomplete tasks. Please complete all tasks before deleting.
                </p>
                @else

                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    ❌
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Are you sure?</h3>
                <p class="text-sm text-gray-500 mb-6">
                    Do you really want to delete this project? This action cannot be undone.
                </p>
                @endif

            </div>
            <div class="flex gap-3">

                <button type="button" wire:click="$set('projectToDelete', null)"
                    class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold py-2 rounded-lg transition">
                    Cancel
                </button>

                @if (!$hasIncompleteTasks)
                <button type="button" wire:click="deleteProject"
                    class="w-full bg-red-600 hover:bg-red-700 text-white text-sm font-semibold py-2 rounded-lg transition shadow-sm">
                    Yes, Delete
                </button>
                @endif
            </div>
        </div>
    </div>
    @endif

</div>