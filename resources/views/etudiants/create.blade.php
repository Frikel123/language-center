@extends('admin.dashboard')

@section('title', 'Add Etudiant')

@section('content')
    <div class="container">
        <h2>Add Professeur</h2>

        <form action="{{ route('etudiants.store',) }}" method="POST" >
            @csrf
            <div class="form-group mt-4">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            
            <div class="form-group mt-4">
                <label for="cin">cin</label>
                <input type="text" id="cin" name="cin" class="form-control" value="{{ old('cin') }}"
                    required>
            </div>
            <div class="form-group mt-4">
                <label for="email">tel</label>
                <input type="tel" id="tel" name="tel" class="form-control" value="{{ old('tel') }}"
                    required>
            </div>
            <div class="form-group mt-4">
                <label for="cin">date_naissance</label>
                <input type="date" id="date_naissance" name="date_naissance" class="form-control" value="{{ old('date_naissance') }}"
                    required>
            </div>
            <div class="form-group mt-4">
                <label for="date_ins">date_inscription</label>
                <input type="date" id="date_ins" name="date_ins" class="form-control" value="{{ old('date_ins') }}"
                    required>
            </div>
            <div class="mb-3">
                <label for="groupe_id" class="form-label">groupe</label>
                <select name="groupe_id" id="groupe_id" class="form-control" required>
                    @foreach($groups as $group)
                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                    @endforeach
                </select>
            </div>
            
           
            <div class="form-group mt-4">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                    required>
            </div>
            
            
           
            <button type="submit" class="btn btn-primary mt-4">Save</button>
        </form>
    </div>
@endsection
