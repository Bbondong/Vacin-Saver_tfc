<?php 
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['Role'] != 'Admin') {
    header('Location: ../index.php'); 
    exit;
}

require_once '../traitement/Auth/config.php';
$Commune_affectation = $_SESSION['admin']['Commune_affectation'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Agent</title>
    <link rel="stylesheet" href="../style/Agent.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      .modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        visibility: hidden;
        opacity: 0;
        transition: opacity 0.3s ease;
      }
      .modal-overlay.active {
        visibility: visible;
        opacity: 1;
      }
      .modal-content {
        background: white;
        border-radius: 10px;
        padding: 2rem 2.5rem;
        max-width: 400px;
        width: 90%;
        box-shadow: 0 0 20px rgba(0,0,0,0.25);
        position: relative;
      }
      .modal-content label {
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: block;
        color: #333;
      }
      .modal-content input[type="text"] {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        margin-bottom: 1.5rem;
        transition: border-color 0.3s ease;
      }
      .modal-content input[type="text"]:focus {
        border-color: #ef4444;
        outline: none;
      }
      .btn-action {
        background-color: #ef4444;
        color: white;
        border: none;
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease;
      }
      .btn-action:hover { background-color: #b91c1c; }
      .agentInfo { font-weight: 600; color: #333; min-height: 1.5em; margin-left: 1rem; flex-grow: 1; }
      .form-footer { display: flex; align-items: center; justify-content: space-between; }
      .animate-spin { animation: spin 1s linear infinite; }
      @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
      .closeFormBtn { position: absolute; top: 12px; right: 12px; background: transparent; border: none; font-size: 1.5rem; font-weight: bold; color: #999; cursor: pointer; transition: color 0.3s ease; }
      .closeFormBtn:hover { color: #ef4444; }
    </style>
</head>
<body>
<?php include '../src/header.php'; ?>
<div class="Conteneur_app p-6">
    <div class="Conteneur_btn flex flex-wrap gap-2 mb-6">
        <button id="New_Agent" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">créé un compte agent</button>
        <button id="change_password" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">change password Agent</button>
        <button id="btnDeconnecterAgent" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">deconnecter un agent</button>
        <button id="btnSupprimerAgent" class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">supprimer un agent</button>
    </div>

    <div class="Text mb-4"><p>Liste agent Actif : <span></span></p></div>

    <div class="Conteneur_list">
    <?php
        $sql = "SELECT a.Matricul_Agent, a.Nom_Agent, a.Prenom_Agent, a.statut, a.id_Departement, D.Nom_departement 
                FROM agent a 
                INNER JOIN departement D ON a.id_Departement = D.id_Departement 
                WHERE D.Commune_affectation = :Comunne AND a.statut = 'connecter'";
        try {
            $stmt = $bd->prepare($sql);
            $stmt->bindParam(':Comunne', $Commune_affectation);
            $stmt->execute();
            $agents = $stmt->fetchAll();
            if ($agents) {
                foreach ($agents as $row) {
                    echo '<div class="Conteneur_agent p-3 border rounded mb-2 bg-white shadow-sm">
                            <div class="identite">
                                <h4 class="font-semibold text-gray-800">' 
                                . htmlspecialchars($row['Nom_Agent']) . ' ' . htmlspecialchars($row['Prenom_Agent']) 
                                . ' - Département : ' . htmlspecialchars($row['Nom_departement']) 
                                . ' - Matricule : ' . htmlspecialchars($row['Matricul_Agent']) 
                                . '</h4>
                            </div>
                          </div>';
                }
            } else {
                echo "<h1>0 Agent en Ligne !</h1>";
            }
        } catch(PDOException $e) {
            echo "Erreur lors de l'exécution de la requête: " . $e->getMessage();
        }
    ?>
    </div>
</div>

<!-- Modal Déconnexion -->
<div id="modalDeconnexion" class="modal-overlay" aria-hidden="true">
  <form id="formDeconnexion" class="modal-content" autocomplete="off" onsubmit="return false;">
    <button type="button" class="closeFormBtn">&times;</button>
    <label for="matriculeDeconnexion">Matricule de l'agent</label>
    <input type="text" id="matriculeDeconnexion" placeholder="Saisir matricule..." />
    <div class="form-footer">
      <button id="btnConfirmerDeconnexion" class="btn-action">Déconnecter</button>
      <div id="agentInfoDeconnexion" class="agentInfo">Agent: -</div>
    </div>
  </form>
</div>

<!-- Modal Suppression -->
<div id="modalSuppression" class="modal-overlay" aria-hidden="true">
  <form id="formSuppression" class="modal-content" autocomplete="off" onsubmit="return false;">
    <button type="button" class="closeFormBtn">&times;</button>
    <label for="matriculeSuppression">Matricule de l'agent</label>
    <input type="text" id="matriculeSuppression" placeholder="Saisir matricule..." />
    <div class="form-footer">
      <button id="btnConfirmerSuppression" class="btn-action">Supprimer</button>
      <div id="agentInfoSuppression" class="agentInfo">Agent: -</div>
    </div>
  </form>
</div>

<div id="conteneur_formulaire"></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- Modal Déconnexion ---
    const modalDeconnexion = document.getElementById('modalDeconnexion');
    const btnOpenDeconnexion = document.getElementById('btnDeconnecterAgent');
    const matriculeDeconnexion = document.getElementById('matriculeDeconnexion');
    const agentInfoDeconnexion = document.getElementById('agentInfoDeconnexion');
    const btnConfirmerDeconnexion = document.getElementById('btnConfirmerDeconnexion');

    function openModal(modal) { modal.classList.add('active'); modal.setAttribute('aria-hidden','false'); }
    function closeModal(modal) { modal.classList.remove('active'); modal.setAttribute('aria-hidden','true'); }
    function resetInfo(info) { info.textContent = 'Agent: -'; }
    function showLoading(info) { info.innerHTML = 'Chargement <span class="animate-spin inline-block w-5 h-5 border-2 border-red-600 border-t-transparent rounded-full"></span>'; }

    btnOpenDeconnexion.addEventListener('click', () => { 
        openModal(modalDeconnexion); matriculeDeconnexion.value=''; resetInfo(agentInfoDeconnexion); matriculeDeconnexion.focus(); 
    });
    modalDeconnexion.querySelector('.closeFormBtn').addEventListener('click', () => closeModal(modalDeconnexion));
    modalDeconnexion.addEventListener('click', e => { if(e.target === modalDeconnexion) closeModal(modalDeconnexion); });

    let timeoutDeconnexion;
    matriculeDeconnexion.addEventListener('input', () => {
        const matricule = matriculeDeconnexion.value.trim().toUpperCase();
        if(timeoutDeconnexion) clearTimeout(timeoutDeconnexion);
        if(!matricule) { resetInfo(agentInfoDeconnexion); return; }
        showLoading(agentInfoDeconnexion);
        timeoutDeconnexion = setTimeout(() => {
            fetch(`get_agent.php?matricule=${matricule}`)
                .then(res => res.json())
                .then(data => {
                    if(data.success) agentInfoDeconnexion.textContent = `Agent: ${data.nom} ${data.prenom}`;
                    else agentInfoDeconnexion.textContent = 'Agent: Inconnu';
                })
                .catch(()=> agentInfoDeconnexion.textContent='Agent: Inconnu');
        }, 500);
    });

    btnConfirmerDeconnexion.addEventListener('click', () => {
        const matricule = matriculeDeconnexion.value.trim().toUpperCase();
        if(!matricule) { alert('Veuillez saisir un matricule.'); return; }
        fetch('deconnect_agent.php', {
            method: 'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: `matricule=${matricule}`
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success) { alert(`Agent ${matricule} déconnecté.`); closeModal(modalDeconnexion); location.reload(); }
            else alert('Erreur: '+(data.error||'Agent non trouvé'));
        });
    });

    // --- Modal Suppression ---
    const modalSuppression = document.getElementById('modalSuppression');
    const matriculeSuppression = document.getElementById('matriculeSuppression');
    const agentInfoSuppression = document.getElementById('agentInfoSuppression');
    const btnConfirmerSuppression = document.getElementById('btnConfirmerSuppression');

    const btnOpenSuppression = document.getElementById('btnSupprimerAgent');
    btnOpenSuppression.addEventListener('click', () => { openModal(modalSuppression); matriculeSuppression.value=''; resetInfo(agentInfoSuppression); matriculeSuppression.focus(); });
    modalSuppression.querySelector('.closeFormBtn').addEventListener('click', () => closeModal(modalSuppression));
    modalSuppression.addEventListener('click', e => { if(e.target === modalSuppression) closeModal(modalSuppression); });

    let timeoutSuppression;
    matriculeSuppression.addEventListener('input', () => {
        const matricule = matriculeSuppression.value.trim().toUpperCase();
        if(timeoutSuppression) clearTimeout(timeoutSuppression);
        if(!matricule) { resetInfo(agentInfoSuppression); return; }
        showLoading(agentInfoSuppression);
        timeoutSuppression = setTimeout(() => {
            fetch(`get_agent.php?matricule=${matricule}`)
                .then(res => res.json())
                .then(data => {
                    if(data.success) agentInfoSuppression.textContent = `Agent: ${data.nom} ${data.prenom}`;
                    else agentInfoSuppression.textContent = 'Agent: Inconnu';
                })
                .catch(()=> agentInfoSuppression.textContent='Agent: Inconnu');
        }, 500);
    });

    btnConfirmerSuppression.addEventListener('click', () => {
        const matricule = matriculeSuppression.value.trim().toUpperCase();
        if(!matricule) { alert('Veuillez saisir un matricule.'); return; }
        fetch('delete_agent.php', {
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:`matricule=${matricule}`
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success) { alert(`Agent ${matricule} supprimé.`); closeModal(modalSuppression); location.reload(); }
            else alert('Erreur: '+(data.error||'Agent non trouvé'));
        });
    });
});
</script>

<script src="../style/js/change_password.js"></script>
<script src="../style/js/confirm_password.js"></script>
<script src="../style/Agent.js"></script>
</body>
</html>
