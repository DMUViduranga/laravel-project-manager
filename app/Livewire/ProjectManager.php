<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;
use App\Models\Task;

class ProjectManager extends Component
{
    
    public ?int $projectToDelete = null;

    public bool $showCreateProjectForm = false;

    public String $name = '';

    public String $description = '';

    public ?int $editingProjectId = null;

    public string $editName = '';

    public string $editDescription = '';

    public ?int $selectedProjectId = null;



     //  Create Project
    public function createProject(): void
    {
        $validated = $this->validate([
            'name'        => 'required|min:2|max:255',
            'description' => 'nullable|max:1000',
        ]);

        Project::create($validated);

        $this->name                  = '';
        $this->description           = '';
        $this->showCreateProjectForm = false;

        session()->flash('success', 'Project created successfully!');
    }


     //  Edit Project
    public function startEditingProject(int $projectId): void
    {
        $project                = Project::findOrFail($projectId);
        $this->editingProjectId = $projectId;
        $this->editName         = $project->name;
        $this->editDescription  = $project->description ?? '';
        
    }
    
     //  Update Project
    public function updateProject(): void
    {
        $validated = $this->validate([
            'editName'        => 'required|min:2|max:255',
            'editDescription' => 'nullable|max:1000',
        ]);

        Project::findOrFail($this->editingProjectId)->update([
            'name'        => $this->editName,
            'description' => $this->editDescription,
        ]);

        $this->editingProjectId = null;
        $this->editName         = '';
        $this->editDescription  = '';

        session()->flash('success', 'Project updated successfully!');
    }

    //  Cancel Edit Project
    public function cancelEditingProject(): void
    {
        $this->editingProjectId = null;
        $this->editName         = '';
        $this->editDescription  = '';

    }


    public function confirmDelete(int $projectId): void
    {
        $this->projectToDelete = $projectId;
    }


    public function deleteProject(): void
    {
    if (!$this->projectToDelete) return;

    $project = Project::withCount([
        'tasks as incomplete_count' => fn ($q) => $q->where('is_completed', false),
    ])->findOrFail($this->projectToDelete);

    if ($project->incomplete_count > 0) {
        session()->flash('error', 'Cannot delete project with uncompleted tasks!');
        $this->projectToDelete = null; 
        return;
    }

    if ($this->selectedProjectId === $this->projectToDelete) {
        $this->selectedProjectId = null;
    }

    $project->tasks()->delete();
    $project->delete();

    session()->flash('success', 'Project deleted successfully!');
    
   
    $this->projectToDelete = null; 
    }


    //Render Method
    public function render()
    {
        
        $projects = Project::withCount([
            'tasks',
            'tasks as completed_tasks_count' => fn ($q) => $q->where('is_completed', true),
        ])->latest()->get();

        $selectedProject = $this->selectedProjectId
            ? Project::find($this->selectedProjectId)
            : null;

        $tasks = $this->selectedProjectId
            ? Task::where('project_id', $this->selectedProjectId)->latest()->get()
            : collect();

         return view('livewire.project-manager', compact('projects', 'selectedProject', 'tasks'));
         
    }
}
