<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Project;
use App\Models\Task;

class TaskManager extends Component
{
    public Project $project;
    public string $newTaskTitle = '';
    public ?int $editingTaskId = null;
    public string $editTaskTitle = '';
    public ?int $taskToDeleteId = null;
    public bool $showAddTaskForm = false;

    // mount
    public function mount(Project $project): void
    {
        $this->project = $project;
    }


    // Add Task
    public function addTask(): void
    {
        $this->validate([
            'newTaskTitle' => 'required|min:3|string',
        ]);

        Task::create([
            'project_id' => $this->project->id,
            'title'      => $this->newTaskTitle,
            'is_completed' => false,
        ]);

        $this->newTaskTitle   = '';
        $this->showAddTaskForm  = false;

        session()->flash('success', 'Task added successfully!');
    }


    // check box toggle
    public function toggleTask(int $taskId): void
    {
        $task = Task::where('project_id', $this->project->id)->findOrFail($taskId);
        $task->update(['is_completed' => !$task->is_completed]);
    }


    // Editing Task
    public function startEditingTask(int $taskId): void
    {
        $task = Task::where('project_id', $this->project->id)->findOrFail($taskId);
        $this->editingTaskId  = $taskId;
        $this->editTaskTitle  = $task->title;
    }


    // Update Task
    public function updateTask(): void
    {
        $this->validate([
            'editTaskTitle' => 'required|min:3|string',
        ]);

        $task = Task::where('project_id', $this->project->id)->findOrFail($this->editingTaskId);
        $task->update(['title' => $this->editTaskTitle]);

        $this->editingTaskId  = null;
        $this->editTaskTitle  = '';

        session()->flash('success', 'Task updated successfully!');
    }


    // Cancel Editing
    public function cancelEditingTask(): void
    {
        $this->editingTaskId = null;
        $this->editTaskTitle = '';
    }

    
    // Confirm Delete Task
    public function confirmDeleteTask(int $taskId): void
    {
        $this->taskToDeleteId = $taskId;
    }

    public function deleteTask(): void
    {
        if ($this->taskToDeleteId) {
            $task = Task::where('project_id', $this->project->id)->findOrFail($this->taskToDeleteId);
            $task->delete();

            $this->taskToDeleteId = null; 

            session()->flash('success', 'Task deleted successfully!');
        }
    }



    //Render Method
    public function render()
    {
        $tasks = Task::where('project_id', $this->project->id)->latest()->get();

        return view('livewire.task-manager', [
            'tasks' => $tasks,
            'project' => $this->project,
        ]);
    }
}
