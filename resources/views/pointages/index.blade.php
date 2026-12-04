@extends('layouts.app')

@section('content')
<div class="mx-auto" style="max-width: 520px;">
    <div class="my-4">
        <div class="horloge" id="horloge">--:--:--</div>
        <div class="date-jour mt-2" id="date-jour"></div>
    </div>

    <div class="panel p-4">
        <form method="POST">
            @csrf
            <label for="matricule" class="form-label fw-medium">Votre matricule</label>
            <input type="text" id="matricule" name="matricule" value="{{ old('matricule') }}"
                   class="form-control form-control-lg @error('matricule') is-invalid @enderror"
                   placeholder="Ex : EMP001" autocomplete="off" autofocus>
            @error('matricule')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <div class="row g-2 mt-3">
                <div class="col-12 col-sm-6">
                    <button type="submit" formaction="{{ route('pointage.arrivee') }}"
                            class="btn btn-arrivee btn-lg w-100">Enregistrer mon arrivée</button>
                </div>
                <div class="col-12 col-sm-6">
                    <button type="submit" formaction="{{ route('pointage.depart') }}"
                            class="btn btn-depart btn-lg w-100">Enregistrer mon départ</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const decalage = {{ now()->timestamp * 1000 }} - Date.now();
    const fuseau = '{{ config('app.timezone') }}';

    function majHorloge() {
        const maintenant = new Date(Date.now() + decalage);
        document.getElementById('horloge').textContent =
            maintenant.toLocaleTimeString('fr-FR', { timeZone: fuseau });
        const date = maintenant.toLocaleDateString('fr-FR', {
            timeZone: fuseau, weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
        });
        document.getElementById('date-jour').textContent = date.charAt(0).toUpperCase() + date.slice(1);
    }
    majHorloge();
    setInterval(majHorloge, 1000);
</script>
@endsection