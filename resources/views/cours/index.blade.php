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
                        <th>Image</th>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Professeur</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="cours_tbody">
                    @foreach ($cours as $cour)
                        <tr>
                            <td>
                                @if ($cour->image)
                                    <img src="{{ Storage::url($cour->image) }}" alt="{{ $cour->title }}" width="50">
                                @else
                                    <img src="{{ asset('storage/images/default-image.jpg') }}" alt="Default Image"
                                        width="50">
                                @endif
                            </td>
                            <td>{{ $cour->title }}</td>
                            <td>{{ $cour->description }}</td>
                            <td>{{ $cour->professeur->name }}</td>
                            <td class="d-flex align-items-center">
                                <a class="btn btn-warning btn-sm mr-2" href="{{ route('cours.edit', $cour->id) }}"
                                    style="height: fit-content;">
                                    Modifier
                                </a>
                                <form action="{{ route('cours.destroy', $cour->id) }}" method="POST"
                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce cours ?');"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $cours->links() }}
        </div>
    </div>
@endsection
