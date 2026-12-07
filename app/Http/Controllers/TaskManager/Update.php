<?php

namespace App\Http\Controllers\TaskManager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\UpdateRequest;
use App\Models\Tasks;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Update extends Controller
{
    public function index(string $idTask)
    {
        $dataTask = Tasks::with(['project'])->findOrFail($idTask);
        return view('modules.task-manager.update', compact('dataTask'));
    }

    public function onSubmit(UpdateRequest $request)
    {
        $taskId = $request->post('task-id');
        $task = $request->post('task');

        try
        {
            DB::transaction(function () use ($taskId, $task) {
                $taskData = Tasks::find($taskId);
                $taskData->task = $task;
                $taskData->save();
            });

            return response()
                ->redirectToRoute('task-manager')
                ->with('success', 'Task updated successfully!');
        }
        catch (Exception $exception)
        {
            Log::error($exception->getMessage());
            return response()
                ->redirectToRoute('task.edit',['idTask'=>$taskId])
                ->with('error','Something went wrong!');
        }
    }
}
