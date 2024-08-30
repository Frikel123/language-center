@extends('admin.dashboard')

@section('title', 'Professeurs')

@section('content')
    <div class="container">
        <h2>Professeurs</h2>
        <a href="{{ route('professeurs.create') }}" class="btn btn-primary mb-3">Add Professeur</a>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>CIN</th>
                    <th>Tel</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($professeurs as $professeur)
                    <tr>
                        <td>{{ $professeur->name }}</td>
                        <td>{{ $professeur->cin }}</td>
                        <td>{{ $professeur->tel }}</td>
                        <td>{{ $professeur->email }}</td>
                        <td>
                            <a href="{{ route('professeurs.edit', $professeur) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('professeurs.destroy', $professeur) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
