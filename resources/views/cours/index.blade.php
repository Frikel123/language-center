@extends('admin.dashboard')

@section('content')
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="text-primary">Liste des cours</h1>
            <a href="{{ route('cours.create') }}" class="btn btn-primary">Ajouter un cours</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped table-bordered mt-3">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Titre</th>
                        <th scope="col">Description</th>
                        <th scope="col">Professeur</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cours as $cour)
                        <tr>
                            <td>{{ $cour->id }}</td>
                            <td>{{ $cour->title }}</td>
                            <td>{{ $cour->description }}</td>
                            <td>{{ $cour->professeur->name }}</td>
                            <td class="d-flex">
                                <a class="btn btn-success btn-sm mr-2" href="{{ route('cours.edit', $cour->id) }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('cours.destroy', $cour->id) }}" method="POST" onsubmit="return confirm('Voulez-vous supprimer cet enregistrement?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
