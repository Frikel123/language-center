@extends('layouts.admin.app')

@section('title', 'Professeurs')

@section('content')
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
                        <tbody id="professeurs_tbody">
                            @foreach ($professeurs as $professeur)
                                <tr>
                                    <td>
                                        @if ($professeur->image)
                                            <img src="{{ asset('storage/' . $professeur->image) }}"
                                                alt="{{ $professeur->name }}" class="img-fluid rounded-circle"
                                                width="50" height="50">
                                        @else
                                            <img src="{{ asset('storage/images/default-image.jpg') }}" alt="Default Image"
                                                class="img-fluid rounded-circle" width="50" height="50">
                                        @endif
                                    </td>
                                    <td>{{ $professeur->name }}</td>
                                    <td>{{ $professeur->cin }}</td>
                                    <td>{{ $professeur->tel }}</td>
                                    <td>{{ $professeur->email }}</td>
                                    <td class="d-flex align-items-center">
                                        <a href="{{ route('professeurs.show', $professeur->id) }}"
                                            class="btn btn-info btn-sm d-block mr-2">More...</a>
                                        <a href="{{ route('professeurs.edit', $professeur) }}"
                                            class="btn btn-warning btn-sm d-block mr-2">Edit</a>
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

        </div>
    </div>
@endsection
