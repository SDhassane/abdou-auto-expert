<!-- 4. SECTION PROCESSUS (animée) -->
@php
    $etapes = [
        ['titre' => 'Rendez-vous',  'texte' => "Réservez en ligne ou sur WhatsApp en 1 minute : choisissez la date et le lieu.",
         'icon'  => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['titre' => 'Confirmation', 'texte' => "Nous vous rappelons pour confirmer l'horaire et les détails du véhicule.",
         'icon'  => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
        ['titre' => 'Déplacement',  'texte' => "L'expert se déplace chez le vendeur avec son matériel de diagnostic.",
         'icon'  => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
        ['titre' => 'Rapport',      'texte' => "Vous recevez un rapport détaillé avec photos et score pour décider sereinement.",
         'icon'  => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    ];
@endphp

<style>
    @keyframes stepbar { from { width: 0%; } to { width: 100%; } }
    .step-bar { animation: stepbar 3s linear forwards; }
</style>

<section id="processus" class="py-24 px-6 scroll-mt-24"
         x-data="{
            step: 0,
            started: false,
            timer: null,
            run() { clearInterval(this.timer); this.timer = setInterval(() => { this.step = (this.step + 1) % 4 }, 3000); },
            start() { if (this.started) return; this.started = true; this.run(); },
            go(i) { this.step = i; this.run(); }
         }"
         x-init="new IntersectionObserver((entries, obs) => { if (entries[0].isIntersecting) { start(); obs.disconnect(); } }, { threshold: 0.3 }).observe($el)">

    <div class="max-w-7xl mx-auto text-center">
        <p class="text-blue-400 font-bold tracking-widest uppercase text-sm mb-2 drop-shadow">Comment ça marche</p>
        <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-6 drop-shadow-md">Simple, rapide et fiable.</h2>
        <p class="text-gray-300 text-lg mb-16 drop-shadow">Du rendez-vous au rapport, on s'occupe de tout.</p>

        <div class="relative md:pt-10">

            <!-- Route + voiture qui avance (ordinateur seulement) -->
            <div class="hidden md:block absolute top-[72px] left-[12.5%] right-[12.5%] h-0">
                <div class="absolute inset-x-0 -top-px border-t-2 border-dashed border-white/30"></div>
                <div class="absolute left-0 -top-px h-0.5 bg-gradient-to-r from-blue-500 to-cyan-400 transition-all duration-700 ease-out"
                     :style="'width:' + (step / 3 * 100) + '%'"></div>
                <div class="absolute -top-[68px] -translate-x-1/2 text-3xl transition-all duration-700 ease-out"
                     :style="'left:' + (step / 3 * 100) + '%'">
                    <span class="inline-block -scale-x-100">🚗</span>
                </div>
            </div>

            <!-- Les 4 étapes -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                @foreach($etapes as $i => $e)
                    <div class="flex flex-col items-center transition-all duration-700 ease-out"
                         :class="started ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'"
                         style="transition-delay: {{ $i * 200 }}ms;">

                        <!-- Cercle -->
                        <button type="button" @click="go({{ $i }})"
                                class="relative w-16 h-16 rounded-full flex items-center justify-center border-4 transition-all duration-500 focus:outline-none"
                                :class="step === {{ $i }}
                                    ? 'bg-gradient-to-r from-blue-600 to-cyan-500 border-blue-300 text-white scale-110 shadow-[0_0_30px_rgba(59,130,246,0.6)]'
                                    : (step > {{ $i }} ? 'bg-blue-600/30 border-blue-500 text-blue-300' : 'bg-slate-800 border-slate-700 text-blue-400')">
                            <span x-show="step === {{ $i }}" class="absolute inset-0 rounded-full bg-blue-400/40 animate-ping"></span>
                            <svg class="w-8 h-8 relative" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $e['icon'] }}"></path>
                            </svg>
                            <span class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-white text-slate-900 text-xs font-extrabold flex items-center justify-center shadow">{{ $i + 1 }}</span>
                        </button>

                        <!-- Carte -->
                        <div @click="go({{ $i }})"
                             class="mt-6 w-full rounded-2xl p-5 text-center border transition-all duration-500 relative overflow-hidden cursor-pointer"
                             :class="step === {{ $i }} ? 'bg-slate-700/90 border-blue-400/60 -translate-y-1 shadow-xl' : 'bg-slate-800/70 border-white/10'">
                            <h3 class="font-bold text-white text-lg mb-2">{{ $e['titre'] }}</h3>
                            <p class="text-gray-300 text-sm leading-relaxed">{{ $e['texte'] }}</p>
                            <div x-show="step === {{ $i }}" class="step-bar absolute bottom-0 left-0 h-1 bg-gradient-to-r from-blue-500 to-cyan-400"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <a href="#reservation"
           class="inline-flex items-center gap-2 mt-14 text-blue-400 font-bold hover:text-blue-300 transition group">
            Commencer ma réservation
            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
        </a>
    </div>
</section>
