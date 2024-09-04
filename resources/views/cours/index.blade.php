@extends('admin.dashboard')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Liste des cours</h1>
            <a href="{{ route('cours.create') }}" class="btn btn-primary d-block">Ajouter un cours</a>
        </div>

        @if (session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

<<<<<<< HEAD
    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Titre</th>
                <th>Description</th>
                <th>Professeur</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cours as $cour)
                <tr>
                    <td>{{ $cour->id }}</td>
                    <td>
                            @if($cour->image)
                                <img src="{{ asset('storage/' . $cour->image) }}" alt="{{ $cour->title }}" width="50">
                            @else
                                <img src="{{ asset('storage/images/default-image.jpg') }}" alt="Default Image" width="50">
                            @endif
                        </td>
                    <td>{{ $cour->title }}</td>
                    <td>{{ $cour->description }}</td>
                    <td>{{ $cour->professeur->name }}</td>
                    <td>
                        <a href="{{ route('cours.edit', $cour->id) }}" class="btn btn-warning">Modifier</a>
                        <form action="{{ route('cours.destroy', $cour->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?');">Supprimer</button>
                        </form>
                    </td>
=======
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Professeur</th>
                    <th>Actions</th>
>>>>>>> 68bcdf445569ab54c5ffbca292d9a7a9f261c8f3
                </tr>
            </thead>
            <tbody>
                @foreach ($cours as $cour)
                    <tr>
                        <td>{{ $cour->id }}</td>
                        <td>{{ $cour->title }}</td>
                        <td>{{ $cour->description }}</td>
                        <td>{{ $cour->professeur->name }}</td>
                        <td>
                            <a class="btn-sm btn-success" href="{{ route('cours.edit', $cour->id) }}"><i
                                    class="fa-solid fa-pen-to-square"></i></a>

                            <a class="btn-sm btn-danger" href="{{ route('cours.destroy', $cour->id) }}"
                                onclick="return confirm('voulez vous supprimer ce enregistrement?')"><i
                                    class="fa-solid fa-trash"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
