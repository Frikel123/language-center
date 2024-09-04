@extends('admin.dashboard')

@section('title', 'Add Professeur')

@section('content')
    <div class="container">
        <h2>Add Professeur</h2>

        <form action="{{ route('professeurs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group mt-4">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="form-group mt-4">
                <label for="cin">CIN</label>
                <input type="text" id="cin" name="cin" class="form-control" value="{{ old('cin') }}"
                    required>
            </div>
            <div class="form-group mt-4">
                <label for="tel">Tel</label>
                <input type="text" id="tel" name="tel" class="form-control" value="{{ old('tel') }}"
                    required>
            </div>
            <div class="form-group mt-4">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                    required>
            </div>
            <div class="form-group mt-4">
                <label for="image">Image</label>
                <input type="file" id="image" name="image" class="form-control-file">
            </div>
            
            <button type="submit" class="btn btn-primary mt-4">Save</button>
        </form>
    </div>
@endsection
