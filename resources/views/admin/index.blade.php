@extends('admin.dashboard')

@section('title', 'Admin')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Admin</h2>
            <a href="{{ route('admins.create') }}" class="btn btn-primary mb-3 d-block">Add Admin</a>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table">
            <thead>
                <tr>

                    <th>Name</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="admins_tbody">
                @foreach ($admins as $admin)
                    <tr>

                        <td>{{ $admin->name }}</td>
                        <td>{{ $admin->email }}</td>
                        <td>
                            <a href="{{ route('admins.edit', $admin) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('admins.destroy', $admin) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $admins->links() }}
        </div>
    </div>
@endsection
