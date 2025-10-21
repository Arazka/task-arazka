@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">Task Management {{ Auth::user()->role }}</h3>

        <button id="createNewTask" class="btn btn-success mb-3">Add Task</button>

        <table id="tasks-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>User</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="taskModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHeading"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="taskForm">
                        @csrf
                        <input type="hidden" id="task_id">
                        <div class="mb-3">
                            <label>Title</label>
                            <input type="text" id="title" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Description</label>
                            <input type="text" id="description" name="description" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-select" required>
                                <option value="to-do">To Do</option>
                                <option value="in-progress">In Progress</option>
                                <option value="done">Done</option>
                            </select>
                        </div>
                        @if (Auth::user()->role === 'admin')
                            <div class="mb-3" id="selectUser">
                                <div class="form-group mb-3">
                                    <label for="user_id">User</label>
                                    <select name="user_id" id="user_id" class="form-control"></select>
                                </div>
                            </div>
                        @endif
                        <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(function() {

            // table
            const table = $('#tasks-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('tasks.data') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'user.name',
                        name: 'user'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // DOM create task
            $('#createNewTask').click(function() {
                $('#modalHeading').html('Add New Task')
                $('#taskForm').trigger('reset')
                $('#task_id').val('')
                $('#taskModal').modal('show')

                $.get("{{ route('tasks.create') }}", function(data) {
                    // console.log('data user: ', data);
                    let options = '<option value="">-- Select User --</option>';
                    data.forEach(user => {
                        options += `<option value="${user.id}">${user.name}</option>`;
                    });
                    $("#user_id").html(options);
                })
            })

            // DOM edit task
            $('body').on('click', '.edit', function() {
                const id = $(this).data('id');
                $.get("{{ url('tasks') }}/" + id + "/edit", function(data) {
                    // console.log(data.task.id);
                    $('#modalHeading').html('Edit Task')
                    $("#task_id").val(data.task.id);
                    $("#title").val(data.task.title);
                    $("#description").val(data.task.description);
                    $("#status").val(data.task.status);

                    if (data.users) {
                        let options = '<option value="">-- Select User --</option>';
                        data.users.forEach(user => {
                            // console.log(user.id);
                            options +=
                                `<option value="${user.id}" ${user.id === data.task.user_id ? 'selected' : ''}>${user.name}</option>`;
                        });
                        $("#user_id").html(options);
                    }

                    $('#taskModal').modal('show');
                })
            })

            // form submit create & edit
            $('#taskForm').on('submit', function(e) {
                e.preventDefault();

                const id = $('#task_id').val();
                const url = id ? "{{ url('tasks') }}/" + id : "{{ route('tasks.store') }}";
                const type = id ? 'PUT' : 'POST';
                const formData = $(this).serialize();

                // console.log(formData);

                $.ajax({
                    url: url,
                    type: type,
                    data: formData,
                    success: function(res) {
                        $('#taskModal').modal('hide');
                        table.ajax.reload();
                        alert(res.message);
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON.errors;
                        const messages = Object.values(errors).flat().join('\n');
                        alert(messages);
                    }
                })
            })

            // delete task
            $('body').on('click', '.delete', function() {
                const id = $(this).data('id');
                if (confirm("Delete this task?")) {
                    $.ajax({
                        url: "{{ url('tasks') }}/" + id,
                        type: "DELETE",
                        success: function(res) {
                            table.ajax.reload();
                            alert(res.message);
                        },
                    })
                }
            })
        });
    </script>
@endsection
