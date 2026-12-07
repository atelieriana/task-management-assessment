<?php

namespace App\Http\Controllers\TaskManager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\CreateRequest;
use App\Models\Projects;
use App\Models\Tasks;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Create extends Controller
{
    public function index()
    {
        $listProject = Projects::all();
        return view('modules.task-manager.create', compact('listProject'));
    }

    public function onSubmit(CreateRequest $request)
    {
        $projectId = $request->post('project-id');
        $task = $request->post('task');
        $totalTask = Tasks::where('project_id', $projectId)->count();
        try
        {
            DB::transaction(function () use ($projectId, $task, $totalTask) {
                $taskModel = new Tasks();
                $taskModel->project_id = $projectId;
                $taskModel->task = $task;
                $taskModel->priority = $totalTask ?? 0;
                $taskModel->save();
            });

            return response()
                ->redirectToRoute('task-manager')
                ->with('success', 'Task successfully created.');
        }
        catch (Exception $e)
        {
            Log::error($e->getMessage());
            return response()
                ->redirectToRoute('task.create')
                ->with('error', 'Task creation failed.');
        }
    }
}
