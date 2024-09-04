@extends('admin.dashboard')

@section('title', 'groupe')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">

            <h2>Groupes</h2>
            <a href="{{ route('groups.create') }}" class="btn btn-primary mb-3 d-block">Add Group</a>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Capacite</th>
                    <th>Date Debut</th>
                    <th>Date Fin</th>
                    <th>Professeur</th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="groups_tbody">
                @foreach ($groupes as $groupe)
                    <tr>
                        <td>{{ $groupe->name }}</td>
                        <td>{{ $groupe->capacite }}</td>
                        <td>{{ $groupe->date_debut }}</td>
                        <td>{{ $groupe->date_fin }}</td>
                        <td>{{ $groupe->professeur->name }}</td>
                        <td>
                            <a href="{{ route('groups.edit', $groupe) }}" class="btn btn-warning">Edit</a>
                            <form action="{{ route('groups.destroy', $groupe) }}" method="POST" style="display:inline;">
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
            {{ $groupes->links() }}
        </div>
    </div>
@endsection
