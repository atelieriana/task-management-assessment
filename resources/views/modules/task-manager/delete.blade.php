@extends('template.app-main')
@section('content')
    <div class="card">
        <div class="card-body">
            @include('template.notification')
            <form action="{{ route('task.delete.submit') }}" method="post" id="project-form">
                @csrf
                <input type="hidden" name="task-id" value="{{ $dataTask->id }}"/>
                <div class="form-group fv-row mb-5">
                    <label class="form-label required" for="project">Project</label>
                    <input type="text" name="project-name" class="form-control" id="project" value="{{ $dataTask->project->project }}" disabled/>
                </div>
                <div class="form-group fv-row">
                    <label class="form-label required" for="task">Task</label>
                    <input type="text" name="task" id="task" value="{{ $dataTask->task }}" class="form-control" disabled/>
                </div>
                <div class="form-group mt-5">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('task-manager') }}">
                            <button type="button" class="btn btn-secondary btn-sm"><i class="fa fa-backspace"></i> Back</button>
                        </a>
                        <button type="submit" class="btn btn-danger ms-auto btn-sm"><i class="fa fa-save"></i> Delete</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
