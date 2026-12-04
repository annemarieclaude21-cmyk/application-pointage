@extends('layouts.app')

@section('content')
<h1 class="h3 mb-3">Historique des pointages</h1>

<form method="GET" action="{{ route('pointage.historique') }}" class="row g-2 mb-3">
    <div class="col-sm-4 col-md-3">
        <input type="date" name="date" value="{{ request('date') }}" class="form-control" aria-label="Date">
    </div>
    <div class="col-sm-4 col-md-3">
        <input type="text" name="matricule" value="{{ request('matricule') }}"
               class="form-control" placeholder="Matricule" aria-label="Matricule">
    </div>
    <div class="col-sm-4 col-md-4">
        <button class="btn btn-encre">Filtrer</button>
        <a href="{{ route('pointage.historique') }}" class="btn btn-outline-secondary">Réinitialiser</a>
    </div>
</form>

<div class="panel table-responsive">
    <table class="table table-pointage mb-0 align-middle">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Matricule</th>
                <th>Date</th>
                <th>Heure d'arrivée</th>
                <th>Heure de départ</th>
                <th>Durée</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pointages as $pointage)
                <tr>
                    <td>{{ $pointage->employee->nom }}</td>
                    <td>{{ $pointage->employee->prenom }}</td>
                    <td>{{ $pointage->employee->matricule }}</td>
                    <td>{{ \Carbon\Carbon::parse($pointage->date)->format('d/m/Y') }}</td>
                    <td>{{ $pointage->heure_arrivee }}</td>
                    <td>
                        @if ($pointage->heure_depart)
                            {{ $pointage->heure_depart }}
                        @elseif (\Carbon\Carbon::parse($pointage->date)->isToday())
                            <span class="statut-sur-site">Sur site</span>
                        @else
                            <span class="text-muted">Non pointé</span>
                        @endif
                    </td>
                    <td>{{ $pointage->duree ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Aucun pointage pour ces critères.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $pointages->links() }}</div>
@endsection