<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        if (in_array($locale, ['fr', 'en', 'ar'])) {
            session(['locale' => $locale]);
            // On oublie la langue précédente pour Google Translate
            session()->forget('google_translate_lang'); 
        }
        
        // On force le rechargement complet de la page
        return redirect()->back()->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }
}