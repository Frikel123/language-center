@extends('admin.dashboard')

@section('title', 'Edit Cours')

@section('content')
    <div class="container">
        <h2>Edit Cours</h2>
        <a href="{{ route('cours.index') }}" class="btn btn-secondary mb-3">Back to List</a>
        
        <form action="{{ route('cours.update', $cours) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ $cours->title }}" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control">{{ $cours->description }}</textarea>
            </div>
            <div class="form-group">
                <label for="professeur_id">Professeur</label>
                <select id="professeur_id" name="professeur_id" class="form-control">
                    @foreach($professeurs as $professeur)
                        <option value="{{ $professeur->id }}" {{ $cours->professeur_id == $professeur->id ? 'selected' : '' }}>
                            {{ $professeur->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" id="image" name="image" class="form-control-file">
                @if($cours->image)
                    <img src="{{ asset('storage/' . $cours->image) }}" alt="{{ $cours->title }}" width="100">
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
