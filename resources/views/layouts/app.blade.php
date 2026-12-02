<!DOCTYPE html>
<html lang="fr" dir="ltr" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>expert auto oujda</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @include('partials.traduction-head')

    <style>
        [x-cloak] { display: none !important; }

        /* Bouton "Réserver" clignotant : halo rouge qui pulse + luminosité qui varie */
        @keyframes reserverPulse {
            0%   { box-shadow: 0 0 0 0 rgba(227,30,36,.70), 0 10px 25px -5px rgba(227,30,36,.50); }
            70%  { box-shadow: 0 0 0 14px rgba(227,30,36,0), 0 10px 25px -5px rgba(227,30,36,.50); }
            100% { box-shadow: 0 0 0 0 rgba(227,30,36,0), 0 10px 25px -5px rgba(227,30,36,.50); }
        }
        @keyframes reserverBlink {
            0%, 100% { filter: brightness(1); }
            50%      { filter: brightness(1.3); }
        }
        .reserver-clignote { animation: reserverPulse 1.8s ease-out infinite, reserverBlink 1.8s ease-in-out infinite; }
        .reserver-clignote:hover { animation-play-state: paused; }
        .reserver-blink { animation: reserverBlink 1.8s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) {
            .reserver-clignote, .reserver-blink { animation: none; }
        }

        /* Responsive : jamais de défilement horizontal (clip ne casse pas le menu collant) */
        html, body { overflow-x: clip; }
        /* background-attachment: fixed est lent / buggé sur téléphone et tablette */
        @media (max-width: 1024px) {
            body { background-attachment: scroll !important; }
        }
        #whatsapp-btn::before {
            content: "Discuter sur WhatsApp";
            position: absolute;
            right: 100%;
            top: 50%;
            transform: translateY(-50%);
            margin-right: 15px;
            background-color: #333;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 14px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            pointer-events: none;
        }
        #whatsapp-btn:hover::before {
            opacity: 1;
            visibility: visible;
            margin-right: 20px;
        }
    </style>
</head>

