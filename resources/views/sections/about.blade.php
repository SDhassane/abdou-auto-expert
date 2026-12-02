<!-- 3. SECTION QUI SOMMES-NOUS -->
@php
    // ====== DONNÉES DU MODULE VOITURE ======
    // x = position gauche→droite (en %), y = position haut→bas (en %)
    // type : good (vert) | warn (orange) | bad (rouge)
    $score = 88;

    $hotspots = [
        ['label' => 'Suspension AV',    'status' => 'Bon état',  'type' => 'good', 'x' => 20, 'y' => 48],
        ['label' => 'les pneus', 'status' => 'Original',  'type' => 'good', 'x' => 61, 'y' => 31],
        ['label' => 'Train arrière',    'status' => 'Bon état',  'type' => 'good', 'x' => 81, 'y' => 49],
        ['label' => 'Moteur',           'status' => 'Excellent', 'type' => 'good', 'x' => 25, 'y' => 62],
        ['label' => 'Kilométrage réel',   'status' => 'Repeinte',  'type' => 'warn', 'x' => 54, 'y' => 58],
        ['label' => 'Pare-chocs AV',    'status' => 'Mastic',    'type' => 'bad',  'x' => 9,  'y' => 67],
    ];

    $colors = [
        'good' => ['bg' => 'bg-green-500',  'text' => 'text-green-600',  'border' => 'border-green-500'],
        'warn' => ['bg' => 'bg-orange-500', 'text' => 'text-orange-600', 'border' => 'border-orange-500'],
        'bad'  => ['bg' => 'bg-red-500',    'text' => 'text-red-600',    'border' => 'border-red-500'],
    ];

    // Si public/images/car.png existe on l'utilise, sinon on affiche un dessin de voiture intégré
    // Cherche d'abord carosse.webp, sinon car.png / car.jpg / car.jpeg / car.webp
    $carImage = collect(['carosse.webp', 'car.png', 'car.jpg', 'car.jpeg', 'car.webp'])
        ->first(fn ($f) => file_exists(public_path('images/' . $f)));
    $hasCarImage = (bool) $carImage;
@endphp

