<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Models\Projects;

class Index extends Controller
{
    public function __invoke()
    {
        $listProject = Projects::with('tasks')->get();
        return view('modules.projects.index', compact('listProject'));
    }
}
