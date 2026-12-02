{{-- Choix de langue (menu mobile) — utilise langueMenu() défini dans partials/langue.blade.php --}}
<div class="flex gap-2 px-6 py-4 border-t border-white/10 notranslate" translate="no" x-data="langueMenu()">
    @foreach(['fr' => 'Français', 'en' => 'English', 'ar' => 'العربية'] as $code => $nom)
        <button type="button" @click="choisir('{{ $code }}')"
                class="flex-1 text-center py-2 rounded-lg border text-sm font-semibold cursor-pointer text-gray-200"
                :class="lang === '{{ $code }}' ? 'bg-blue-600 border-blue-400 font-bold' : 'border-white/10 hover:bg-slate-800'">
            {{ $nom }}
        </button>
    @endforeach
</div>