<section id="qui-sommes-nous" class="py-24 px-6 overflow-hidden scroll-mt-24">
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-16">
        
        <!-- ===== COLONNE GAUCHE : MODULE VOITURE INTERACTIF ===== -->
        <div class="w-full lg:w-5/12 relative">
            <div x-data="{ active: null }"
                 class="relative rounded-2xl overflow-hidden shadow-2xl border border-white/20 bg-white aspect-[16/11]">

                <!-- Image de la voiture (ou dessin de secours) -->
                @if($hasCarImage)
                    <img src="{{ asset('images/' . $carImage) }}" alt="Inspection voiture"
                         class="absolute inset-0 w-full h-full object-cover">
                @else
                    <svg viewBox="0 0 400 300" class="absolute inset-0 w-full h-full" xmlns="http://www.w3.org/2000/svg">
                        <!-- Sol -->
                        <ellipse cx="200" cy="238" rx="170" ry="10" fill="#000" opacity="0.3"/>
                        <!-- Carrosserie -->
                        <path d="M40 190 L50 160 Q55 148 75 144 L140 138 L170 108 Q178 100 190 100 L270 100 Q285 100 295 112 L318 140 L350 148 Q362 152 362 166 L362 195 Q362 205 352 205 L48 205 Q40 205 40 195 Z"
                              fill="#94a3b8" stroke="#cbd5e1" stroke-width="2"/>
                        <!-- Vitres -->
                        <path d="M150 138 L175 112 L212 112 L212 138 Z" fill="#1e293b" opacity="0.85"/>
                        <path d="M222 112 L268 112 L295 138 L222 138 Z" fill="#1e293b" opacity="0.85"/>
                        <!-- Porte -->
                        <line x1="217" y1="112" x2="217" y2="198" stroke="#64748b" stroke-width="2"/>
                        <rect x="225" y="150" width="18" height="4" rx="2" fill="#475569"/>
                        <!-- Phare -->
                        <path d="M44 168 L62 164 L62 176 L44 178 Z" fill="#fde68a"/>
                        <!-- Roues -->
                        <circle cx="110" cy="205" r="28" fill="#0f172a"/>
                        <circle cx="110" cy="205" r="14" fill="#64748b"/>
                        <circle cx="295" cy="205" r="28" fill="#0f172a"/>
                        <circle cx="295" cy="205" r="14" fill="#64748b"/>
                    </svg>
                @endif

                <!-- Badge "Analyse en cours" -->
                <div class="absolute top-3 left-3 bg-slate-900/90 backdrop-blur px-3 py-2 rounded-xl border border-white/10 z-20">
                    <p class="text-[10px] font-bold tracking-widest text-blue-400 uppercase">Analyse en cours</p>
                    <div class="mt-1 w-24 h-1 bg-slate-700 rounded-full overflow-hidden">
                        <div class="h-full w-full bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full animate-pulse"></div>
                    </div>
                </div>

                <!-- Score -->
                <div class="absolute top-3 right-3 bg-slate-900/90 backdrop-blur px-3 py-2 rounded-xl border border-white/10 flex items-center gap-2 z-20">
                    <div class="relative w-10 h-10">
                        <svg viewBox="0 0 36 36" class="w-10 h-10 -rotate-90">
                            <circle cx="18" cy="18" r="16" fill="none" stroke="#334155" stroke-width="3"/>
                            <circle cx="18" cy="18" r="16" fill="none" stroke="#3b82f6" stroke-width="3"
                                    stroke-linecap="round" pathLength="100" stroke-dasharray="{{ $score }} 100"/>
                        </svg>
                        <span class="absolute inset-0 flex items-center justify-center text-sm font-extrabold text-white">{{ $score }}</span>
                    </div>
                    <div class="leading-tight">
                        <p class="text-white font-bold text-sm">Score {{ $score }}/100</p>
                        <p class="text-gray-400 text-[11px]">Bonne affaire</p>
                    </div>
                </div>

                <!-- Points interactifs -->
                @foreach($hotspots as $i => $h)
                    @php
                        $c = $colors[$h['type']];
                        $tagPos = $h['x'] < 30 ? 'left-0' : ($h['x'] > 70 ? 'right-0' : 'left-1/2 -translate-x-1/2');
                    @endphp

                    <div class="absolute -translate-x-1/2 -translate-y-1/2"
                         :class="active === {{ $i }} ? 'z-30' : 'z-10'"
                         style="left: {{ $h['x'] }}%; top: {{ $h['y'] }}%;">

                        <!-- Pastille -->
                        <button type="button"
                                @click="active = (active === {{ $i }}) ? null : {{ $i }}"
                                @mouseenter="active = {{ $i }}"
                                @mouseleave="active = null"
                                aria-label="{{ $h['label'] }}"
                                class="relative flex items-center justify-center w-5 h-5 focus:outline-none">
                            <span class="absolute inline-flex w-full h-full rounded-full {{ $c['bg'] }} opacity-60 animate-ping"></span>
                            <span class="relative inline-flex w-4 h-4 rounded-full {{ $c['bg'] }} border-2 border-white shadow-lg"></span>
                        </button>

                        <!-- Étiquette -->
                        <div x-show="active === {{ $i }}" x-transition.opacity x-cloak
                             class="absolute bottom-7 {{ $tagPos }} bg-white rounded-lg shadow-xl px-3 py-2 whitespace-nowrap border-l-4 {{ $c['border'] }} pointer-events-none">
                            <p class="text-slate-900 font-bold text-sm leading-tight">{{ $h['label'] }}</p>
                            <p class="{{ $c['text'] }} text-xs font-bold">{{ $h['status'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Badge 100% Transparent -->
            <div class="absolute -bottom-6 -right-6 bg-slate-800/95 p-6 rounded-2xl shadow-xl border border-white/10 flex items-center gap-4 z-30">
                <div class="bg-gradient-to-br from-blue-500 to-cyan-400 text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-xl">✓</div>
                <div><p class="text-2xl font-extrabold text-white">100%</p><p class="text-sm text-gray-400 font-medium">Transparent</p></div>
            </div>
        </div>

        <!-- ===== COLONNE DROITE : TEXTE ===== -->
        <div class="w-full lg:w-7/12">
            <p class="text-blue-400 font-bold tracking-widest uppercase text-sm mb-3 drop-shadow">À propos de nous</p>
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-6 leading-tight drop-shadow-md">
                Expert Auto Oujda : <br> Vérifiez avant d'acheter.
            </h2>
            
            <p class="text-gray-200 text-lg mb-4 leading-relaxed">
                Bienvenue chez <strong class="text-white">EXPERT AUTO OUJDA</strong>, votre partenaire de confiance pour l’inspection et la vérification des véhicules d’occasion à Oujda et dans toute la région de l’Oriental.
            </p>
            <p class="text-gray-200 text-lg mb-8 leading-relaxed font-medium">
                Notre mission est simple : vous aider à acheter votre prochaine voiture en toute confiance et éviter les mauvaises surprises.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <div class="flex items-start gap-3 bg-slate-800/60 p-3 rounded-xl border border-white/5">
                    <svg class="w-6 h-6 text-blue-400 shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-gray-300"><strong class="text-white">Diagnostic électronique :</strong> Détection des défauts.</span>
                </div>
                <div class="flex items-start gap-3 bg-slate-800/60 p-3 rounded-xl border border-white/5">
                    <svg class="w-6 h-6 text-blue-400 shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-gray-300"><strong class="text-white">Contrôle mécanique :</strong> Éléments accessibles.</span>
                </div>
                <div class="flex items-start gap-3 bg-slate-800/60 p-3 rounded-xl border border-white/5">
                    <svg class="w-6 h-6 text-blue-400 shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-gray-300"><strong class="text-white">Carrosserie :</strong> Retouches et réparations.</span>
                </div>
                <div class="flex items-start gap-3 bg-slate-800/60 p-3 rounded-xl border border-white/5">
                    <svg class="w-6 h-6 text-blue-400 shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-gray-300"><strong class="text-white">Kilométrage :</strong> Recherche d'incohérences.</span>
                </div>
            </div>

            <div class="bg-blue-500/20 border border-blue-400/30 p-4 rounded-xl flex items-center gap-4 mb-8">
                <div class="bg-blue-600 text-white p-2 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <p class="text-gray-200 font-medium">
                    <strong class="text-white">Spécialistes des voitures électriques :</strong> Nous contrôlons également l'état de la batterie et les systèmes spécifiques aux véhicules électriques.
                </p>
            </div>

            <p class="text-gray-400 mb-6 italic">
                "Notre engagement : mettre notre savoir-faire, notre sérieux et notre transparence à votre service pour vous permettre de prendre la meilleure décision avant d'acheter."
            </p>

            <a href="#reservation" class="inline-flex items-center gap-2 text-blue-400 font-bold hover:text-blue-300 transition group">
                Discuter avec un expert
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>

    </div>
</section>
