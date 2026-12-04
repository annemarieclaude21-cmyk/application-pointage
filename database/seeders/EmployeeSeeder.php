<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employes = [
            ['nom' => 'ATSE', 'prenom' => 'Nelly', 'matricule' => 'EMP001'],
            ['nom' => 'DJATE', 'prenom' => 'Jefferson', 'matricule' => 'EMP002'],
            ['nom' => 'SEKA', 'prenom' => 'Loic', 'matricule' => 'EMP003'],
            ['nom' => 'OYOU', 'prenom' => 'Ernest', 'matricule' => 'EMP004'],
        ];

        foreach ($employes as $employe) {
            Employee::firstOrCreate(['matricule' => $employe['matricule']], $employe);
        }
    }
}