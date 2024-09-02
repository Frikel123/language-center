@extends('admin.dashboard')

@section('title', 'Professeurs')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Professeurs</h2>
            <a href="{{ route('professeurs.create') }}" class="btn btn-primary mb-3 d-block">Add Professeur</a>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>CIN</th>
                    <th>Tel</th>
                    <th>Email</th>
                    <th>Groupe</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($professeurs as $professeur)
                    <tr>
                        <td>
                            @if ($professeur->image)
                                <img src="{{ asset('storage/' . $professeur->image) }}" alt="{{ $professeur->name }}"
                                    width="50" height="50">
                            @else
                                <img src="{{ asset('storage/images/default-image.jpg') }}" alt="Default Image"
                                    width="50" height="50" class="img-fluid img-thumbnail">
                            @endif
                        </td>
                        <td>{{ $professeur->name }}</td>
                        <td>{{ $professeur->cin }}</td>
                        <td>{{ $professeur->tel }}</td>
                        <td>{{ $professeur->email }}</td>
                        <td>
                            <a href="{{ route('professeurs.edit', $professeur) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('professeurs.destroy', $professeur) }}" method="POST"
                                style="display:inline;">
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
            {{ $professeurs->links() }}
        </div>
    </div>
@endsection
