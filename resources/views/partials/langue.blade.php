{{-- Liste déroulante de langue (ordinateur) — AUTONOME : ne dépend d'aucune autre fonction du site --}}
<script>
    window.langueMenu = window.langueMenu || function () {
        function lire() {
            var m = document.cookie.match(/(?:^|;\s*)googtrans=\/[a-z-]+\/([a-z-]+)/i);
            var l = m ? m[1].toLowerCase() : 'fr';
            return (l === 'en' || l === 'ar') ? l : 'fr';
        }
        return {
            open: false,
            lang: lire(),
            choisir: function (code) {
                var past = 'Thu, 01 Jan 1970 00:00:00 GMT';
                var host = location.hostname;
                ['', ' domain=' + host + ';', ' domain=.' + host + ';'].forEach(function (d) {
                    document.cookie = 'googtrans=; expires=' + past + '; path=/;' + d;
                });
                if (code !== 'fr') {
                    document.cookie = 'googtrans=/fr/' + code + '; path=/';
                }
                this.open = false;
                window.location.reload();
            }
        };
    };
</script>

<div class="relative notranslate" translate="no" x-data="langueMenu()"
     @click.outside="open = false" @keydown.escape.window="open = false">

    <button type="button" @click="open = !open" aria-label="Langue" :aria-expanded="open"
            class="flex items-center gap-2 bg-slate-800 hover:bg-slate-700 border border-white/10 text-white px-3 py-3 rounded-xl font-bold text-sm transition-colors cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <span x-show="lang === 'fr'">FR</span>
        <span x-show="lang === 'en'" x-cloak>EN</span>
        <span x-show="lang === 'ar'" x-cloak>AR</span>
        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
    </button>

    <ul x-show="open" x-cloak
        class="absolute right-0 rtl:right-auto rtl:left-0 mt-2 w-44 bg-slate-900 border border-white/10 rounded-xl shadow-xl overflow-hidden z-50">
        @foreach(['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية'] as $code => $nom)
            <li>
                <button type="button" @click="choisir('{{ $code }}')"
                        class="w-full flex items-center justify-between px-4 py-3 text-sm text-gray-200 hover:bg-slate-800 transition-colors cursor-pointer"
                        :class="lang === '{{ $code }}' ? 'font-bold bg-slate-800' : ''">
                    <span>{{ $nom }}</span>
                    <svg x-show="lang === '{{ $code }}'" class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                </button>
            </li>
        @endforeach
    </ul>
</div>