{{-- Moteur de traduction automatique Google (chargé seulement si la langue n'est pas le français) --}}
<style>
    /* Cache la barre Google "Traduit en : ... / Afficher l'original / Options"
       (anciens ET nouveaux noms de classes) */
    body > .skiptranslate,
    iframe.skiptranslate,
    .VIpgJd-ZVi9od-ORHb-OEVmcd,
    .VIpgJd-ZVi9od-aZ2wEe-wOHMyf,
    .goog-te-banner-frame,
    .goog-te-balloon-frame,
    #goog-gt-tt {
        display: none !important;
        visibility: hidden !important;
        height: 0 !important;
    }
    /* Google décale la page vers le bas : on annule */
    html, html.translated-ltr, html.translated-rtl { margin-top: 0 !important; }
    body { top: 0 !important; position: static !important; }
    .goog-text-highlight { background: none !important; box-shadow: none !important; }
    #google_translate_element { display: none; }
</style>

<div id="google_translate_element" class="notranslate" translate="no"></div>

{{-- 1) Glossaire (mots courts) : appliqué avant Google --}}
@include('partials.traduction-glossaire')

{{-- 2) Google traduit le reste (phrases et paragraphes). Ce bloc lit lui-même le cookie. --}}
<script>
    (function () {
        var m = document.cookie.match(/(?:^|;\s*)googtrans=\/[a-z-]+\/([a-z-]+)/i);
        var langue = m ? m[1].toLowerCase() : 'fr';

        console.info('[traduction] cookie =', document.cookie.indexOf('googtrans') > -1 ? 'oui' : 'non', '| langue =', langue);
        if (langue !== 'en' && langue !== 'ar') { return; }

        window.googleTranslateElementInit = function () {
            console.info('[traduction] widget Google initialisé');
            new google.translate.TranslateElement({
                pageLanguage: 'fr',
                includedLanguages: 'fr,en,ar',
                autoDisplay: false
            }, 'google_translate_element');
        };

        var s = document.createElement('script');
        s.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
        s.async = true;
        s.onload  = function () { console.info('[traduction] script Google chargé'); };
        s.onerror = function () { console.error('[traduction] script Google BLOQUÉ (extension, VPN ou réseau)'); };
        document.body.appendChild(s);
    })();
</script>






               