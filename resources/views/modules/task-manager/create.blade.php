@extends('template.app-main')
@section('content')
    <div class="card">
        <div class="card-body">
            @include('template.notification')
            <form action="{{ route('task.create.submit') }}" method="post" id="project-form">
                @csrf
                <div class="form-group fv-row mb-5">
                    <label class="form-label required" for="project">Project</label>
                    <select name="project-id" class="form-control" id="project">
                        <option value="">--- Select Project ---</option>
                        @foreach($listProject as $project)
                            <option value="{{ $project->id }}">{{ $project->project }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group fv-row">
                    <label class="form-label required" for="task">Task</label>
                    <input type="text" name="task" id="task" class="form-control"/>
                </div>
                <div class="form-group mt-5">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('task-manager') }}">
                            <button type="button" class="btn btn-secondary btn-sm"><i class="fa fa-backspace"></i> Back</button>
                        </a>
                        <button type="submit" class="btn btn-primary ms-auto btn-sm"><i class="fa fa-save"></i> Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
