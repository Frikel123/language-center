@extends('admin.dashboard')

@section('content')
<div class="container">
    <h1>Ajouter un cours</h1>

    <form action="{{ route('cours.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-12 mt-4">
        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label for="professeur_id" class="form-label">Professeur</label>
            <select name="professeur_id" id="professeur_id" class="form-control" required>
                @foreach($professeurs as $professeur)
                    <option value="{{ $professeur->id }}">{{ $professeur->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
                <label for="image">Image</label>
                <input type="file" id="image" name="image" class="form-control-file">
            </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
</div>
    </form>
</div>
@endsection