<body class="font-sans text-gray-800 flex flex-col min-h-screen" 
      style="background-image: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.95)), url('{{ asset('images/background.jpeg') }}'); 
             background-size: cover; 
             background-position: center top; 
             background-attachment: fixed; 
             background-repeat: no-repeat;">

    <!-- HEADER -->
    <header class="sticky top-0 z-50 bg-slate-900 border-b border-white/10 shadow-lg">
        <div class="max-w-[1600px] mx-auto flex items-center justify-between gap-4 px-4 xl:px-6 py-3">
            
            <a href="#accueil" class="flex items-center gap-3 2xl:gap-4 shrink-0">
                <img src="{{ asset('images/background.jpeg') }}" alt="Logo" class="h-12 sm:h-14 2xl:h-16 w-auto object-contain rounded-lg shadow-md">
                <div class="flex flex-col leading-tight whitespace-nowrap notranslate" translate="no">
                    <span class="text-xl 2xl:text-2xl font-extrabold text-white tracking-wide">EXPERT AUTO</span>
                    <span class="text-sm md:text-base font-bold text-gray-400 tracking-widest">OUJDA</span>
                </div>
            </a>
            
            <nav class="hidden xl:flex items-center gap-4 2xl:gap-7 whitespace-nowrap font-bold text-gray-300 text-[15px] 2xl:text-base">
                <a href="#accueil" class="hover:text-white transition">Accueil</a>
                <a href="#qui-sommes-nous" class="hover:text-white transition">Qui sommes-nous</a>
                <a href="#processus" class="hover:text-white transition">Processus</a>
                <a href="#services" class="hover:text-white transition">Services</a>
                <a href="#controle" class="hover:text-white transition">Contrôle</a>
                <a href="#reservation"
                   class="reserver-clignote inline-flex items-center gap-2 bg-[#E31E24] hover:bg-red-700 text-white px-4 2xl:px-5 py-2 rounded-full shadow-lg shadow-red-500/40 ring-2 ring-red-400/40 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Réserver
                </a>
                <a href="#contact" class="hover:text-white transition">Contact</a>
            </nav>
            
            <!-- Téléphone + liste de langues -->
            <div class="hidden xl:flex items-center gap-3 shrink-0">
                <a href="tel:+212708306439" dir="ltr" translate="no"
                   class="notranslate flex items-center gap-2.5 whitespace-nowrap shrink-0 bg-white hover:bg-gray-100 text-slate-900 border border-slate-200 px-4 py-3 rounded-xl font-bold shadow-lg transition-colors">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <span class="whitespace-nowrap">07 08 30 64 39</span>
                </a>
                @include('partials.langue')
            </div>

            <div class="flex items-center gap-3 xl:hidden">
                <a href="tel:+212708306439" aria-label="Appeler"
                   class="w-11 h-11 rounded-full bg-white text-slate-900 flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                </a>
                <button id="mobileMenuBtn" type="button" aria-label="Menu" aria-expanded="false" class="text-white focus:outline-none">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            </div>
        </div>

        <div id="mobileMenu" class="hidden xl:hidden bg-slate-900 border-t border-white/10 max-h-[calc(100vh-5rem)] overflow-y-auto">
            <a href="#accueil" class="block px-6 py-4 text-base font-semibold text-gray-300 hover:text-white hover:bg-slate-800 transition">Accueil</a>
            <a href="#qui-sommes-nous" class="block px-6 py-4 text-base font-semibold text-gray-300 hover:text-white hover:bg-slate-800 transition">Qui sommes-nous</a>
            <a href="#processus" class="block px-6 py-4 text-base font-semibold text-gray-300 hover:text-white hover:bg-slate-800 transition">Processus</a>
            <a href="#services" class="block px-6 py-4 text-base font-semibold text-gray-300 hover:text-white hover:bg-slate-800 transition">Services</a>
            <a href="#controle" class="block px-6 py-4 text-base font-semibold text-gray-300 hover:text-white hover:bg-slate-800 transition">Contrôle</a>
            <a href="#reservation" class="reserver-blink block px-6 py-4 text-base font-bold text-white bg-[#E31E24] hover:bg-red-700 transition">Réserver</a>
            <a href="#contact" class="block px-6 py-4 text-base font-semibold text-gray-300 hover:text-white hover:bg-slate-800 transition">Contact</a>
            <a href="tel:+212708306439" dir="ltr" translate="no"
               class="notranslate flex items-center justify-center gap-2 mx-6 my-4 bg-white text-slate-900 font-bold py-3 rounded-xl">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                <span>07 08 30 64 39</span>
            </a>
            @include('partials.langue-mobile')
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-grow">
        @yield('content')
    </main>

        <!-- FOOTER -->
    <footer class="bg-slate-900/95 border-t border-white/10 pt-16 pb-8 mt-auto relative z-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-start">
                
                <!-- Colonne 1 : Présentation -->
                <div>
                    <h3 class="text-2xl font-extrabold text-white mb-4 notranslate" translate="no">🚗 ABDOU AUTO EXPERT</h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        Votre partenaire de confiance pour l'inspection et la vérification des véhicules d'occasion à Oujda et dans toute la région de l'Oriental.
                    </p>
                    <p class="text-gray-400 text-sm">
                        <span class="font-bold text-white">Engagement :</span> Transparence, sérieux et savoir-faire.
                    </p>
                </div>

                <!-- Colonne 2 : Liens rapides -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-4 uppercase tracking-wider">Liens rapides</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#accueil" class="hover:text-blue-400 transition">Accueil</a></li>
                        <li><a href="#qui-sommes-nous" class="hover:text-blue-400 transition">Qui sommes-nous</a></li>
                        <li><a href="#processus" class="hover:text-blue-400 transition">Processus</a></li>
                        <li><a href="#services" class="hover:text-blue-400 transition">Nos Packs & Services</a></li>
                        <li><a href="#controle" class="hover:text-blue-400 transition">Contrôle technique</a></li>
                        <li><a href="#reservation" class="hover:text-blue-400 transition">Réservation</a></li>
                    </ul>
                </div>

                <!-- Colonne 3 : Contact & Réseaux -->
                <div>
                    <h4 class="text-lg font-bold text-white mb-4 uppercase tracking-wider">Contact & Réseaux</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <!-- Téléphone -->
                        <li class="flex items-center justify-center md:justify-start gap-3">
                            <svg class="w-5 h-5 text-[#E31E24]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <a href="tel:+212708306439" class="hover:text-white transition notranslate" translate="no" dir="ltr">+212 7 08 30 64 39</a>
                        </li>
                        
                        <!-- WhatsApp -->
                        <li class="flex items-center justify-center md:justify-start gap-3">
                            <svg class="w-5 h-5 text-[#25D366]" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                            <a href="https://wa.me/212620452956" target="_blank" class="hover:text-white transition">WhatsApp</a>
                        </li>

                        <!-- Instagram -->
                        <li class="flex items-center justify-center md:justify-start gap-3">
                            <svg class="w-5 h-5 text-pink-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            <a href="https://www.instagram.com/expert_auto_oujda" target="_blank" class="hover:text-white transition">Instagram</a>
                        </li>

                        <!-- TikTok -->
                        <li class="flex items-center justify-center md:justify-start gap-3">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z"/></svg>
                            <a href="http://tiktok.com/@expertautooujda" target="_blank" class="hover:text-white transition">TikTok</a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Copyright -->
            <div class="mt-12 pt-8 border-t border-white/10 text-center text-gray-500 text-sm">
                © {{ date('Y') }} Abdou Auto Expert. Tous droits réservés.
            </div>
        </div>
    </footer>
    <!-- BOUTON WHATSAPP -->
    <a href="https://wa.me/212620452956" target="_blank" class="fixed bottom-6 right-6 bg-[#25D366] text-white p-4 rounded-full shadow-lg hover:scale-110 transition-all z-50" id="whatsapp-btn">
        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
    </a>

    <!-- SCRIPTS -->
    <script>
        window.addEventListener('load', function() {
            window.scrollTo({ top: 0, left: 0, behavior: 'instant' });
        });
        (function () {
            var bouton = document.getElementById('mobileMenuBtn');
            var menu = document.getElementById('mobileMenu');
            if (!bouton || !menu) return;

            bouton.addEventListener('click', function () {
                var ouvert = menu.classList.toggle('hidden') === false;
                bouton.setAttribute('aria-expanded', ouvert ? 'true' : 'false');
            });

            // Après un clic sur un lien, on referme le menu
            menu.querySelectorAll('a').forEach(function (lien) {
                lien.addEventListener('click', function () {
                    menu.classList.add('hidden');
                    bouton.setAttribute('aria-expanded', 'false');
                });
            });
        })();
    </script>
    @include('partials.traduction')
</body>
</html>