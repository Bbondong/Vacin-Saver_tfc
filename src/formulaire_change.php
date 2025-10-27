<?php
session_start();
require_once '../traitement/Auth/config.php';
?>

<div id="formOverlay" style="position: fixed; inset: 0; background-color: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
  <div style="position: relative; width: 100%; max-width: 450px; background: white; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); padding: 24px;">

    <button class="fermer-btn" style="position: absolute; top: 8px; right: 8px; color: #f87171; background: none; border: none; font-weight: 600; font-size: 18px; cursor: pointer;">✕</button>

    <!-- Formulaire recherche matricule -->
    <form id="matriculeForm">
      <div style="margin-bottom: 16px;">
        <label for="matricule" style="display:block; color:#374151; font-weight:600; margin-bottom:8px;">Matricule de l'Agent</label>
        <input type="text" id="matricule" name="matricule" placeholder="Ex: AGT-12345" required style="width:100%; padding:8px 12px; border:1px solid #d1d5db; border-radius:6px;">
        <p style="color:#6b7280; font-size:12px; margin-top:4px;">Saisissez le matricule exact de l'agent</p>
      </div>
      <div style="text-align:right;">
        <button type="submit" style="padding:8px 16px; background-color:#2563eb; color:white; border:none; border-radius:6px; cursor:pointer;">Rechercher</button>
      </div>
    </form>

    <!-- Formulaire complet pour modifier l'agent -->
    <form id="editForm" style="display:none; margin-top:20px;">
      <input type="hidden" name="matricule" id="hiddenMatricule">

      <div style="margin-bottom:12px;">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:12px;">
        <label for="postnom">Postnom</label>
        <input type="text" id="postnom" name="postnom" required style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
      </div>
      <div style="margin-bottom:12px;">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" required style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
      </div>

      <!-- Champ Département -->
      <div style="margin-bottom:12px;">
        <label for="departement">Département</label>
        <select id="departement" name="departement" required style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
          <option value="" disabled selected>-- Sélectionnez un département --</option>
          <?php
            $queryDep = $bd->query("SELECT id_departement, nom_departement FROM departement ORDER BY nom_departement ASC");
            while($dep = $queryDep->fetch(PDO::FETCH_ASSOC)) {
                echo '<option value="'.htmlspecialchars($dep['id_departement']).'">'.htmlspecialchars($dep['nom_departement']).'</option>';
            }
          ?>
        </select>
      </div>

      <!-- Champ Avenue dynamique -->
      <div style="margin-bottom:12px;">
        <label for="avenue">Avenue</label>
        <select id="avenue" name="avenue" required style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
          <option value="" disabled selected>-- Sélectionnez une avenue --</option>
          <?php
            $queryAvenue = $bd->query("
              SELECT a.id_avenue, a.nom_avenue, d.nom_departement
              FROM avenue a
              JOIN departement d ON a.id_departement = d.id_departement
              ORDER BY d.nom_departement, a.nom_avenue ASC
            ");
            while($av = $queryAvenue->fetch(PDO::FETCH_ASSOC)) {
                echo '<option value="'.htmlspecialchars($av['id_avenue']).'">'
                     .htmlspecialchars($av['nom_avenue']).' ('.htmlspecialchars($av['nom_departement']).')</option>';
            }
          ?>
        </select>
      </div>

      <div style="margin-bottom:12px;">
        <label for="newPassword">Nouveau mot de passe</label>
        <input type="password" id="newPassword" name="newPassword" placeholder="Laisser vide si inchangé" style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
      </div>

      <div style="margin-bottom:12px;">
        <label for="confirmPassword">Confirmer mot de passe</label>
        <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Laisser vide si inchangé" style="width:100%; padding:8px; border:1px solid #d1d5db; border-radius:6px;">
      </div>

      <div style="display:flex; justify-content:space-between; margin-top:16px;">
        <button type="button" id="returnBtn" style="padding:8px 16px; background-color:#6b7280; color:white; border:none; border-radius:6px; cursor:pointer;">Retour</button>
        <button type="submit" style="padding:8px 16px; background-color:#2563eb; color:white; border:none; border-radius:6px; cursor:pointer;">Enregistrer</button>
      </div>
    </form>

  </div>
</div>
