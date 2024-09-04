@extends('admin.dashboard')

@section('content')
<div class="container">
    <h1>Liste des cours</h1>

    <a href="{{ route('cours.create') }}" class="btn btn-primary">Ajouter un cours</a>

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
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
