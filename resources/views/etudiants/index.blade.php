@extends('admin.dashboard')

@section('title', 'Etudiants')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Etudiants</h2>
            <a href="{{ route('etudiants.create') }}" class="btn btn-primary mb-3 d-block">Add Etudiant</a>
        </div>
        
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($etudiants->isEmpty())
            <div class="alert alert-info">No students found.</div>
        @else
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Date of Birth</th>
                        <th>CIN</th>
                        <th>Email</th>
                        <th>Date of Inscription</th>
                        <th>Phone</th>
                        <th>Groupe</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($etudiants as $etudiant)
                        <tr>
                            <td>{{ $etudiant->name }}</td>
                            <td>{{ $etudiant->date_naissance }}</td>
                            <td>{{ $etudiant->cin }}</td>
                            <td>{{ $etudiant->email }}</td>
                            <td>{{ $etudiant->date_ins}}</td>
                            <td>{{ $etudiant->tel }}</td>
                            <td>{{ $etudiant->groupe->name ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-warning">Edit</a>
                                <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" style="display:inline;">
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
                {{ $etudiants->links() }}
            </div>
        @endif
    </div>
@endsection
