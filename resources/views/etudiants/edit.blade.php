@extends('admin.dashboard')

@section('title', 'Edit Étudiant')

@section('content')
    <div class="container">
        <h2>Edit Étudiant</h2>

        <form action="{{ route('etudiants.update', $etudiant) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Name Field -->
            <div class="form-group mt-4">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $etudiant->name) }}" required>
            </div>

            <!-- Date of Birth Field -->
            <div class="form-group mt-4">
                <label for="date_naissance">Date of Birth</label>
                <input type="date" id="date_naissance" name="date_naissance" class="form-control" value="{{ old('date_naissance', $etudiant->date_naissance) }}" required>
            </div>

            <!-- CIN Field -->
            <div class="form-group mt-4">
                <label for="cin">CIN</label>
                <input type="text" id="cin" name="cin" class="form-control" value="{{ old('cin', $etudiant->cin) }}" required>
            </div>

            <!-- Email Field -->
            <div class="form-group mt-4">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $etudiant->email) }}" required>
            </div>

            <!-- Phone Field -->
            <div class="form-group mt-4">
                <label for="tel">Phone</label>
                <input type="text" id="tel" name="tel" class="form-control" value="{{ old('tel', $etudiant->tel) }}" required>
            </div>

            <!-- Date of Inscription Field -->
            <div class="form-group mt-4">
                <label for="date_ins">Date of Inscription</label>
                <input type="date" id="date_ins" name="date_ins" class="form-control" value="{{ old('date_ins', $etudiant->date_ins) }}" required>
            </div>

            <!-- Groupe Field -->
            <div class="form-group mt-4">
                <label for="groupe_id">Groupe</label>
                <select id="groupe_id" name="groupe_id" class="form-control" required>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}" {{ $etudiant->groupe_id == $group->id ? 'selected' : '' }}>
                            {{ $group->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary mt-4">Update Étudiant</button>
        </form>
    </div>
@endsection
