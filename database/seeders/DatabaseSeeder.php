<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categorie;
use App\Models\Checkpoint;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Création de l'utilisateur de test (existant)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 2. Catégorie Intérieur
        $interieur = Categorie::create([
            'nom' => 'Intérieur',
            'nombre_points' => 25,
            'description' => 'Confort, équipements et cohérence de l\'usure avec le kilométrage.'
        ]);

        $pointsInterieur = ['Tableau de bord', 'Volant', 'Sièges et plafond', 'Accoudoir', 'Boîte à gants', 'Pommeau de vitesse', 'Ceintures', 'Frein à main', 'Rétroviseur intérieur', 'Traces d\'humidité'];
        foreach ($pointsInterieur as $point) {
            Checkpoint::create(['categorie_id' => $interieur->id, 'nom' => $point]);
        }

        // 3. Catégorie Moteur
        $moteur = Categorie::create([
            'nom' => 'Moteur & mécanique',
            'nombre_points' => 27,
            'description' => 'Vérification des éléments mécaniques et du compartiment moteur.'
        ]);

        $pointsMoteur = ['Niveau d\'huile', 'Liquide de refroidissement', 'Courroie de distribution', 'Batterie', 'Alternateur', 'Fuite d\'huile', 'Turbo', 'Boîte de vitesse'];
        foreach ($pointsMoteur as $point) {
            Checkpoint::create(['categorie_id' => $moteur->id, 'nom' => $point]);
        }

        // 4. Catégorie Carrosserie
        $carrosserie = Categorie::create([
            'nom' => 'Carrosserie & peinture',
            'nombre_points' => 26,
            'description' => 'Pièce par pièce : peinture, mastic, structure et gravité des chocs.'
        ]);

        $pointsCarrosserie = ['Pare-chocs AV', 'Capot', 'Toit', 'Coffre', 'Porte avant G.', 'Porte avant D.', 'Porte arrière G.', 'Porte arrière D.', 'Aile avant G.', 'Aile avant D.'];
        foreach ($pointsCarrosserie as $point) {
            Checkpoint::create(['categorie_id' => $carrosserie->id, 'nom' => $point]);
        }

        // 5. Catégorie Diagnostic électronique
        $diagnostic = Categorie::create([
            'nom' => 'Diagnostic électronique',
            'nombre_points' => 17,
            'description' => 'Détection des défauts électroniques enregistrés.'
        ]);
        
        $pointsDiagnostic = ['Codes défaut moteur', 'Airbag', 'ABS', 'ESP', 'Climatisation', 'Éclairage'];
        foreach ($pointsDiagnostic as $point) {
            Checkpoint::create(['categorie_id' => $diagnostic->id, 'nom' => $point]);
        }
    }
}