<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}


$admin = $_SESSION['admin'];
$quartier = $admin['Nom_Comune'];     // Quartier de l'agent
$avenue = $admin['avenue'];         // Avenue de l'agent
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Formulaire d'Enregistrement des Enfants</title>
<style>
body { font-family: Arial; background: #f7f9fc; margin: 20px; display: flex; justify-content: center; }
.form-container { background: white; border: 1px solid #ddd; border-radius: 6px; max-width: 500px; width: 100%; padding: 20px 30px; box-shadow: 0 4px 12px rgb(0 0 0 / 0.1); }
h2 { color: #306fe0; text-align: center; margin-bottom: 25px; }
fieldset { border: none; margin-bottom: 20px; padding: 0; }
legend { font-weight: 600; color: #333; font-size: 1.1em; margin-bottom: 12px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.95em; color: #444; }
.form-row { display: flex; gap: 20px; margin-bottom: 15px; }
.form-row > div { flex: 1; display: flex; flex-direction: column; }
input[type="number"], input[type="text"], select { border: 1px solid #ccc; padding: 8px 10px; font-size: 1em; border-radius: 4px; transition: border-color 0.3s ease; }
input:focus, select:focus { border-color: #306fe0; outline: none; }
input[readonly] { background-color: #e9ecef; cursor: not-allowed; }
.button-row { display: flex; justify-content: flex-end; gap: 15px; }
button { padding: 8px 18px; font-size: 1em; border: none; border-radius: 4px; cursor: pointer; }
.btn-validate { background: #28a745; color: white; }
.btn-validate:hover { background: #218838; }
.btn-chat { background: transparent; border: 1px solid #306fe0; color: #306fe0; }
.btn-chat:hover { background: #306fe0; color: white; }
.btn-logout { background: #d43f3f; color: white; }
.btn-logout:hover { background: #a83232; }
.agent-info { background: #e9f0ff; border: 1px solid #306fe0; border-radius: 6px; padding: 15px 20px; margin-bottom: 25px; }
.agent-info h3 { margin-top: 0; color: #306fe0; }
.agent-info p { margin: 5px 0; font-size: 0.95em; color: #333; }
</style>
</head>
<body>

<div class="form-container">

  <!-- Infos agent connecté -->
  <div class="agent-info">
    <h3>Informations de l'Agent Connecté</h3>
    <p><strong>Nom :</strong> <?= htmlspecialchars($admin['Nom_Agent']); ?></p>
    <p><strong>Prénom :</strong> <?= htmlspecialchars($admin['Prenom_Agent']); ?></p>
    <p><strong>Quartier :</strong> <?= htmlspecialchars($quartier); ?></p>
    <p><strong>Avenue :</strong> <?= htmlspecialchars($avenue); ?></p>
  </div>

  <h2>Formulaire d'Enregistrement des Enfants</h2>
  <?php include '../src/notification.php'; ?>

  <form id="registrationForm" method="POST" action="../traitement/agent/enregistrement.php">

    <fieldset>
      <legend>Informations sur les Enfants</legend>
      <div class="form-row">
        <div>
          <label for="nbGarcons">Nombre de garçons</label>
          <input type="number" id="nbGarcons" name="nbGarcons" min="0" placeholder="Ex : 2" required />
        </div>
        <div>
          <label for="nbFilles">Nombre de filles</label>
          <input type="number" id="nbFilles" name="nbFilles" min="0" placeholder="Ex : 3" required />
        </div>
      </div>
    </fieldset>

    <fieldset>
      <legend>Informations sur le Tuteur</legend>
      <div class="form-row">
        <div>
          <label for="tutorName">Nom du tuteur</label>
          <input type="text" id="tutorName" name="tutorName" placeholder="Ex : Madame Adama Kone" required />
        </div>
        <div>
          <label for="tutorPhone">Téléphone du tuteur</label>
          <input type="text" id="tutorPhone" name="tutorPhone" placeholder="+225 07 00 00 00 00" pattern="^\+?\d{1,4}.*$" required />
        </div>
      </div>
    </fieldset>

    <fieldset>
      <legend>Adresse</legend>
      <div class="form-row">
        <div>
          <label for="quartier">Quartier</label>
          <input type="text" id="quartier" name="quartier" value="<?= htmlspecialchars($quartier); ?>" readonly />
        </div>
        <div>
          <label for="avenue">Avenue</label>
          <input type="text" id="avenue" name="avenue" value="<?= htmlspecialchars($avenue); ?>" readonly />
        </div>
      </div>
      <div style="max-width: 120px; margin-bottom: 20px;">
        <label for="avenueNumber">Numéro d'Avenue</label>
        <input type="text" id="avenueNumber" name="avenueNumber" placeholder="123" required />
      </div>
    </fieldset>

    <div class="button-row">
      <button type="submit" class="btn-validate">Valider</button>
      <button type="button" class="btn-chat" onclick="openChat()">Chat</button>
      <button type="button" class="btn-logout" onclick="logout()">Déconnexion</button>
    </div>

  </form>
</div>

<script>
function openChat() { window.location.href = "./chat.php"; }
function logout() { if(confirm("Voulez-vous vraiment vous déconnecter ?")) window.location.href = "../traitement/deconnexion.php"; }
</script>

</body>
</html>
