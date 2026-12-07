<?php

namespace App\Http\Controllers\Projects;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\CreateRequest;
use App\Models\Projects;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Create extends Controller
{
    public function index()
    {
        return view('modules.projects.create');
    }

    public function onSubmit(CreateRequest $request)
    {
        $projectName = $request->post('project-name');
        try
        {
            DB::transaction(function () use ($projectName) {
                $project = new Projects();
                $project->project = $projectName;
                $project->save();
            });

            return response()
                ->redirectToRoute('project.index')
                ->with('success', 'Project created successfully.');
        }
        catch (Exception $e)
        {
            Log::error($e->getMessage());
            return response()
                ->redirectToRoute('project.create')
                ->with('error', 'Error on creating project');
        }
    }
}
