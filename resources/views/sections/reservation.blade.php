@php
    $afficherPrix = true; 

    $vehicules = [
        'energies' => [
            ['id' => 'Électrique'],
            ['id' => 'Hybride'  ],
            ['id' => 'Essence' ],
            ['id' => 'Diesel'],
        ],
        'thermique' => [
            'Dacia' => ['Logan', 'Sandero', 'Duster', 'Lodgy', 'Dokker'],
            'Renault' => ['Clio', 'Mégane', 'Captur', 'Kadjar', 'Kangoo'],
            'Peugeot' => ['208', '301', '308', '2008', '3008', 'Partner'],
            'Citroën' => ['C3', 'C4', 'C-Elysée', 'Berlingo'],
            'Volkswagen' => ['Golf', 'Polo', 'Passat', 'Tiguan', 'Touran'],
            'Toyota' => ['Yaris', 'Corolla', 'RAV4', 'Hilux', 'Auris'],
            'Hyundai' => ['i10', 'i20', 'Tucson', 'Accent', 'Elantra'],
            'Kia' => ['Picanto', 'Rio', 'Sportage', 'Ceed'],
            'Fiat' => ['Panda', 'Tipo', '500'],
            'Mercedes-Benz' => ['Classe A', 'Classe C', 'Classe E', 'GLA'],
            'BMW' => ['Série 1', 'Série 3', 'Série 5', 'X1', 'X3'],
            'Audi' => ['A3', 'A4', 'A6', 'Q3', 'Q5'],
            'Ford' => ['Fiesta', 'Focus', 'Kuga'],
            'Opel' => ['Corsa', 'Astra'],
            'Seat' => ['Ibiza', 'Leon'],
            'Skoda' => ['Octavia', 'Fabia'],
            'Nissan' => ['Micra', 'Qashqai', 'Juke'],
            'Suzuki' => ['Swift', 'Vitara'],
            'Porsche' => ['Cayenne', 'Macan', 'Panamera', '911'],
            'Land Rover' => ['Range Rover', 'Range Rover Sport', 'Evoque', 'Discovery'],
            'Lexus' => ['UX', 'NX', 'RX'],
        ],
        'ev' => [
            'Tesla' => ['Model 3', 'Model Y', 'Model S'],
            'Renault' => ['Zoe', 'Twingo E-Tech', 'Mégane E-Tech'],
            'Dacia' => ['Spring'],
            'Nissan' => ['Leaf'],
            'Hyundai' => ['Kona Electric', 'Ioniq 5'],
            'Kia' => ['Niro EV', 'EV6'],
            'Peugeot' => ['e-208', 'e-2008'],
            'Citroën' => ['ë-C4'],
            'Volkswagen' => ['ID.3', 'ID.4', 'e-Golf'],
            'BMW' => ['i3', 'iX3'],
            'Mercedes-Benz' => ['EQA', 'EQC'],
            'BYD' => ['Dolphin', 'Atto 3', 'Seal'],
            'MG' => ['MG4', 'ZS EV'],
            'Fiat' => ['500e'],
            'Audi' => ['e-tron'],
        ],
        'packs' => [
            ['id' => 'basique',     'nom' => 'Vérification basique',     'prix' => 380,  'pour' => 'Dacia, Clio, Fiesta et similaires'],
            ['id' => 'standard',    'nom' => 'Vérification standard',    'prix' => 480,  'pour' => 'Golf, Skoda, Passat et similaires'],
            ['id' => 'approfondie', 'nom' => 'Vérification approfondie', 'prix' => 630,  'pour' => 'Hybrides, électriques, voitures de luxe (Range Rover, Porsche, Mercedes) et similaires'],
            ['id' => 'mahkama',     'nom' => 'Pack Mahkama (rapport officiel)', 'prix' => 1000,
             'desc' => "Rapport détaillé et officiel pour un crédit bancaire ou la Mahkama : photos, état général, recommandations, document officiel."],
        ],
        'marques_luxe'    => ['Mercedes-Benz', 'BMW', 'Audi', 'Porsche', 'Land Rover', 'Range Rover', 'Lexus'],
        'marques_compact' => ['Volkswagen', 'Skoda', 'Seat', 'Toyota', 'Nissan'],
        'inclus' => ["Inspection complète (plus de 150 points)", "Diagnostic avec valise électronique", "Rapport détaillé avec photos et recommandations"],
    ];
@endphp

