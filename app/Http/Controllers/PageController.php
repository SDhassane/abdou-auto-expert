<?php

namespace App\Http\Controllers;

use App\Models\Categorie; // N'oublie pas d'importer le modèle

class PageController extends Controller
{
    public function accueil() 
    { 
        // On récupère toutes les catégories avec leurs points de contrôle
        $categories = Categorie::with('checkpoints')->get();
        
        // On envoie la variable $categories à la vue accueil
        return view('accueil', compact('categories')); 
    }

    // Tu peux garder les autres fonctions si tu en as besoin plus tard, 
    // mais elles ne sont plus utilisées par le menu.
    public function services() { return view('services'); }
    public function contact() { return view('contact'); }
    public function processus() { return view('processus'); }
    public function aPropos() { return view('a-propos'); }
}