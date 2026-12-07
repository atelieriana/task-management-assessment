<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\DeleteRequest;
use App\Models\Projects;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Delete extends Controller
{
    public function index(int $idProject)
    {
        $dataProject = Projects::findOrFail($idProject);
        return view('modules.projects.delete', compact('dataProject'));
    }

    public function onSubmit(DeleteRequest $request)
    {
        $projectId = $request->post('project-id');
        try
        {
            DB::transaction(function () use ($projectId) {
                $dataProject = Projects::findOrFail($projectId);
                $dataProject->delete();
            });

            return response()
                ->redirectToRoute('project.index')
                ->with('success','Project has been deleted.');
        }
        catch (Exception $e)
        {
            Log::error($e->getMessage());
            return response()
                ->redirectToRoute('project.delete',['idProject'=>$projectId])
                ->with('error',"There was an error while deleting the project. Please try again later.");
        }
    }
}
