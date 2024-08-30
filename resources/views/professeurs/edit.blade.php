@extends('admin.dashboard')

@section('title', 'Edit Professeur')

@section('content')
    <div class="container">
        <h2>Edit Professeur</h2>
        <form action="{{ route('professeurs.update', $professeur) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $professeur->name }}" required>
            </div>
            <div class="form-group">
                <label for="cin">CIN</label>
                <input type="text" name="cin" id="cin" class="form-control" value="{{ $professeur->cin }}" required>
            </div>
            <div class="form-group">
                <label for="tel">Tel</label>
                <input type="text" name="tel" id="tel" class="form-control" value="{{ $professeur->tel }}" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ $professeur->email }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection
