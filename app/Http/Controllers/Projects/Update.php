<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\UpdateRequest;
use App\Models\Projects;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Update extends Controller
{
    public function index(string $projectId)
    {
        $dataProject = Projects::findOrFail($projectId);
        return view('modules.projects.update', compact('dataProject'));
    }

    public function onSubmit(UpdateRequest $request)
    {
        $projectId = $request->post('project-id');
        $projectName = $request->post('project-name');
        try
        {
            DB::transaction(function () use ($projectId, $projectName) {
                $dataProject = Projects::findOrFail($projectId);
                $dataProject->project = $projectName;
                $dataProject->save();
            });

            return response()
                ->redirectToRoute('project.index')
                ->with('success','Project updated successfully');
        }
        catch (Exception $e)
        {
            Log::error($e->getMessage());
            return response()
                ->redirectToRoute('project.edit',['idProject'=>$projectId])
                ->with('error',"There's something went wrong. Please try again later.");
        }
    }
}
