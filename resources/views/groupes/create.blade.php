@extends('admin.dashboard')

@section('title', 'Add Professeur')

@section('content')
    <div class="container">
        <h2>Add Group</h2>

        <form action="{{ route('groups.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group mt-4">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group mt-4">
                <label for="capacite">Capacite</label>
                <input type="number" id="capacite" name="capacite" class="form-control" value="{{ old('capacite') }}"
                    required>
                @error('capacite')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group mt-4">
                <label for="date_debut">Date Debut</label>
                <input type="date" id="date_debut" name="date_debut" class="form-control" value="{{ old('date_debut') }}"
                    required>
                @error('date_debut')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror
            </div>
            <div class="form-group mt-4">
                <label for="date_fin">Date Fin</label>
                <input type="date" id="date_fin" name="date_fin" class="form-control" value="{{ old('date_fin') }}"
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
                        <option value="{{ $professeur->id }}"> {{ $professeur->name }}
                        </option>
                    @endforeach
                </select>
                @error('professeur_id')
                    <p class="alert alert-danger">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary mt-4">Save</button>
        </form>
    </div>
@endsection
