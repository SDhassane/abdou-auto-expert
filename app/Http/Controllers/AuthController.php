<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;
use Carbon\Carbon;

class AuthController extends Controller
{
    // 1. Afficher la page avec le champ email
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. Envoyer le lien magique par email
    public function sendMagicLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        // On vérifie que l'utilisateur existe ET qu'il est Super Admin
        if (!$user || $user->role !== 'super_admin') {
            return back()->withErrors(['email' => 'Email non autorisé.']);
        }

        // Générer un token unique
        $token = Str::random(60);
        
        // Sauvegarder le token et son expiration (15 minutes)
        $user->update([
            'magic_token' => $token,
            'magic_token_expires_at' => Carbon::now()->addMinutes(15),
        ]);

        // Envoyer l'email
        Mail::send('emails.magic-link', ['token' => $token, 'user' => $user], function ($message) use ($user) {
            $message->to($user->email);
            $message->subject('Votre lien de connexion sécurisé');
        });

        return back()->with('success', 'Un lien de connexion vous a été envoyé par email !');
    }

    // 3. Connexion via le lien cliqué
    public function loginWithMagicLink($token)
    {
        $user = User::where('magic_token', $token)->first();

        // Vérifier si le token existe et n'est pas expiré
        if (!$user || Carbon::now()->greaterThan($user->magic_token_expires_at)) {
            return redirect('/acces-prive')->withErrors(['email' => 'Lien invalide ou expiré.']);
        }

        // Connecter l'utilisateur
        Auth::login($user);

        // Supprimer le token pour qu'il ne soit plus utilisable (sécurité)
        $user->update([
            'magic_token' => null,
            'magic_token_expires_at' => null,
        ]);

        return redirect('/supadmin');
    }

    // 4. Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}