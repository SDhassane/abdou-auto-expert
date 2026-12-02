<!-- 5. SECTION SERVICES (PACKS) -->
@php
    // Mettre false pour CACHER les prix
    $afficherPrix = true;

    $inclus = [
        "Inspection complète (plus de 150 points)",
        "Diagnostic avec valise électronique",
        "Rapport détaillé avec photos",
        "Recommandations de l'expert",
        "Contrôle moteur, boîte et organes de sécurité",
        "Carrosserie, peinture et kilométrage",
    ];

    $packs = [
        ['id' => 'basique', 'nom' => 'Vérification basique', 'prix' => 380,
         'etiquette' => 'Voitures économiques', 'court' => 'Dacia, Clio, Fiesta',
         'pour' => 'Dacia, Clio, Fiesta et similaires', 'points' => $inclus, 'accent' => 'blue'],
        ['id' => 'standard', 'nom' => 'Vérification standard', 'prix' => 480,
         'etiquette' => 'Voitures confort', 'court' => 'Golf, Skoda, Passat',
         'pour' => 'Golf, Skoda, Passat et similaires', 'points' => $inclus, 'accent' => 'blue'],
        ['id' => 'approfondie', 'nom' => 'Vérification approfondie', 'prix' => 630,
         'etiquette' => 'Hybrides et luxe', 'court' => 'Hybride, Range Rover, Porsche, Mercedes',
         'pour' => 'Hybrides, électriques, voitures de luxe et similaires',
         'points' => $inclus, 'accent' => 'blue'],
        ['id' => 'mahkama', 'nom' => 'Pack Mahkama', 'prix' => 1000,
         'etiquette' => 'Crédit bancaire / Mahkama', 'court' => 'Rapport officiel',
         'pour' => 'Un crédit bancaire ou une démarche à la Mahkama',
         'points' => ["Rapport détaillé et officiel", "Photos", "État général du véhicule", "Recommandations", "Document officiel utilisable pour les démarches bancaires ou judiciaires"],
         'accent' => 'purple'],
    ];
@endphp

<section id="services" class="py-20 px-6 scroll-mt-24" x-data="{ sel: 'basique' }">
    <div class="max-w-7xl mx-auto">
        
        <!-- En-tête de la section -->
        <div class="text-center">
            <p class="text-blue-400 font-bold tracking-widest uppercase text-sm mb-2 drop-shadow">Nos packs</p>
            <h3 class="text-3xl md:text-4xl font-extrabold text-white mb-3 drop-shadow-md">Quelle voiture voulez-vous faire expertiser ?</h3>
            <p class="text-gray-300 mb-10 max-w-2xl mx-auto drop-shadow">
                Choisissez la catégorie de votre voiture : le pack qui lui correspond s'affiche.
            </p>
        </div>

        <!-- Choix de la catégorie (Boutons) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-left">
            @foreach($packs as $p)
                @php $violet = $p['accent'] === 'purple'; @endphp
                <button type="button" @click="sel = '{{ $p['id'] }}'"
                        class="rounded-xl border p-4 text-left transition-all duration-300"
                        :class="sel === '{{ $p['id'] }}'
                            ? '{{ $violet ? 'bg-purple-500/20 border-purple-400 shadow-lg shadow-purple-500/20' : 'bg-blue-500/20 border-blue-400 shadow-lg shadow-blue-500/20' }}'
                            : 'bg-slate-800/70 border-white/10 hover:bg-slate-700/70'">
                    <span class="block text-xs font-bold {{ $violet ? 'text-purple-300' : 'text-blue-300' }} uppercase tracking-wider">{{ $p['etiquette'] }}</span>
                    <span class="block mt-1 font-bold text-white text-sm md:text-base leading-snug">{{ $p['court'] }}</span>
                </button>
            @endforeach
        </div>

        <!-- Détail du pack correspondant -->
        @foreach($packs as $p)
            @php $violet = $p['accent'] === 'purple'; @endphp
            <div x-show="sel === '{{ $p['id'] }}'" x-cloak
                 class="mt-6 grid grid-cols-1 md:grid-cols-5 gap-0 rounded-2xl border {{ $violet ? 'border-purple-400/50' : 'border-white/20' }} bg-slate-800/90 shadow-2xl overflow-hidden text-left">

                <!-- Colonne de gauche : Prix et bouton -->
                <div class="md:col-span-2 p-8 border-b md:border-b-0 md:border-r border-white/10 flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pack conseillé</p>
                        <h4 class="text-2xl font-extrabold text-white mt-1">{{ $p['nom'] }}</h4>

                        @if($afficherPrix)
                            <p class="mt-4 text-4xl md:text-5xl font-extrabold {{ $violet ? 'text-purple-300' : 'text-blue-300' }}">
                                {{ $p['prix'] }} <span class="text-xl font-bold">DH</span>
                            </p>
                        @endif

                        <p class="mt-4 text-sm text-gray-300 leading-relaxed">
                            Pour : <span class="font-semibold text-white">{{ $p['pour'] }}</span>
                        </p>
                    </div>

                    <a href="#reservation" @click="$dispatch('choisir-pack', '{{ $p['id'] }}')"
                       class="mt-8 block text-center font-bold text-white rounded-xl py-3 px-6 transition-all duration-300 transform hover:-translate-y-1 shadow-lg {{ $violet ? 'bg-purple-600 hover:bg-purple-500 shadow-purple-500/30' : 'bg-blue-600 hover:bg-blue-500 shadow-blue-500/30' }}">
                        Choisir ce pack
                    </a>
                </div>

                <!-- Colonne de droite : Liste des points inclus -->
                <div class="md:col-span-3 p-8">
                    <p class="text-sm font-bold text-white mb-4 uppercase tracking-wide">Ce que contient ce pack</p>
                    <ul class="grid grid-cols-1 {{ count($p['points']) > 5 ? 'sm:grid-cols-2' : '' }} gap-3 text-sm text-gray-200">
                        @foreach($p['points'] as $pt)
                            <li class="flex items-start gap-2">
                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                                <span>{{ $pt }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach

    </div>
</section>