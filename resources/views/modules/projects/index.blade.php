@extends('template.app-main')
@section('content')
    <div class="card">
        <div class="card-body">
            @include('template.notification')
            <div class="mb-5">
                <a href="{{ route('project.create') }}">
                    <button type="button" class="btn btn-primary btn-sm"><i class="fa fa-add"></i> Add New Project</button>
                </a>
            </div>
            <table id="dt-project-list" class="table table-bordered table-striped table-row-bordered gy-5 gs-7">
                <thead>
                    <tr class="fw-semibold fs-6 text-gray-800">
                        <th>Project</th>
                        <th>Total Task</th>
                        <th width="30%">Action</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($listProject as $project)
                    <tr>
                        <td>{{ $project->project }}</td>
                        <td>{{ $project->tasks->count() }}</td>
                        <td>
                            <a href="{{ route('project.edit', ['idProject' => $project->id]) }}">
                                <button type="button" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Update</button>
                            </a>
                            <a href="{{ route('project.delete',['idProject' => $project->id]) }}">
                                <button type="button" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Delete</button>
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>
        $(document).ready(function(){
            $("#dt-project-list").DataTable()
        });
    </script>
@endsection
