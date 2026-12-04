@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Employés</h1>
    <a href="{{ route('employees.create') }}" class="btn btn-encre">Ajouter un employé</a>
</div>

<div class="panel table-responsive">
    <table class="table table-pointage mb-0 align-middle">
        <thead>
            <tr>
                <th>Matricule</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>{{ $employee->matricule }}</td>
                    <td>{{ $employee->nom }}</td>
                    <td>{{ $employee->prenom }}</td>
                    <td class="text-end">
                        <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                              onsubmit="return confirm('Supprimer cet employé et ses pointages ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-4 text-muted">
                        Aucun employé pour l'instant. Ajoutez le premier avec le bouton ci-dessus.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection