@extends('template.app-main')
@section('content')
    <div class="card mb-5">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="project">Select Project</label>
                        <select class="form-control" name="project" id="project">
                            <option value="">--- Select Project ---</option>
                            @foreach($listProject as $project)
                                <option value="{{ $project->id }}">{{ $project->project }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="card-task" class="card">
        <div class="card-body">
            @include('template.notification')
            <div class="mb-5">
                <a href="{{ route('task.create') }}">
                    <button type="button" class="btn btn-primary btn-sm"><i class="fa fa-add"></i> Add New Task</button>
                </a>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div id="tasks" class="list-group col">
                        Select Project First
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-script')
    <script>
        $(document).ready(function(){
            $("#project").on('change',()=>{
                axios({
                    url: '/async-request/task-project',
                    method: 'POST',
                    data: {
                        'project-id': $("#project").val()
                    }
                }).then((response)=>{
                    $("#tasks").html("")
                    let editUrlTemplate = "{{ route('task.edit', ['idTask' => ':id']) }}";
                    let deleteUrlTemplate = "{{ route('task.delete', ['idTask' => ':id']) }}";
                    response.data.forEach((element, index) => {
                        let editUrl = editUrlTemplate.replace(':id', element.id);
                        let deleteUrl = deleteUrlTemplate.replace(':id', element.id);
                        list = '<div class="list-group-item" data-id='+element.id+'><i class="fa fa-sort"></i> '+element.task+' ' +
                            '<a href="'+deleteUrl+'" class="float-end">Delete</a> ' +
                            '<span class="float-end">|</span>' +
                            '<a href="'+editUrl+'" class="float-end">Update</a> ' +
                        '</div>'
                        $("#tasks").append(list)
                    });
                }).catch((error)=>{
                    console.error(error)
                })
            });

            $('#tasks').sortable({
                onEnd: function (event) {
                    let idProject = $("#project").val()
                    let idTask = event.item.attributes[1].nodeValue
                    let newPriority = event.newIndex
                    let oldPriority = event.oldIndex
                    try
                    {
                        axios({
                            url: '/async-request/update-task-priority',
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                            },
                            data: {
                                'project-id': idProject,
                                'task-id': idTask,
                                'new-priority': newPriority,
                                'old-priority': oldPriority
                            }
                        });
                    } catch (error) {
                        console.error(error);
                    }
                },
            });
        });
    </script>
@endsection
