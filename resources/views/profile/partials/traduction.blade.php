<!-- Script de traduction automatique -->
<div id="google_translate_element" style="display:none;"></div>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'fr',
    includedLanguages: 'ar,en,fr',
    autoDisplay: false
  }, 'google_translate_element');
}
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let currentLang = "{{ app()->getLocale() }}"; 
        
        if (currentLang === 'ar' || currentLang === 'en') {
            let checkExist = setInterval(function() {
                let select = document.querySelector('.goog-te-combo');
                if (select) {
                    select.value = currentLang;
                    select.dispatchEvent(new Event('change'));
                    clearInterval(checkExist);
                }
            }, 500);
        }
    });
</script>