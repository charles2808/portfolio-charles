document.addEventListener('DOMContentLoaded', () => {
    
    // --- GESTION DU MENU BURGER MOBILE ---
    const burger = document.querySelector('.burger');
    const nav = document.querySelector('.nav-links');

    if(burger) {
        burger.addEventListener('click', () => {
            // Fait glisser le menu sur la droite
            nav.classList.toggle('nav-active');
            
            // Anime les lignes du burger en croix
            burger.classList.toggle('toggle');
        });
    }

    // --- GESTION DU FORMULAIRE DE CONTACT ---
    const contactForm = document.getElementById('contact-form');
    
    if(contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault(); 
            
            const name = document.getElementById('name').value;
            const sujet = document.getElementById('sujet').options[document.getElementById('sujet').selectedIndex].text;
            
            alert(`Salutations ${name} !\n\nVotre missive concernant "${sujet}" a bien été confiée à notre meilleur corbeau. Arthur Péniakov y répondra entre deux fermentations.`);
            
            contactForm.reset();
        });
    }
});