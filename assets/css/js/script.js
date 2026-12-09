const languageSelect = document.getElementById('language');

function changeLanguage(language) {
    document.querySelectorAll('[data-kk]').forEach(element => {
        element.textContent = element.dataset[language];
    });

    document.documentElement.lang = language;
    localStorage.setItem('renome-language', language);
}

const savedLanguage = localStorage.getItem('renome-language') || 'kk';

languageSelect.value = savedLanguage;
changeLanguage(savedLanguage);

languageSelect.addEventListener('change', function() {
    changeLanguage(this.value);
});
