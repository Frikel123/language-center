@extends('admin.dashboard')

@section('title', 'Edit Professeur')

@section('content')
    <div class="container">
        <h2>Edit Professeur</h2>

        <form action="{{ route('professeurs.update', $professeur) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
            <div class="col-md-6 mt-4">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ $professeur->name }}"
                    required>
            </div>
            <div class="form-group">
                <label for="cin">CIN</label>
                <input type="text" id="cin" name="cin" class="form-control" value="{{ $professeur->cin }}"
                    required>
            </div>
            <div class="form-group">
                <label for="tel">Tel</label>
                <input type="text" id="tel" name="tel" class="form-control" value="{{ $professeur->tel }}"
                    required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ $professeur->email }}"
                    required>
            </div>
            <div class="form-group">
                <label for="image">Profile Image</label>
                <input type="file" id="image" name="image" class="form-control">
                @if ($professeur->image)
                    <img src="{{ asset('storage/' . $professeur->image) }}" alt="{{ $professeur->name }}" width="100">
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            </div>
</div>
        </form>
    </div>
@endsection
