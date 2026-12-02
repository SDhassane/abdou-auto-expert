<?php
namespace App\Http\Controllers;

use App\Models\WhatsappClick;
use Illuminate\Http\Request;

class WhatsappController extends Controller
{
    public function track(Request $request, $pack = 'Information', $page = 'accueil')
    {
        WhatsappClick::create([
            'page' => $page,
            'pack_concerne' => $pack,
            'ip_address' => $request->ip()
        ]);

        $message = urlencode("Bonjour Abdou Auto Expert, je suis intéressé par : $pack");
        return redirect()->away("https://wa.me/0620452956?text=$message");
    }
}