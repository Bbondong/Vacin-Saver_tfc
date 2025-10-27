document.getElementById("change_password").addEventListener('click', () => {
    fetch("../src/formulaire_change.php")
    .then(resp => resp.text())
    .then(html => {
        const conteneur = document.getElementById("conteneur_formulaire");
        conteneur.innerHTML = html;

        const overlay = conteneur.querySelector('#formOverlay');
        const matriculeForm = overlay.querySelector('#matriculeForm');
        const editForm = overlay.querySelector('#editForm');
        const returnBtn = overlay.querySelector('#returnBtn');
        const btnFermer = overlay.querySelector('.fermer-btn');

        overlay.style.display = 'flex';

        btnFermer.addEventListener('click', () => overlay.style.display = 'none');
        returnBtn.addEventListener('click', () => {
            editForm.style.display = 'none';
            matriculeForm.style.display = 'block';
        });

        matriculeForm.addEventListener('submit', e => {
            e.preventDefault();
            const matricule = matriculeForm.querySelector('#matricule').value.trim();
            if(!matricule) return;

            fetch('../traitement/rechercher_agent.php', {
                method:'POST',
                headers:{'Content-Type':'application/x-www-form-urlencoded'},
                body:`matricule=${encodeURIComponent(matricule)}`
            })
            .then(r => r.json())
            .then(data => {
                if(data.success){
                    matriculeForm.style.display = 'none';
                    editForm.style.display = 'block';

                    // remplir les champs
                    editForm.querySelector('#hiddenMatricule').value = data.agent.Matricule;
                    editForm.querySelector('#nom').value = data.agent.Nom_Agent;
                    editForm.querySelector('#postnom').value = data.agent.Postnom_Agent;
                    editForm.querySelector('#prenom').value = data.agent.Prenom_Agent;
                    editForm.querySelector('#email').value = data.agent.Email;
                    editForm.querySelector('#departement').value = data.agent.Departement;
                } else {
                    showNotification(false, data.message);
                }
            })
            .catch(()=>showNotification(false,'Erreur lors de la requête'));
        });

        editForm.addEventListener('submit', e => {
            e.preventDefault();
            const newPassword = editForm.querySelector('#newPassword').value;
            const confirmPassword = editForm.querySelector('#confirmPassword').value;

            if(newPassword && newPassword !== confirmPassword){
                alert('Les mots de passe ne correspondent pas');
                return;
            }

            fetch('../traitement/traitement_password.php', {
                method:'POST',
                body: new FormData(editForm)
            })
            .then(r => r.json())
            .then(data => {
                showNotification(data.success, data.message);
                if(data.success){
                    editForm.reset();
                    editForm.style.display = 'none';
                    matriculeForm.style.display = 'block';
                }
            })
            .catch(()=>showNotification(false,'Erreur lors de la requête'));
        });
    })
    .catch(err => console.error('Erreur chargement formulaire:', err));
});

function showNotification(success, message){
    const existing = document.getElementById('notificationBox');
    if(existing) existing.remove();

    const notif = document.createElement('div');
    notif.id = 'notificationBox';
    notif.style.position = 'fixed';
    notif.style.top='20px';
    notif.style.right='20px';
    notif.style.padding='15px 25px';
    notif.style.backgroundColor = success?'#22c55e':'#ef4444';
    notif.style.color='white';
    notif.style.fontWeight='600';
    notif.style.borderRadius='6px';
    notif.style.boxShadow='0 4px 8px rgba(0,0,0,0.2)';
    notif.style.zIndex=10000;
    notif.style.maxWidth='300px';
    notif.style.whiteSpace='pre-line';
    notif.textContent=message;
    document.body.appendChild(notif);

    setTimeout(()=>{
        notif.style.transition='opacity 0.5s ease';
        notif.style.opacity='0';
        setTimeout(()=>notif.remove(),500);
    },4000);
}
