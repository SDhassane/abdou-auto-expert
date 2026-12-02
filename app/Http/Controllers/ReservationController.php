<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function store(Request $request)
    {
        // 1. Valider les données du formulaire
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'telephone' => 'required|string|max:20',
            'ville' => 'required|string|max:255',
            'voiture' => 'nullable|string|max:255',
            'date_souhaitee' => 'nullable|date',
            'pack_id' => 'nullable|string|max:50',
            'total' => 'nullable|integer', // 👈 Ajout de la validation pour le total
        ]);

        Reservation::create([
            'nom' => $validated['nom'],
            'telephone' => $validated['telephone'],
            'ville' => $validated['ville'],
            'voiture' => $validated['voiture'] ?? 'Non spécifié',
            'date_souhaitee' => $validated['date_souhaitee'] ?? null,
            'pack_id' => $validated['pack_id'] ?? 'basique',
            'total' => $validated['total'] ?? 0, 
            'statut' => 'en_attente',
        ]);

        // 3. Rediriger avec un message de succès
        return redirect()->back()->with('success', 'Votre demande a bien été envoyée ! Nous vous contacterons très vite.');
    }
}