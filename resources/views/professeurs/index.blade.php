@extends('layouts.admin.app')

@section('title', 'Professeurs')

@section('content')
<<<<<<< HEAD
    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Professeurs</h2>
                    <a href="{{ route('professeurs.create') }}" class="btn btn-primary">Add Professeur</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th scope="col">Image</th>
                                <th scope="col">Name</th>
                                <th scope="col">CIN</th>
                                <th scope="col">Tel</th>
                                <th scope="col">Email</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($professeurs as $professeur)
                                <tr>
                                    <td>
                                        @if ($professeur->image)
                                            <img src="{{ asset('storage/' . $professeur->image) }}" alt="{{ $professeur->name }}" class="img-fluid rounded-circle" width="50" height="50">
                                        @else
                                            <img src="{{ asset('storage/images/default-image.jpg') }}" alt="Default Image" class="img-fluid rounded-circle" width="50" height="50">
                                        @endif
                                    </td>
                                    <td>{{ $professeur->name }}</td>
                                    <td>{{ $professeur->cin }}</td>
                                    <td>{{ $professeur->tel }}</td>
                                    <td>{{ $professeur->email }}</td>
                                    <td class="d-flex">
                                        <a href="{{ route('professeurs.edit', $professeur) }}" class="btn btn-warning btn-sm ">Edit</a>
                                        <form action="{{ route('professeurs.destroy', $professeur) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $professeurs->links() }}
                </div>
            </div>
=======
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Professeurs</h2>
            <a href="{{ route('professeurs.create') }}" class="btn btn-primary mb-3 d-block">Add Professeur</a>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>CIN</th>
                    <th>Tel</th>
                    <th>Email</th>
                    <th>Groupe</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($professeurs as $professeur)
                    <tr>
                        <td>
                            @if ($professeur->image)
                                <img src="{{ asset('storage/' . $professeur->image) }}" alt="{{ $professeur->name }}"
                                    width="50" height="50">
                            @else
                                <img src="{{ asset('storage/images/default-image.jpg') }}" alt="Default Image"
                                    width="50" height="50" class="img-fluid img-thumbnail">
                            @endif
                        </td>
                        <td>{{ $professeur->name }}</td>
                        <td>{{ $professeur->cin }}</td>
                        <td>{{ $professeur->tel }}</td>
                        <td>{{ $professeur->email }}</td>
                        <td class="d-flex align-items-center">
                            <a href="{{ route('professeurs.edit', $professeur) }}" class="btn btn-warning mr-2">Edit</a>
                            <form action="{{ route('professeurs.destroy', $professeur) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4">
            {{ $professeurs->links() }}
>>>>>>> 74baf21ad88bb296702c28cf998f98b8a4e87bd6
        </div>
    </div>
@endsection
