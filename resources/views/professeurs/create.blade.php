@extends('admin.dashboard')

@section('title', 'Add Professeur')

@section('content')
    <div class="container">
        <h2>Add Professeur</h2>
        <form action="{{ route('professeurs.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="cin">CIN</label>
                <input type="text" name="cin" id="cin" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="tel">Tel</label>
                <input type="text" name="tel" id="tel" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
@endsection
