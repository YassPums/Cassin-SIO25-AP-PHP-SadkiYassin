<?php

class ClasseController
{
    public function index(): void
    {
        // Données temporaires pour tester le MVC
        $classes = [
            [
                'idClasse' => 1,
                'nomClasse' => 'SIO1',
                'anneeScolaire' => '2026-2027'
            ],
            [
                'idClasse' => 2,
                'nomClasse' => 'SIO2',
                'anneeScolaire' => '2026-2027'
            ]
        ];

        // Charger la vue
        require __DIR__ . '/../Views/admin/classes/index.php';
    }
}
