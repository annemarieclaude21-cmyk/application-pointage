@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Ajouter un employé</h1>

<form action="{{ route('employees.store') }}" method="POST" class="panel p-4" style="max-width: 520px;">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input type="text" name="nom" value="{{ old('nom') }}"
               class="form-control @error('nom') is-invalid @enderror">
        @error('nom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Prénom</label>
        <input type="text" name="prenom" value="{{ old('prenom') }}"
               class="form-control @error('prenom') is-invalid @enderror">
        @error('prenom')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Matricule</label>
        <input type="text" name="matricule" value="{{ old('matricule') }}"
               class="form-control @error('matricule') is-invalid @enderror">
        @error('matricule')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('employees.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection