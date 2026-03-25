document.addEventListener("DOMContentLoaded", () => {
    // Sélectionne tous les éléments avec la classe 'fade-in'
    const elementsToFadeIn = document.querySelectorAll('.fade-in');

    // Options de l'observateur (déclenche quand 15% de l'élément est visible)
    const observerOptions = {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    };

    // Création de l'observateur
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Ajoute la classe 'visible' qui déclenche la transition CSS
                entry.target.classList.add('visible');
                // Arrête d'observer cet élément une fois apparu
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Applique l'observateur à chaque élément
    elementsToFadeIn.forEach(element => {
        observer.observe(element);
    });
});