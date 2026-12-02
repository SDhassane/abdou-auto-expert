<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reservation;
use App\Models\WhatsappClick;
use App\Models\Visiteur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SuperAdminController extends Controller
{
    // 1. Dashboard principal
    public function index()
    {
        $totalReservations = Reservation::count();
        $totalWhatsapp = WhatsappClick::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $whatsappClicks = WhatsappClick::latest()->take(10)->get();
        
        // Visiteurs du site (24h)
        $visiteurs24h = Visiteur::where('created_at', '>=', now()->subDay())->count();
        $derniersVisiteurs = Visiteur::latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalReservations', 
            'totalWhatsapp', 
            'totalAdmins',
            'whatsappClicks',
            'visiteurs24h',
            'derniersVisiteurs'
        ));
    }

    // 2. Liste des réservations
    public function reservations()
    {
        $reservations = Reservation::latest()->get();
        return view('admin.reservations', compact('reservations'));
    }

    // 3. Historique WhatsApp
    public function whatsapp()
    {
        $whatsappClicks = WhatsappClick::latest()->get();
        return view('admin.whatsapp', compact('whatsappClicks'));
    }

    // 4. Liste des visiteurs du site (24h)
    public function visiteurs()
    {
        $visiteurs = Visiteur::where('created_at', '>=', now()->subDay())
                                ->latest()
                                ->get();
        
        return view('admin.visiteurs', compact('visiteurs'));
    }

    // 5. Créer un admin
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return redirect()->back()->with('success', 'Admin créé avec succès !');
    }

    // 6. Supprimer un admin
    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            $user->delete();
        }
        return redirect()->back()->with('success', 'Admin supprimé.');
    }
}