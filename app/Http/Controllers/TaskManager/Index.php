<?php

namespace App\Http\Controllers\TaskManager;

use App\Http\Controllers\Controller;
use App\Models\Projects;

class Index extends Controller
{
    public function __invoke()
    {
        $listProject = Projects::all();
        return view('modules.task-manager.index', compact('listProject'));
    }
}
