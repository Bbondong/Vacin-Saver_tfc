document.getElementById("New_Agent").addEventListener('click', () => {
    fetch("../src/formulaire.php")
        .then(response => response.text())
        .then(data => {
            const conteneur = document.getElementById("conteneur_formulaire");
            conteneur.innerHTML = data;

            const overlay = conteneur.querySelector('#formOverlay');
            if (!overlay) return;

            // Affiche l'overlay
            overlay.classList.add('active');

            // Bouton croix
            const btnFermer = overlay.querySelector('.fermer-btn');
            if (btnFermer) {
                btnFermer.addEventListener('click', () => {
                    overlay.classList.remove('active'); // cache l'overlay
                });
            }

            // Formulaire d'agent
            const form = overlay.querySelector('#agentForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(form);

                    fetch('../traitement/traitement_agent.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(resp => resp.json())
                    .then(data => {
                        showNotification(data.success, data.message, data.matricul, data.password);
                        if (data.success) {
                            overlay.classList.remove('active'); // ferme le modal
                            form.reset();
                        }
                    })
                    .catch(() => showNotification(false, 'Erreur lors de la requête'));
                });
            }
        })
        .catch(error => console.error('Erreur de chargement du formulaire :', error));
});

// Notification sécurisée
function showNotification(success, message, matricul ="", password ="") {
    const existing = document.getElementById('notificationBox');
    if (existing) existing.remove();

    const notif = document.createElement('div');
    notif.id = 'notificationBox';
    notif.style.position = 'fixed';
    notif.style.top = '20px';
    notif.style.right = '20px';
    notif.style.padding = '20px 25px';
    notif.style.backgroundColor = success ? '#22c55e' : '#ef4444';
    notif.style.color = 'white';
    notif.style.fontWeight = '600';
    notif.style.borderRadius = '6px';
    notif.style.boxShadow = '0 4px 8px rgba(0,0,0,0.2)';
    notif.style.zIndex = 10000;
    notif.style.maxWidth = '400px';
    notif.style.whiteSpace = 'pre-line';

    // Texte sécurisé
    let text = message;
    if (matricul) text += `\nMatricule : ${matricul}`;
    if (password) text += `\nMot de passe : ${password}`;
    notif.textContent = text;

    document.body.appendChild(notif);

    setTimeout(() => {
        notif.style.transition = 'opacity 0.5s ease';
        notif.style.opacity = '0';
        setTimeout(() => notif.remove(), 500);
    }, 4000);
}
