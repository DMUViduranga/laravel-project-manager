<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\ProjectManager;
use App\Livewire\TaskManager;

Route::get('/', ProjectManager::class)->name('projects.index');

Route::get('/projects/{project}', TaskManager::class)->name('projects.task');
