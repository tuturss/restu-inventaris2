@extends('layout')

@section('content')
    @if (auth()->check() && auth()->user()->role == 'admin')  
    <h1>Staff Users List</h1>
    
    <div class="d-flex justify-content-end my-3">
        <a href="{{ route('users.export') }}" class="d-flex btn btn-success me-2">export excel</a>
        <button type="button" class="d-flex btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">+ Add</button>
    </div>

    <table class="table table-bordered table-striped table-hover">
        <tr class="text-center">
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        @foreach ($users as $index => $u)
        <tr class="text-center">
            <td>{{ $index + 1 }}</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>
                <div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-danger btn-sm" data-bs-target="#deleteUserModal{{ $u->id }}" data-bs-toggle="modal">
                        Delete
                    </button>

                    <form action="{{ route('users.reset', $u->id) }}" method="POST" onsubmit="return confirm('Reset password user ini?')">
                        @csrf
                        <button class="btn btn-info btn-sm">Reset Password</button>
                    </form>
                </div>
            </td>
        </tr>
        @endforeach
    </table>

    {{-- Modal Add --}}
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="modal-header">
                        <h1 class="modal-title fs-5">Masukan Data</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="col-form-label">Name:</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="col-form-label">Email:</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label class="col-form-label">Role:</label>
                            <select name="role" class="form-select" required>
                                <option selected disabled hidden>Pilih</option>\
                                <option value="admin">Admin</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add</button>
                    </div>

                </div>
            </div>
        </div>
    </form>

     {{-- modal delete --}}
     @foreach ($users as $item)
        <div class="modal fade" id="deleteUserModal{{ $item->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Delete</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Apakah anda yakin ingin menghapus user <strong>{{ $item->name }}</strong> ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <form action="{{ route('users.delete', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" >Delete</button>
                    </form>
                </div>
                </div>
            </div>
        </div>
     @endforeach
    @endif

    @if (auth()->check() && auth()->user()->role == 'staff')
        @php $user = auth()->user(); @endphp

        <div class="text-center">
            <button class="btn btn-warning px-4" data-bs-target="#editUserModal{{ $user->id }}" data-bs-toggle="modal">
                <i class="fas fa-edit me-2"></i>Edit Profile
            </button>
        </div>

        {{-- modal edit --}}
        @foreach ($users as $item)
            <div class="modal fade" id="editUserModal{{ $item->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <form action="{{ route('users.staff.update', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <div class="modal-header">
                                <h5 class="modal-title">Edit User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <div class="mb-3">
                                    <label>Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                                </div>

                                <div class="mb-3">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ $item->email }}" required>
                                </div>

                                <div class="mb-3">
                                    <label>Role</label>
                                    <select name="role" class="form-select" required>
                                        <option value="admin" {{ $item->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="staff" {{ $item->role == 'staff' ? 'selected' : '' }}>Staff</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label>New Password (optional)</label>
                                    <input type="password" name="new_password" class="form-control">
                                    <small class="text-muted">Kosongkan jika tidak ingin ganti password</small>
                                </div>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning">Update</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        @endforeach
    @endif

@endsection