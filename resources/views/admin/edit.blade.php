@extends('admin.dashboard')

@section('title', 'Edit Professeur')

@section('content')
    <div class="container">
        <h2>Edit Professeur</h2>
        <form action="{{ route('admins.update', $admin) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group mt-4">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $admin->name }}" required>
            </div>

            <div class="form-group mt-4">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ $admin->email }}"
                    required>
            </div>

            <button type="submit" class="btn btn-primary mt-4">Update</button>
        </form>
    </div>
@endsection
