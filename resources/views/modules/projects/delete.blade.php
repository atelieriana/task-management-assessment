@extends('template.app-main')
@section('content')
    <div class="card">
        <div class="card-body">
            @include('template.notification')
            <form action="{{ route('project.delete.submit') }}" method="post" id="project-form">
                @csrf
                <input type="hidden" name="project-id" value="{{ $dataProject->id }}"/>
                <div class="form-group fv-row">
                    <label class="form-label required" for="project-name">Project Name</label>
                    <input type="text" name="project-name" id="project-name" class="form-control" value="{{ $dataProject->project }}" disabled/>
                </div>
                <div class="form-group mt-5">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('project.index') }}">
                            <button type="button" class="btn btn-secondary btn-sm"><i class="fa fa-backspace"></i> Back</button>
                        </a>
                        <button type="submit" class="btn btn-danger ms-auto btn-sm"><i class="fa fa-trash"></i> Delete</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@section('custom-script')

@endsection
