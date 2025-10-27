<?php
session_start();
require_once '../traitement/Auth/config.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<style>
  :root {
    --primary-color: #2563eb;
    --secondary-color: #1e40af;
    --text-color: #333;
    --light-bg: #f8fafc;
    --border-color: #e2e8f0;
    --error-color: #dc2626;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
  body { background-color: var(--light-bg); color: var(--text-color); line-height: 1.6; padding: 20px; }

  .overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 9999; }
  .overlay.active { display: flex; }

  .container { position: relative; width: 100%; max-width: 400px; background: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); padding: 24px; }
  .fermer-btn { position: absolute; top: 8px; right: 8px; color: #f87171; background: none; border: none; font-weight: 600; font-size: 18px; cursor: pointer; }
  h1 { text-align: center; color: var(--primary-color); margin-bottom: 20px; font-size: 24px; }

  .form-group { margin-bottom: 16px; }
  label { display: block; color: #374151; font-weight: 600; margin-bottom: 8px; }
  input[type="text"], select { width: 100%; padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none; box-sizing: border-box; }
  input[type="text"]:focus, select:focus { border-color: var(--primary-color); box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2); }

  button[type="submit"] { padding: 8px 16px; background-color: var(--primary-color); color: white; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-size: 16px; font-weight: 500; transition: background-color 0.3s ease; }
  button[type="submit"]:hover { background-color: var(--secondary-color); }
</style>
</head>
<body>

<div class="overlay" id="formOverlay">
  <div class="container">
    <button class="fermer-btn" onclick="fermerFormulaire()">✖</button>

    <h1>Formulaire d'enregistrement d'agent</h1>
    <form id="agentForm" method="POST" action="../traitement/pages_traitement/traitement_agent.php">
      <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" placeholder="Entrez le nom" required />
      </div>

      <div class="form-group">
        <label for="postnom">Postnom</label>
        <input type="text" id="postnom" name="postnom" placeholder="Entrez le postnom" required />
      </div>

      <div class="form-group">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" placeholder="Entrez le prénom" required />
      </div>

      <!-- Champ Département -->
      <div class="form-group">
        <label for="departement">Département</label>
        <select name="departement" id="departement" required>
          <option value="" disabled selected>-- Sélectionnez un département --</option>
          <?php
            $Commune_affectation = $_SESSION['admin']['Commune_affectation'] ?? '';
            if($Commune_affectation){
              $rqt = "SELECT Nom_departement FROM departement WHERE Commune_affectation = :Commune_affectation ORDER BY Nom_departement";
              $smtp = $bd->prepare($rqt);
              $smtp->bindParam(':Commune_affectation', $Commune_affectation);
              $smtp->execute();
              $departement = $smtp->fetchAll(PDO::FETCH_COLUMN);
              foreach ($departement as $nom) {
                echo '<option value="' . htmlspecialchars($nom) . '">' . htmlspecialchars($nom) . '</option>';
              }
            }
          ?>
        </select>
      </div>






      <!-- Champ Avenue dynamique lié au département -->
      <div class="form-group">
        <label for="avenue">Avenue</label>
        <select name="avenue" id="avenue" required>
          <option value="" disabled selected>-- Sélectionnez une avenue --</option>
          <?php
            if($Commune_affectation){
              $rqt2 = "SELECT nom_avenue , quartier
              FROM avenue
              WHERE quartier = :Commune_affectation
              ORDER BY nom_avenue";
              $smtp2 = $bd->prepare($rqt2);
              $smtp2->bindParam(':Commune_affectation', $Commune_affectation);
              $smtp2->execute();
              $avenues = $smtp2->fetchAll(PDO::FETCH_ASSOC);
              foreach ($avenues as $av) {
                echo '<option value="' . htmlspecialchars($av['nom_avenue']) . '">'
                     . htmlspecialchars($av['nom_avenue']) . ' ('. htmlspecialchars($av['quartier']) . ')</option>';
              }
            }
          ?>
        </select>
      </div>

      <button type="submit">Enregistrer</button>
    </form>
  </div>
</div>

<script>
  function ouvrirFormulaire() { document.getElementById('formOverlay').classList.add('active'); }
  function fermerFormulaire() { document.getElementById('formOverlay').classList.remove('active'); }

  const btnNew = document.getElementById("New_Agent");
  if(btnNew){ btnNew.addEventListener('click', ouvrirFormulaire); }
</script>

</body>
</html>
