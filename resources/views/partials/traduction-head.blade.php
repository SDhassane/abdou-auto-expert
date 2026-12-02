{{-- Traduction automatique (Google) : lit la langue choisie et règle le sens de lecture --}}
<script>
    (function () {
        // Langue courante = cookie "googtrans" (ex: /fr/en) ; sinon français
        function lire() {
            var m = document.cookie.match(/(?:^|;\s*)googtrans=\/[a-z-]+\/([a-z-]+)/i);
            var l = m ? m[1].toLowerCase() : 'fr';
            return (l === 'en' || l === 'ar') ? l : 'fr';
        }
        window.currentLang = lire;

        window.setLang = function (lang) {
            var past = 'Thu, 01 Jan 1970 00:00:00 GMT';
            var host = location.hostname;
            ['', ' domain=' + host + ';', ' domain=.' + host + ';'].forEach(function (d) {
                document.cookie = 'googtrans=; expires=' + past + '; path=/;' + d;
            });
            if (lang !== 'fr') { document.cookie = 'googtrans=/fr/' + lang + '; path=/'; }
            location.reload();
        };

        // Sens de lecture seulement. On ne touche PAS à l'attribut lang :
        // Google doit voir que la page d'origine est en français.
        document.documentElement.dir = (lire() === 'ar') ? 'rtl' : 'ltr';
    })();
</script>

{{-- PROTECTION GLOBALE DES PRIX (MAD / DH) --}}
{{-- Ce script s'exécute sur toutes les pages pour empêcher Google Translate 
     de traduire "MAD" ou "DH" en "إماراتي" (Dirham émirati) --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        function protegerPrix() {
            // On cible tous les éléments de la page
            document.querySelectorAll('span, div, p, td, th, li').forEach(function(el) {
                // Si le texte contient "MAD" ou "DH", on interdit la traduction
                if (el.textContent.includes('MAD') || el.textContent.includes('DH')) {
                    el.setAttribute('translate', 'no');
                    el.classList.add('notranslate');
                }
            });
        }

        // On lance la protection immédiatement au chargement
        protegerPrix();

        // On relance après un court délai au cas où Google Translate 
        // mettrait du temps à traduire la page
        setTimeout(protegerPrix, 1500);
        setTimeout(protegerPrix, 3000);
    });
</script>