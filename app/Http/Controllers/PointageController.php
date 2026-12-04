<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Pointage;
use Illuminate\Http\Request;

class PointageController extends Controller
{
    public function index()
    {
        return view('pointages.index');
    }

    public function arrivee(Request $request)
    {
        $request->validate(['matricule' => 'required|string']);

        $employee = Employee::where('matricule', $request->matricule)->first();

        if (!$employee) {
            return back()->withInput()->with('error', 'Matricule inconnu : cet employé n\'est pas enregistré.');
        }

        $aujourdhui = now()->toDateString();

        $dejaPointe = Pointage::where('employee_id', $employee->id)
            ->where('date', $aujourdhui)
            ->exists();

        if ($dejaPointe) {
            return back()->with('error', "Une arrivée a déjà été enregistrée aujourd'hui pour {$employee->prenom} {$employee->nom}.");
        }

        try {
    Pointage::create([
        'employee_id' => $employee->id,
        'date' => $aujourdhui,
        'heure_arrivee' => now()->toTimeString(),
    ]);
 } catch (\Illuminate\Database\UniqueConstraintViolationException $e) {
    return back()->with('error', "Une arrivée a déjà été enregistrée aujourd'hui.");
 }
        return back()->with('success', "Arrivée enregistrée pour {$employee->prenom} {$employee->nom} à " . now()->format('H:i:s') . '.');
    }

    public function depart(Request $request)
    {
        $request->validate(['matricule' => 'required|string']);

        $employee = Employee::where('matricule', $request->matricule)->first();

        if (!$employee) {
            return back()->withInput()->with('error', 'Matricule inconnu : cet employé n\'est pas enregistré.');
        }

        $pointage = Pointage::where('employee_id', $employee->id)
            ->where('date', now()->toDateString())
            ->first();

        if (!$pointage) {
            return back()->with('error', "Aucune arrivée enregistrée aujourd'hui : impossible de pointer le départ.");
        }

        if ($pointage->heure_depart) {
            return back()->with('error', "Le départ a déjà été enregistré aujourd'hui.");
        }

        $pointage->update(['heure_depart' => now()->toTimeString()]);

        return back()->with('success', "Départ enregistré pour {$employee->prenom} {$employee->nom} à " . now()->format('H:i:s') . '.');
    }

 public function historique(Request $request)
{
     $query = Pointage::with('employee')
        ->orderByDesc('date')
        ->orderByDesc('heure_arrivee');

    if ($request->filled('date')) {
        $query->where('date', $request->date);
    }

    if ($request->filled('matricule')) {
        $query->whereHas('employee', function ($q) use ($request) {
            $q->where('matricule', 'like', '%' . $request->matricule . '%');
        });
    }

    $pointages = $query->paginate(15)->withQueryString();

    return view('pointages.historique', compact('pointages'));
}
}