<script>
    window.vehiculeForm = function () {
        const D = @json($vehicules);
        const norm = t => (t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();

        const fraisVilles = {
            'Oujda': 0, 'Berkane': 350, 'Jerada': 350, 
            'Nador': 600, 'Taourirt': 600, 'Guercif': 680, 
            'fes': 800, 'meknes': 800, 'rabat': 1000, 'sale': 1000, 
            'casablanca': 1200, 'marakech': 1300, 'agadir': 1400, 
            'kenitra': 1000, 'tanger': 1000, 'tetouan': 900
        };

        return {
            d: D,
            energie: '', marque: '', modele: '', annee: '',
            pack: '',                      // pack principal (imposé)
            mahkama: false,                // ← option Mahkama (checkbox)
            ville: '',

            get isEv() { return this.energie === 'Électrique'; },
            get marques() { return Object.keys(this.isEv ? this.d.ev : this.d.thermique); },
            get modeles() {
                const liste = this.isEv ? this.d.ev : this.d.thermique;
                return liste[this.marque] || [];
            },

            get packAuto() {
                const m = norm(this.marque);
                if (this.d.marques_luxe.some(x => norm(x) === m)) return 'approfondie';
                if (this.isEv || this.energie === 'Hybride') return 'approfondie';
                if (this.d.marques_compact.some(x => norm(x) === m)) return 'standard';
                return 'basique';
            },
            get packChoisi() { return this.d.packs.find(p => p.id === this.pack) || null; },

            // Prix Mahkama (1000 MAD) si coché
            get prixMahkama() {
                const m = this.d.packs.find(p => p.id === 'mahkama');
                return this.mahkama && m ? m.prix : 0;
            },

            get fraisDeplacement() { return fraisVilles[this.ville] || 0; },

            get total() {
                const prixPack = this.packChoisi && this.packChoisi.prix ? this.packChoisi.prix : 0;
                return this.fraisDeplacement + prixPack + this.prixMahkama;
            },

            // Le pack est TOUJOURS imposé (plus de packManuel)
            majPack() {
                if (this.energie) this.pack = this.packAuto;
            },
            choisir(e) {
                this.energie = e; this.marque = ''; this.modele = '';
                this.majPack();
            },

            // Résumé : pack principal + Mahkama si coché
            get resume() {
                const base = [this.marque, this.modele, this.annee].filter(Boolean).join(' ');
                const pk = this.packChoisi ? this.packChoisi.nom : '';
                const mk = this.mahkama ? ' + Pack Mahkama' : '';
                return [base, this.energie, pk + mk].filter(Boolean).join(' — ').slice(0, 250);
            },
        };
    };
</script>

<style>
    .pack-label { display: flex !important; width: 100%; }
</style>

<!-- 7. SECTION RÉSERVATION -->
<section id="reservation" class="py-24 px-6 scroll-mt-24 relative overflow-hidden">
    <div class="max-w-5xl mx-auto relative z-10">
        
        <div class="text-center mb-12">
            <p class="text-blue-400 font-bold tracking-widest uppercase text-sm mb-4 drop-shadow">Réservez votre inspection</p>
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4 leading-tight drop-shadow-md">
                Ne prenez pas de risque sur votre prochaine voiture.
            </h2>
            <p class="text-gray-300 text-lg max-w-2xl mx-auto drop-shadow">
                Remplissez le formulaire : nous vous rappelons pour confirmer le rendez-vous et le lieu.
            </p>
        </div>

        <div class="bg-slate-800/90 border border-white/10 p-8 md:p-10 rounded-3xl shadow-2xl backdrop-blur-sm">
            
            @if(session('success'))
                <div class="bg-green-500/20 border border-green-400 text-white px-4 py-3 rounded-xl mb-6" role="alert">
                    <span class="block sm:inline font-bold">{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('reservation.store') }}" method="POST" class="space-y-6" x-data="vehiculeForm()">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-white mb-2">Nom complet</label>
                        <input type="text" name="nom" required class="w-full px-5 py-4 rounded-xl bg-slate-900/50 border border-white/20 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" placeholder="Votre nom">
                        @error('nom') <span class="text-red-300 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-white mb-2">Téléphone</label>
                        <input type="tel" name="telephone" required class="w-full px-5 py-4 rounded-xl bg-slate-900/50 border border-white/20 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition" placeholder="06 00 00 00 00">
                        @error('telephone') <span class="text-red-300 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-white mb-2">Ville</label>
                        <select name="ville" x-model="ville" required class="w-full px-5 py-4 rounded-xl bg-slate-900/50 border border-white/20 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition appearance-none">
                            <option value="" disabled selected>Choisissez votre ville</option>
                            <option value="Oujda">Oujda </option>
                            <option value="Nador">Nador </option>
                            <option value="Berkane">Berkane</option>
                            <option value="Taourirt">Taourirt </option>
                            <option value="Guercif">Guercif </option>
                            <option value="Jerada">Jerada </option>
                            <option value="fes">Fès </option>
                            <option value="meknes">Meknès </option>
                            <option value="rabat">Rabat </option>
                            <option value="sale">Salé </option>
                            <option value="casablanca">Casablanca </option>
                            <option value="marakech">Marrakech </option>
                            <option value="agadir">Agadir </option>
                            <option value="kenitra">Kénitra </option>
                            <option value="tanger">Tanger </option>
                            <option value="tetouan">Tétouan</option>
                        </select>
                        @error('ville') <span class="text-red-300 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-white mb-2">Date souhaitée <span class="text-gray-400 text-xs font-normal">facultatif</span></label>
                        <input type="date" name="date_souhaitee" class="w-full px-5 py-4 rounded-xl bg-slate-900/50 border border-white/20 text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition [color-scheme:dark]">
                    </div>
                </div>

                <!-- ===== BLOC VÉHICULE ===== -->
                <div class="rounded-2xl border border-white/10 bg-slate-900/40 p-5 md:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                        <p class="text-sm font-semibold text-white">Votre véhicule <span class="text-gray-400 text-xs font-normal">facultatif</span></p>
                    </div>

                    <!-- Type d'énergie -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <template x-for="e in d.energies" :key="e.id">
                            <button type="button" @click="choisir(e.id)"
                                    class="rounded-xl border px-3 py-3 text-sm font-bold transition flex flex-col items-center gap-1"
                                    :class="energie === e.id
                                        ? (e.id === 'Électrique' ? 'bg-emerald-500/20 border-emerald-400 text-emerald-200' : 'bg-blue-500/20 border-blue-400 text-blue-200')
                                        : 'bg-slate-800/60 border-white/10 text-gray-300 hover:bg-slate-700/60'">
                                <span class="text-2xl" x-text="e.icone"></span>
                                <span x-text="e.id"></span>
                            </button>
                        </template>
                    </div>

                    <!-- Marque / modèle / année -->
                    <div x-show="energie" x-cloak class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">Marque <span class="text-red-500">*</span></label>
                            <input type="text" list="liste-marques" x-model="marque" @input="$nextTick(() => majPack())" placeholder="Ex: Dacia"
                                class="w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-white/20 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <datalist id="liste-marques">
                                <template x-for="m in marques" :key="m"><option :value="m"></option></template>
                            </datalist>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">Modèle <span class="text-red-500">*</span></label>
                            <input type="text" list="liste-modeles" x-model="modele" placeholder="Ex: Logan"
                                class="w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-white/20 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 outline-none transition">
                            <datalist id="liste-modeles">
                                <template x-for="m in modeles" :key="m"><option :value="m"></option></template>
                            </datalist>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-300 mb-1">Année <span class="text-red-500">*</span></label>
                            <input type="number" x-model="annee" min="1990" :max="new Date().getFullYear() + 1" placeholder="Ex: 2019"
                                class="w-full px-4 py-3 rounded-xl bg-slate-900/50 border border-white/20 text-white placeholder-gray-500 focus:ring-2 focus:ring-blue-500 outline-none transition">
                        </div>
                    </div>

                    <input type="hidden" name="voiture" :value="resume">
                    @error('voiture') <span class="text-red-300 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- ===== PACKS ===== -->
                <div class="mt-10 pt-8 border-t border-white/10">
                    <p class="text-sm font-semibold text-white mb-1">Votre pack d'inspection</p>
                    <p class="text-xs text-gray-400 mb-3" x-show="energie" x-cloak>
                        Le pack est choisi automatiquement selon votre véhicule et ne peut pas être modifié.
                    </p>
                    <p class="text-xs text-amber-300 mb-3" x-show="!energie" x-cloak>
                        Sélectionnez d'abord le type d'énergie de votre véhicule pour voir le pack recommandé.
                    </p>

                    <!-- Packs principaux (imposés, non cliquables) -->
                    <div class="rounded-2xl border border-white/10 bg-slate-900/40 divide-y divide-white/10 overflow-hidden">
                        <template x-for="p in d.packs.filter(p => p.id !== 'mahkama')" :key="p.id">
                            <label class="flex items-start gap-4 p-4"
                                   :class="pack === p.id ? 'bg-blue-500/10' : 'opacity-40'">
                                <input type="radio" name="pack_id" :value="p.id" x-model="pack"
                                       disabled
                                       class="mt-1 w-4 h-4 accent-blue-500 shrink-0">
                                <span class="flex-1">
                                    <span class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-white" x-text="p.nom"></span>
                                        <span x-show="energie && p.id === packAuto" x-cloak class="text-[11px] font-semibold text-emerald-300">· Conseillé pour votre véhicule</span>
                                    </span>
                                    <span x-show="p.pour" class="block text-sm text-gray-300 mt-0.5">
                                        Pour les voitures : <span class="text-blue-300 font-semibold" x-text="p.pour"></span>
                                    </span>
                                </span>
                                <span x-show="p.prix" class="font-bold text-blue-300 whitespace-nowrap" x-text="p.prix + ' MAD'"></span>
                            </label>
                        </template>
                    </div>

                    <!-- Option Mahkama (checkbox séparée, en plus) -->
                    <template x-for="p in d.packs.filter(p => p.id === 'mahkama')" :key="p.id">
                        <label class="mt-4 flex items-start gap-4 p-4 rounded-2xl border border-amber-400/30 bg-amber-500/5 cursor-pointer pack-label transition hover:bg-amber-500/10">
                            <input type="checkbox" x-model="mahkama"
                                   class="mt-1 w-4 h-4 accent-amber-500 shrink-0">
                            <span class="flex-1">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-amber-200" x-text="p.nom"></span>
                                    <span class="text-[11px] font-semibold text-amber-400">· Optionnel (en plus)</span>
                                </span>
                                <span x-show="p.desc" class="block text-sm text-gray-300 mt-0.5" x-text="p.desc"></span>
                            </span>
                            <span x-show="p.prix" class="font-bold text-amber-300 whitespace-nowrap" x-text="p.prix + ' MAD'"></span>
                        </label>
                    </template>

                    <p class="text-xs text-gray-400 mt-3">
                        Inclus dans tous les packs :
                        <template x-for="(i, k) in d.inclus" :key="i"><span><span x-text="i"></span><span x-show="k < d.inclus.length - 1"> · </span></span></template>
                    </p>

                    <input type="hidden" name="pack" :value="packChoisi ? packChoisi.nom : ''">
                    <input type="hidden" name="pack_mahkama" :value="mahkama ? 'oui' : 'non'">
                </div>

                <!-- RECAPITULATIF ET BOUTON -->
                <div class="bg-slate-900/80 p-6 rounded-2xl border border-white/10 flex flex-col md:flex-row items-center justify-between gap-6 mt-8">
                    <div class="text-white space-y-2 w-full md:w-auto">
                        <div class="flex justify-between md:justify-start md:gap-8 text-sm text-gray-400">
                            <span>Frais de déplacement :</span>
                            <span x-text="fraisDeplacement + ' MAD'"></span>
                        </div>
                        <div class="flex justify-between md:justify-start md:gap-8 text-sm text-gray-400">
                            <span>Pack principal :</span>
                            <span x-text="(packChoisi && packChoisi.prix) ? packChoisi.prix + ' MAD' : 'À définir'"></span>
                        </div>
                        <div class="flex justify-between md:justify-start md:gap-8 text-sm text-amber-300" x-show="mahkama" x-cloak>
                            <span>+ Pack Mahkama :</span>
                            <span x-text="prixMahkama + ' MAD'"></span>
                        </div>
                        <div class="flex justify-between md:justify-start md:gap-8 text-xl font-bold text-emerald-400 border-t border-white/20 pt-2 mt-2">
                            <span>Total estimé :</span>
                            <span x-text="total + ' MAD'"></span>
                        </div>
                    </div>
                    <input type="hidden" name="total" :value="total">
                    <input type="hidden" name="pack_id" :value="packChoisi ? packChoisi.id : 'basique'">

                    <button type="submit" class="w-full md:w-auto bg-blue-600 hover:bg-blue-500 text-white font-bold py-4 px-10 rounded-xl shadow-lg transition-colors text-lg shrink-0">
                        Confirmer ma demande
                    </button>
                </div>

            </form>
        </div>
    </div>
</section>