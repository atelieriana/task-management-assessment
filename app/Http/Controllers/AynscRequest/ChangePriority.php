<?php

namespace App\Http\Controllers\AynscRequest;

use App\Http\Controllers\Controller;
use App\Models\Tasks;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ChangePriority extends Controller
{
    public function __invoke(Request $request)
    {
        try
        {
            DB::transaction(function () use ($request) {
                // Change Old Priority
                $dataTask = Tasks::where('priority', $request->post('new-priority'))
                    ->where('project_id', $request->post('project-id'))
                    ->whereNull('deleted_at')
                    ->first();
                $dataTask->priority = $request->post('old-priority');
                $dataTask->save();

                // Change New Priority
                $dataTask = Tasks::where('id', $request->post('task-id'))
                    ->where('project_id', $request->post('project-id'))
                    ->whereNull('deleted_at')
                    ->first();
                $dataTask->priority = $request->post('new-priority');
                $dataTask->save();
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Priority updated successfully!'
            ]);
        }
        catch (Exception $e)
        {
            Log::error($e->getMessage());
            return response()
                ->json([
                    'status' => 'error',
                    'message' => "Something went wrong"
                ]);
        }
    }
}
