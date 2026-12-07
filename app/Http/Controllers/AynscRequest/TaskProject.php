<?php

namespace App\Http\Controllers\AynscRequest;

use App\Http\Controllers\Controller;
use App\Models\Tasks;
use Illuminate\Http\Request;

class TaskProject extends Controller
{
    public function __invoke(Request $request)
    {
        $projectId = $request->post('project-id');
        $taskList = Tasks::where('tasks.project_id', $projectId)->orderBy('priority')->get();
        return response()->json($taskList);
    }
}
