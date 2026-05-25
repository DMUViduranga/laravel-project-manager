<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{

    use HasFactory;
    
     protected $fillable = ['project_id', 'title', 'is_completed'];

     protected $casts = [
        'is_completed' => 'boolean',
     ]; 

     public function project(): BelongsTo
     {
         return $this->belongsTo(Project::class);
     }
}
