@extends('layouts.app')

@section('content')
    <div class="container">
        <h3 class="mb-3">User Management</h3>

        <button id="createNewUser" class="btn btn-success mb-3">Add User</button>

        <table id="users-table" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHeading"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="userForm">
                        @csrf
                        <input type="hidden" id="user_id">
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Role</label>
                            <select id="role" name="role" class="form-select" required>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="mb-3 password-field">
                            <label>Password</label>
                            <input type="password" id="password" name="password" class="form-control">
                        </div>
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
            const table = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('users.data') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'role',
                        name: 'role'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // DOM create user
            $('#createNewUser').on('click', function() {
                $('#userForm').trigger("reset");
                $('#modalHeading').html("Add New User");
                $('#password').attr('required', true);
                $('#user_id').val('');
                $('#userModal').modal('show');
            });

            // DOM edit user
            $('body').on('click', '.edit', function() {
                const id = $(this).data('id');
                $.get("{{ url('users') }}/" + id + "/edit", function(data) {
                    $('#modalHeading').html("Edit User");
                    $('#userModal').modal('show');
                    $('#user_id').val(data.id);
                    $('#name').val(data.name);
                    $('#email').val(data.email);
                    $('#role').val(data.role);

                    console.log(data);

                })
            });

            // form submit create & update
            $('#userForm').on('submit', function(e) {
                e.preventDefault();

                const id = $('#user_id').val();
                const url = id ? "{{ url('users') }}/" + id : "{{ route('users.store') }}";
                const type = id ? 'PUT' : 'POST';
                const formData = $(this).serialize();

                $.ajax({
                    url: url,
                    type: type,
                    data: formData,
                    success: function(res) {
                        $('#userModal').modal('hide');
                        table.ajax.reload();
                        alert(res.message);
                    },
                    error: function(xhr) {
                        const errors = xhr.responseJSON.errors;
                        const messages = Object.values(errors).flat().join('\n');
                        alert(messages);
                    }
                });
            })

            // delete user
            $('body').on('click', '.delete', function() {
                const id = $(this).data('id');
                if (confirm("Delete this user?")) {
                    $.ajax({
                        url: "{{ url('users') }}/" + id,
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
