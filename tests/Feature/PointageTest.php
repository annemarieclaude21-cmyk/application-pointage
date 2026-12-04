<?php

namespace Tests\Feature;

use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PointageTest extends TestCase
{
    use RefreshDatabase;

    private function employe(): Employee
    {
        return Employee::create([
            'nom' => 'Kouassi',
            'prenom' => 'Awa',
            'matricule' => 'EMP001',
        ]);
    }

    public function test_arrivee_enregistree_une_seule_fois_par_jour(): void
    {
        $this->employe();

        $this->post('/pointage/arrivee', ['matricule' => 'EMP001']);
        $this->post('/pointage/arrivee', ['matricule' => 'EMP001']);

        $this->assertDatabaseCount('pointages', 1);
    }

    public function test_depart_impossible_sans_arrivee(): void
    {
        $this->employe();

        $this->post('/pointage/depart', ['matricule' => 'EMP001']);

        $this->assertDatabaseCount('pointages', 0);
    }

    public function test_matricule_inconnu_refuse(): void
    {
        $this->post('/pointage/arrivee', ['matricule' => 'XXX']);

        $this->assertDatabaseCount('pointages', 0);
    }

    public function test_depart_enregistre_apres_arrivee(): void
    {
        $this->employe();

        $this->post('/pointage/arrivee', ['matricule' => 'EMP001']);
        $this->post('/pointage/depart', ['matricule' => 'EMP001']);

        $this->assertDatabaseMissing('pointages', ['heure_depart' => null]);
    }
}