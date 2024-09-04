@extends('admin.dashboard')

@section('title', 'Etudiants')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-3 mb-md-0 h4">Etudiants</h2>
            <a href="{{ route('etudiants.create') }}" class="btn btn-primary mb-3">Add Etudiant</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($etudiants->isEmpty())
            <div class="alert alert-info">No students found.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th scope="col">Name</th>
                            <th scope="col">Date of Birth</th>
                            <th scope="col">CIN</th>
                            <th scope="col">Email</th>
                            <th scope="col">Date of Inscription</th>
                            <th scope="col">Phone</th>
                            <th scope="col">Groupe</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="etudiants_tbody">
                        @foreach ($etudiants as $etudiant)
                            <tr>
                                <td>{{ $etudiant->name }}</td>
                                <td>{{ $etudiant->date_naissance }}</td>
                                <td>{{ $etudiant->cin }}</td>
                                <td>{{ $etudiant->email }}</td>
                                <td>{{ $etudiant->date_ins }}</td>
                                <td>{{ $etudiant->tel }}</td>
                                <td>{{ $etudiant->groupe->name ?? 'N/A' }}</td>
                                <td class="d-flex justify-content-between align-items-center ">
                                    <a href="{{ route('etudiants.edit', $etudiant) }}"
                                        class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST"
                                        style="display:inline; margin-left:">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $etudiants->links() }}
            </div>
        @endif
    </div>
@endsection
