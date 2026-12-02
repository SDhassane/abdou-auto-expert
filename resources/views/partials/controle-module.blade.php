{{--
    Module de contrôle interactif à plusieurs modes (ex : Mécanique / Électrique) dans la MÊME place.
    Paramètres : moduleId, kicker (optionnel), titre, sousTitre,
                 modes = [ ['id','label','icone','theme' (blue|green),'categories','schema'], ... ]
--}}
@php
    $btnActif = ['blue' => 'bg-blue-600 border-blue-400', 'green' => 'bg-emerald-600 border-emerald-400', 'purple' => 'bg-purple-600 border-purple-400'];
    $donnees = [
        'first'  => $modes[0]['id'],
        'themes' => collect($modes)->mapWithKeys(fn ($m) => [$m['id'] => $m['theme']])->all(),
        'cats'   => collect($modes)->mapWithKeys(fn ($m) => [$m['id'] => collect($m['categories'])->map(function ($c) {
            $c['points'] = collect($c['points'])->map(fn ($pt) => is_array($pt) ? $pt : ['t' => $pt, 'k' => null])->all();
            return $c;
        })->all()])->all(),
    ];
@endphp

@once
<style>
    .mod { --c1:#3b82f6; --c2:#06b6d4; --tx:#60a5fa; --soft:#93c5fd; --tint:rgba(59,130,246,.15); --bd:rgba(96,165,250,.6); --scan:rgba(96,165,250,.22); }
    .mod.theme-green { --c1:#10b981; --c2:#14b8a6; --tx:#34d399; --soft:#6ee7b7; --tint:rgba(16,185,129,.15); --bd:rgba(52,211,153,.6); --scan:rgba(52,211,153,.22); }
    .t-text { color: var(--tx); }
    .t-soft { color: var(--soft); }
    .t-tint { background-color: var(--tint); }
    .t-border { border-color: var(--bd); }
    .t-grad, .t-bar { background-image: linear-gradient(90deg, var(--c1), var(--c2)); }
    .t-scan { background-image: linear-gradient(to bottom, transparent, var(--scan), transparent); }

    .zn { fill: rgba(148,163,184,.10); stroke: rgba(148,163,184,.55); stroke-width: 1.5; transition: all .5s; }
    .zn-on { fill: rgba(59,130,246,.40); stroke: #60a5fa; stroke-width: 2.5; animation: znpulse 1.6s ease-in-out infinite; }
    @keyframes znpulse { 50% { fill: rgba(34,211,238,.55); } }
    .mod.theme-purple { --c1:#8b5cf6; --c2:#d946ef; --tx:#c084fc; --soft:#d8b4fe; --tint:rgba(168,85,247,.15); --bd:rgba(192,132,252,.6); --scan:rgba(192,132,252,.22); }
    .theme-green .zn-on { fill: rgba(16,185,129,.40); stroke: #34d399; animation-name: znpulseev; }
    .theme-purple .zn-on { fill: rgba(168,85,247,.40); stroke: #c084fc; animation-name: znpulsepu; }
    @keyframes znpulsepu { 50% { fill: rgba(217,70,239,.55); } }
    @keyframes znpulseev { 50% { fill: rgba(45,212,191,.55); } }
    @keyframes scan { from { top: -25%; } to { top: 100%; } }
    .scan-line { animation: scan 3.2s ease-in-out infinite; }
    @keyframes ptin { from { opacity: 0; transform: translateX(14px); } to { opacity: 1; transform: translateX(0); } }
    .pt-in { animation: ptin .4s ease-out both; }
    @keyframes ctlbar { from { width: 0%; } to { width: 100%; } }
    .ctl-bar { animation: ctlbar 5s linear forwards; }
</style>

<script>
    window.controleData = window.controleData || {};
    window.controleModule = function (id) {
        const D = window.controleData[id];
        return {
            all: D.cats, themes: D.themes, mode: D.first,
            active: 0, auto: true, timer: null, filtre: 'tous',

            get cats() { return this.all[this.mode]; },
            get themeClass() { return 'theme-' + this.themes[this.mode]; },
            get hasTags() { return this.cats.some(c => c.points.some(p => p.k)); },
            get pts() {
                const l = this.cats[this.active].points;
                return this.filtre === 'tous' ? l : l.filter(p => !p.k || p.k === this.filtre);
            },
            get total() { return this.cats.reduce((a, c) => a + c.total, 0); },

            z(n) { return this.cats[this.active].zones.includes(n); },
            run() {
                clearInterval(this.timer);
                if (!this.auto) return;
                this.timer = setInterval(() => { this.active = (this.active + 1) % this.cats.length; }, 5000);
            },
            pick(i) { this.active = i; this.auto = false; clearInterval(this.timer); },
            setMode(m) { this.mode = m; this.active = 0; this.filtre = 'tous'; this.run(); },
            toggleAuto() { this.auto = !this.auto; this.run(); },
        };
    };
</script>
@endonce

<script>
    window.controleData['{{ $moduleId }}'] = @json($donnees);
</script>

<section id="{{ $moduleId }}" class="mod py-24 px-6 scroll-mt-24"
         :class="themeClass"
         x-data="controleModule('{{ $moduleId }}')"
         x-init="new IntersectionObserver((e, o) => { if (e[0].isIntersecting) { run(); o.disconnect(); } }, { threshold: 0.3 }).observe($el)">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-8">
            @isset($kicker)
                <p class="t-text font-bold tracking-widest uppercase text-sm mb-3 drop-shadow">{{ $kicker }}</p>
            @endisset
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-md">{{ $titre }}</h2>
            <p class="text-gray-300 text-lg max-w-3xl mx-auto drop-shadow">{{ $sousTitre }}</p>
        </div>

        <!-- Choix du type de voiture : Mécanique / Électrique -->
        <div class="flex justify-center mb-8">
            <div class="inline-flex flex-wrap justify-center rounded-2xl border border-white/10 bg-slate-900/60 p-1.5 gap-1.5">
                @foreach($modes as $m)
                    <button type="button" @click="setMode('{{ $m['id'] }}')"
                            class="px-3 sm:px-5 py-2.5 sm:py-3 rounded-xl border text-sm md:text-base font-bold transition-colors"
                            :class="mode === '{{ $m['id'] }}' ? '{{ $btnActif[$m['theme']] }} text-white' : 'border-transparent text-gray-300 hover:bg-slate-800'">
                        {{ $m['icone'] }} {{ $m['label'] }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 bg-slate-800/80 rounded-3xl p-4 md:p-6 border border-white/10 shadow-2xl">

            <!-- GAUCHE : catégories -->
            <div class="lg:col-span-3 flex lg:flex-col gap-3 overflow-x-auto lg:overflow-visible pb-2 lg:pb-0">
                <template x-for="(c, i) in cats" :key="mode + c.id">
                    <button type="button" @click="pick(i)"
                            class="relative overflow-hidden shrink-0 w-56 lg:w-full flex items-center gap-3 text-left rounded-xl border p-3 transition-colors"
                            :class="active === i ? 'bg-slate-700/90 t-border shadow-lg' : 'bg-slate-900/40 border-white/10 hover:bg-slate-700/50'">
                        <span class="w-10 h-10 shrink-0 rounded-lg flex items-center justify-center"
                              :class="active === i ? 't-grad text-white' : 't-tint t-text'">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="c.icon"></path></svg>
                        </span>
                        <span class="leading-tight">
                            <span class="block font-bold text-white text-sm" x-text="c.titre"></span>
                            <span class="block text-xs text-gray-400" x-text="c.total + ' points'"></span>
                        </span>
                        <span x-show="active === i && auto" class="ctl-bar t-bar absolute bottom-0 left-0 h-0.5"></span>
                    </button>
                </template>
            </div>

            <!-- CENTRE : schéma (un schéma par mode, au même endroit) -->
            <div class="lg:col-span-5 relative rounded-2xl overflow-hidden border border-white/10 bg-slate-900/60 min-h-[460px] flex items-center justify-center"
                 style="background-image: linear-gradient(rgba(148,163,184,.07) 1px, transparent 1px), linear-gradient(90deg, rgba(148,163,184,.07) 1px, transparent 1px); background-size: 24px 24px;">

                <div class="scan-line t-scan absolute inset-x-0 h-24 pointer-events-none z-20"></div>

                <div class="absolute top-3 left-3 z-20 bg-slate-900/90 border border-white/10 rounded-xl px-3 py-1.5">
                    <p class="text-[10px] font-bold tracking-widest t-text uppercase"><span x-text="total"></span> points de contrôle</p>
                </div>

                <button type="button" @click="toggleAuto()"
                        class="absolute top-3 right-3 z-20 bg-slate-900/90 border border-white/10 rounded-xl px-3 py-1.5 text-[11px] font-bold text-gray-300 hover:text-white transition">
                    <span x-text="auto ? '⏸ Pause' : '▶ Lecture auto'"></span>
                </button>

                @foreach($modes as $m)
                    <div x-show="mode === '{{ $m['id'] }}'" x-cloak class="relative z-10">
                        @include($m['schema'])
                    </div>
                @endforeach

                <div class="absolute bottom-3 inset-x-3 z-20 text-center">
                    <span class="inline-block bg-slate-900/90 border t-border rounded-full px-4 py-1.5 text-xs font-bold t-soft" x-text="cats[active].titre"></span>
                </div>
            </div>

            <!-- DROITE : points contrôlés -->
            <div class="lg:col-span-4 flex flex-col">
                <p class="t-text font-bold tracking-widest uppercase text-xs mb-1" x-text="cats[active].total + ' points contrôlés'"></p>
                <h3 class="text-2xl font-extrabold text-white mb-2" x-text="cats[active].titre"></h3>
                <p class="text-gray-300 text-sm mb-4" x-text="cats[active].desc"></p>

                <div x-show="cats[active].note" class="mb-4 self-start bg-amber-500/15 border border-amber-400/40 text-amber-200 text-xs font-semibold px-3 py-1.5 rounded-full" x-text="cats[active].note"></div>

                <!-- Filtre : tous / électrique / hybride (seulement s'il y a des points spécifiques) -->
                <div x-show="hasTags" x-cloak class="flex flex-wrap gap-2 mb-3">
                    <template x-for="f in [['tous', 'Tous'], ['ev', '⚡ Électrique'], ['hy', '🔋 Hybride']]" :key="f[0]">
                        <button type="button" @click="filtre = f[0]"
                                class="text-xs font-bold rounded-full border px-3 py-1.5 transition-colors"
                                :class="filtre === f[0] ? 't-border t-tint t-soft' : 'border-white/10 text-gray-300 hover:bg-slate-700/50'"
                                x-text="f[1]"></button>
                    </template>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2 gap-2">
                    <template x-for="(p, i) in pts" :key="mode + active + filtre + '-' + i">
                        <div class="pt-in flex items-center gap-2 bg-slate-900/50 border border-white/10 rounded-lg px-3 py-2"
                             :style="'animation-delay:' + (i * 70) + 'ms'">
                            <svg class="w-4 h-4 text-green-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            <span class="text-sm text-gray-200 font-medium flex-1" x-text="p.t"></span>
                            <span x-show="p.k" class="shrink-0 text-[10px] font-bold rounded-full px-2 py-0.5 border"
                                  :class="p.k === 'ev' ? 'text-emerald-300 border-emerald-400/40 bg-emerald-500/10' : 'text-purple-300 border-purple-400/40 bg-purple-500/10'"
                                  x-text="p.k === 'ev' ? 'Élec.' : 'Hybride'"></span>
                        </div>
                    </template>
                </div>
                <p x-show="pts.length === 0" class="text-sm text-gray-400">Aucun point spécifique à ce type dans cette catégorie.</p>

                <p x-show="cats[active].total > cats[active].points.length" class="text-xs text-gray-400 mt-3" x-text="'+ ' + (cats[active].total - cats[active].points.length) + ' autres points contrôlés dans cette catégorie'"></p>

                <a href="#reservation" class="mt-auto pt-6 inline-flex items-center gap-2 t-text font-bold hover:opacity-80 transition group">
                    Réserver mon expertise
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>
