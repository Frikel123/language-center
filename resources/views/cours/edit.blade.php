@extends('admin.dashboard')

@section('title', 'Edit Cours')

@section('content')
    <div class="container">
        <h2>Edit Cours</h2>
<<<<<<< HEAD
        <a href="{{ route('cours.index') }}" class="btn btn-secondary mb-3">Back to List</a>
        
        <form action="{{ route('cours.update', $cours) }}" method="POST" enctype="multipart/form-data">
=======

        <form action="{{ route('cours.update',
         $cours) }}" method="POST">
        <form action="{{ route('professeurs.update', $professeur) }}" method="POST" enctype="multipart/form-data">

>>>>>>> 68bcdf445569ab54c5ffbca292d9a7a9f261c8f3
            @csrf
            @method('PUT')
            <div class="row">
            <div class="col-md-12 mt-4">
            <div class="form-group mt-4">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control" value="{{ $cours->title }}" required>
            </div>
            <div class="form-group mt-4">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control">{{ $cours->description }}</textarea>
            </div>
            <div class="form-group mt-4">
                <label for="professeur_id">Professeur</label>
                <select id="professeur_id" name="professeur_id" class="form-control">
                    @foreach ($professeurs as $professeur)
                        <option value="{{ $professeur->id }}"
                            {{ $cours->professeur_id == $professeur->id ? 'selected' : '' }}>
                            {{ $professeur->name }}
                        </option>
                    @endforeach
                </select>
            </div>
<<<<<<< HEAD
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" id="image" name="image" class="form-control-file">
                @if($cours->image)
                    <img src="{{ asset('storage/' . $cours->image) }}" alt="{{ $cours->title }}" width="100">
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
=======
            <button type="submit" class="btn btn-primary mt-4">Update</button>
<<<<<<< HEAD
            </div>
</div>


=======
>>>>>>> 68bcdf445569ab54c5ffbca292d9a7a9f261c8f3
>>>>>>> 74baf21ad88bb296702c28cf998f98b8a4e87bd6
        </form>
    </div>
@endsection
