<?php

namespace App\Http\Controllers\TaskManager;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\DeleteRequest;
use App\Models\Tasks;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Delete extends Controller
{
    public function index(string $idTask)
    {
        $dataTask = Tasks::with(['project'])->findOrFail($idTask);
        return view('modules.task-manager.delete', compact('dataTask'));
    }

    public function onSubmit(DeleteRequest $request)
    {
        $taskId = $request->post('task-id');

        try
        {
            DB::transaction(function () use ($taskId) {
                $taskData = Tasks::find($taskId);
                $taskData->delete();
            });

            return response()
                ->redirectToRoute('task-manager')
                ->with('success', 'Task delete successfully!');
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
