
@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>User List App</h1>

    <div class="offset-md-2 col-md-8">
        <div class="card">

            <!-- No Changes Message -->
           
            @if (isset($user))

                <div class="card-header">
                    Update User
                </div>

                <div class="card-body">

                    <!-- Update User Form -->
                    <form action="{{ url('users/update') }}" method="POST" autocomplete="off">
                        @csrf

                        <input type="hidden" name="id" value="{{ $user->id }}">

                        <!-- User Name -->
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name"
                                   class="form-control"
                                   value="{{ $user->name }}">
                        </div>

                        <!-- User Email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="text" name="email"
                                   class="form-control"
                                   value="{{ $user->email }}">
                        </div>

                        <!-- New Password -->
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password"
                                   class="form-control"
                                   autocomplete="new-password">
                        </div>

                        <!-- Update User Button -->
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-plus me-2"></i>Update User
                            </button>
                        </div>
                    </form>

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                </div>

            @else

                <div class="card-header">
                    New User
                </div>

                <div class="card-body">

                    <!-- New User Form -->
                    <form action="{{ url('users/create') }}" method="POST" autocomplete="off">
                        @csrf

                        <!-- User Name -->
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name"
                                   class="form-control"
                                   autocomplete="off">
                        </div>

                        <!-- User Email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="text" name="email"
                                   class="form-control"
                                   autocomplete="off">
                        </div>

                        <!-- User Password -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password"
                                   class="form-control"
                                   autocomplete="new-password">
                        </div>

                        <!-- Add User Button -->
                        <div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-plus me-2"></i>Add User
                            </button>
                        </div>
                    </form>

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                </div>

            @endif

        </div>

        <!-- Current Users -->
        <div class="card mt-4">

            <div class="card-header">
                Current Users
            </div>

            <div class="card-body">
                <table class="table table-striped">

                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>

                                <td>
                                    <!-- Delete User -->
                                    <form action="{{ url('users/delete/' . $user->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf

                                        <button type="submit" class="btn btn-danger">
                                            <i class="fa fa-trash me-2"></i>Delete
                                        </button>
                                    </form>

                                    <!-- Edit User -->
                                    <form action="{{ url('users/edit/' . $user->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf

                                        <button type="submit" class="btn btn-info">
                                            <i class="fa fa-info me-2"></i>Edit
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>
</div>
@endsection
