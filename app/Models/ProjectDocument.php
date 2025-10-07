<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'document_name',
        'document_path',
        'document_type',
    ];

    public function project() {
        return $this->belongsTo(Project::class);
    }
}
