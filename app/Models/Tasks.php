<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tasks extends Model
{
    use SoftDeletes,
        HasFactory;

    protected $table = 'tasks';
    protected $primaryKey = 'id';
    protected $fillable = [
        'project_id',
        'task',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function project()
    {
        return $this->belongsTo(Projects::class,'project_id','id');
    }
}
