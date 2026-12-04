<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::orderBy('nom')->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'matricule' => 'required|string|max:50|unique:employees,matricule',
        ], [
            'required' => 'Le champ :attribute est obligatoire.',
            'matricule.unique' => 'Ce matricule existe déjà.',
        ]);

        Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employé enregistré avec succès.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employé supprimé.');
    }
}