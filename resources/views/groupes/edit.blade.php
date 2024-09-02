@extends('admin.dashboard')

@section('title', 'Add Professeur')

@section('content')
    <div class="container">
        <h2>Edit Group</h2>

        <form action="{{ route('groups.update', $group) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group mt-4">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ $group->name }}" required>
                @error('name')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group mt-4">
                <label for="capacite">Capacite</label>
                <input type="number" id="capacite" name="capacite" class="form-control" value="{{ $group->capacite }}"
                    required>
                @error('capacite')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group mt-4">
                <label for="date_debut">Date Debut</label>
                <input type="date" id="date_debut" name="date_debut" class="form-control"
                    value="{{ $group->date_debut }}" required>
                @error('date_debut')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group mt-4">
                <label for="date_fin">Date Fin</label>
                <input type="date" id="date_fin" name="date_fin" class="form-control" value="{{ $group->date_fin }}"
                    required>
                @error('date_fin')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group mt-4">
                <label for="professeur_id">Professeur</label>
                <select id="professeur_id" name="professeur_id" class="form-control" required>
                    <option value="">-- Selectionnez un professeur pour ce groupe --</option>
                    @foreach ($professeurs as $professeur)
                        <option value="{{ $professeur->id }}" @selected($professeur->id === $group->professeur_id)> {{ $professeur->name }}
                        </option>
                    @endforeach
                </select>
                @error('professeur_id')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary mt-4">Update</button>
        </form>
    </div>
@endsection
