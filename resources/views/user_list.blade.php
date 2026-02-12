<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body { background-color: #0b1a30; color: white; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        /* Pagination Dark Mode Override */
        .page-item.disabled .page-link, .page-link { background-color: #162a47; border-color: #2d4a77; color: white; }
        .page-item.active .page-link { background-color: #ffc107; border-color: #ffc107; color: black; }
        .page-link:hover { background-color: #1e3a63; border-color: #4da3ff; color: white; }
    </style>
</head>
<body>
    @include('layouts.admin_header');
    <div class="row" style="margin-top:20px; margin-bottom:20px; container; justify-content:center;">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white"><h3>Users List</h3></div>
                <div class="card-body p-0">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <table class="table table-striped mb-0">
                        <tr>
                            <th>S.No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>role</th>
                            <th>Action</th>
                        </tr>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>
                                <a href="{{ route('edit_user', $user->id) }}" class="btn btn-sm btn-dark">Edit</a>
                                <form action="{{ route('delete_user', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">No users found</td></tr>
                        @endforelse
                    </table>
                    <div class="d-flex justify-content-center mt-3">
                        {{ $users->links() }}
                    </div>
                </div>  
            </div>
        </div>
    </div>
    </div>
     <div class="mb-3 mx-auto"  style="width: 200px; margin-top: 20px;">
        <a href={{ route('admin.dashboard') }} class="btn btn-outline-primary btn-block">
              ← Back to Dashboard
        </a>
    </div>
        </a>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>