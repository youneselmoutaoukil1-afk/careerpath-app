(function () {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const nombres = document.querySelectorAll('.chiffre, .anneau:not(.chrono) > div');

    nombres.forEach(function (element) {
        const texte = element.firstChild;

        if (!texte || texte.nodeType !== 3) {
            return;
        }

        const fin = parseFloat(texte.textContent.trim());

        if (isNaN(fin) || texte.textContent.trim() === '') {
            return;
        }

        const virgule = texte.textContent.includes('.');
        const debut = performance.now();
        const duree = 1100;

        function etape(maintenant) {
            const avance = Math.min((maintenant - debut) / duree, 1);
            const valeur = fin * (1 - Math.pow(1 - avance, 3));
            texte.textContent = virgule ? valeur.toFixed(2) : Math.round(valeur);

            if (avance < 1) {
                requestAnimationFrame(etape);
            }
        }

        requestAnimationFrame(etape);
    });
})();
