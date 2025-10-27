<?php
session_start();
require_once '../traitement/Auth/config.php';

// Vérifier session
if(!isset($_SESSION['admin']['avenue'], $_SESSION['admin']['Matricul_Agent'])){
    die("Session non configurée correctement !");
}

$admin = $_SESSION['admin'];
$avenue_session = $admin['avenue'];

// Récupérer les enfants de l'avenue avec le nombre de vaccins déjà administrés
$sql = "SELECT e.id_Information, e.nbGarcons, e.nbFilles, e.Identite_tuteurs, e.Numero_tel_tuteurs,
               e.Avenue, e.Quartier, e.Numero_Avenue, e.Statut_information,
               COALESCE(SUM(v.total_vaccines),0) AS vaccinatedChildren
        FROM enfants e
        LEFT JOIN vaccination v ON e.id_Information = v.id_information
        WHERE e.Avenue = :avenue
        GROUP BY e.id_Information
        ORDER BY e.id_Information ASC";
$stmt = $bd->prepare($sql);
$stmt->bindParam(':avenue', $avenue_session);
$stmt->execute();
$enfants = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparer JS
$parents_js = [];
foreach($enfants as $enfant){
    $parents_js[] = [
        'id' => $enfant['id_Information'],
        'name' => $enfant['Identite_tuteurs'],
        'avenue' => $enfant['Avenue'],
        'parcelle' => $enfant['Numero_Avenue'],
        'totalChildren' => (int)$enfant['nbGarcons'] + (int)$enfant['nbFilles'],
        'vaccinatedChildren' => (int)$enfant['vaccinatedChildren'],
        'nbGarcons' => (int)$enfant['nbGarcons'],
        'nbFilles' => (int)$enfant['nbFilles'],
        'quartier' => $enfant['Quartier'],
        'statut' => $enfant['Statut_information'],
        'numeroTel' => $enfant['Numero_tel_tuteurs']
    ];
}

// Parcelles uniques
$parcelles_uniques = array_unique(array_column($enfants, 'Numero_Avenue'));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Système de Vaccination</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.card { background: white; border-radius: 0.75rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
.input { border: 1px solid #ddd; border-radius: 0.5rem; padding: 0.5rem 0.75rem; }
.btn { padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 500; cursor: pointer; }
.btn-outline { border: 1px solid #ddd; background: white; }
</style>
</head>
<body class="min-h-screen bg-gray-50 p-6">
<div class="max-w-7xl mx-auto">

  <!-- Navbar -->
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Système de Vaccination</h1>
    <div class="flex gap-4">
      <button id="chatBtn" class="btn bg-blue-600 hover:bg-blue-700 text-white">Chat</button>
      <button id="logoutBtn" class="btn bg-red-600 hover:bg-red-700 text-white">Déconnexion</button>
    </div>
  </div>

  <!-- Titre -->
  <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">
    Système de Validation de Vaccination
  </h2>

  <!-- Filtres -->
  <div class="card mb-6">
    <div class="p-4 flex flex-wrap gap-4 items-center">
      <input type="text" id="searchInput" placeholder="Rechercher un parent..." class="input flex-1">
      <select id="avenueFilter" class="input w-48">
        <option value="<?php echo $avenue_session; ?>">Avenue <?php echo $avenue_session; ?></option>
      </select>
      <select id="parcelleFilter" class="input w-48">
        <option value="">Toutes les parcelles</option>
        <?php foreach($parcelles_uniques as $parcelle): ?>
          <option value="<?php echo $parcelle; ?>">Parcelle <?php echo $parcelle; ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <!-- Liste Parents -->
  <div id="parentsList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>

  <!-- Vue Détail Parent -->
  <div id="parentDetail" class="card mt-8 hidden">
    <div class="p-6">
      <button class="btn btn-outline mb-4" onclick="closeParentDetail()">← Retour</button>
      <h2 id="parentName" class="text-2xl font-semibold mb-2"></h2>
      <p id="parentAvenue" class="text-gray-600"></p>
      <p id="parentParcelle" class="text-gray-600 mb-4"></p>
      <p id="parentChildrenCount" class="font-medium text-blue-700 mb-4"></p>

      <div class="flex items-center gap-4 mb-4">
        <span>Nombre de vaccins à administrer :</span>
        <input type="number" min="0" max="0" value="0" id="vaccInput" class="input w-24">
      </div>

      <button class="btn bg-green-600 hover:bg-green-700 text-white" onclick="applyVaccines()">
        Appliquer Vaccins
      </button>

      <!-- Statistiques -->
      <div class="card mt-8">
        <div class="p-6">
          <h2 class="text-xl font-semibold">Statistiques</h2>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
            <div class="bg-blue-50 p-4 rounded-lg text-center">
              <p id="totalChildren" class="text-2xl font-bold text-blue-800">0</p>
              <p class="text-blue-600">Enfants total</p>
            </div>
            <div class="bg-green-50 p-4 rounded-lg text-center">
              <p id="vaccinatedChildren" class="text-2xl font-bold text-green-800">0</p>
              <p class="text-green-600">Enfants vaccinés</p>
            </div>
            <div class="bg-orange-50 p-4 rounded-lg text-center">
              <p id="totalVaccines" class="text-2xl font-bold text-orange-800">0</p>
              <p class="text-orange-600">Vaccins administrés</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Chat -->
  <div id="chatBox" class="fixed bottom-4 right-4 w-80 bg-white border rounded-lg shadow-lg hidden flex flex-col">
    <div class="bg-blue-600 text-white p-2 rounded-t-lg flex justify-between items-center">
      <span>Chat Superviseur</span>
      <button onclick="toggleChat()" class="font-bold">✖</button>
    </div>
    <div id="chatMessages" class="p-2 flex-1 overflow-y-auto h-48 text-sm"></div>
    <div class="p-2 border-t flex gap-2">
      <input id="chatInput" type="text" placeholder="Écrire un message..." class="flex-1 border rounded p-1">
      <button onclick="sendMessage()" class="btn bg-blue-600 hover:bg-blue-700 text-white">Envoyer</button>
    </div>
  </div>

</div>

<script>
const parents = <?php echo json_encode($parents_js); ?>;
let selectedParent = null;

function renderParents() {
    const search = document.getElementById("searchInput").value.toLowerCase();
    const avenue = document.getElementById("avenueFilter").value;
    const parcelle = document.getElementById("parcelleFilter").value;
    const container = document.getElementById("parentsList");
    container.innerHTML = parents
      .filter(p =>
        p.name.toLowerCase().includes(search) &&
        (avenue === "" || p.avenue === avenue) &&
        (parcelle === "" || p.parcelle === parcelle)
      )
      .map(p => `
        <div class="card cursor-pointer hover:bg-gray-50" onclick="openParentDetail(${p.id})">
          <div class="p-6">
            <h3 class="text-lg font-semibold">${p.name}</h3>
            <p class="text-gray-600">Avenue ${p.avenue}, Parcelle ${p.parcelle}</p>
            <p class="mt-2 text-blue-700 font-medium">${p.totalChildren} enfant(s)</p>
            <p class="text-green-700 font-medium">${p.vaccinatedChildren} vaccin(s) administré(s)</p>
          </div>
        </div>
      `).join('');
}

function openParentDetail(id) {
    selectedParent = parents.find(p => p.id === id);
    document.getElementById("parentName").textContent = selectedParent.name;
    document.getElementById("parentAvenue").textContent = "Avenue " + selectedParent.avenue;
    document.getElementById("parentParcelle").textContent = "Parcelle " + selectedParent.parcelle;
    document.getElementById("parentChildrenCount").textContent = selectedParent.totalChildren + " enfant(s) au total";

    const vaccInput = document.getElementById("vaccInput");
    vaccInput.value = 0;
    vaccInput.max = selectedParent.totalChildren - selectedParent.vaccinatedChildren;

    document.getElementById("parentsList").classList.add("hidden");
    document.getElementById("parentDetail").classList.remove("hidden");

    updateStatistics();
}

function closeParentDetail() {
    document.getElementById("parentDetail").classList.add("hidden");
    document.getElementById("parentsList").classList.remove("hidden");
}

function applyVaccines() {
    const vaccInput = document.getElementById("vaccInput");
    let val = parseInt(vaccInput.value);
    const maxVacc = selectedParent.totalChildren - selectedParent.vaccinatedChildren;

    if(isNaN(val) || val < 0) val = 0;
    if(val > maxVacc){
        alert("Le nombre de vaccins ne peut pas dépasser le nombre d'enfants restants !");
        vaccInput.value = maxVacc;
        return;
    }

    fetch('vacciner.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `idInformation=${selectedParent.id}&nbVaccins=${val}`
    })
    .then(resp => resp.json())
    .then(data => {
        if(data.success){
            // Mettre à jour côté JS
            selectedParent.vaccinatedChildren += val;
            vaccInput.max = selectedParent.totalChildren - selectedParent.vaccinatedChildren;
            vaccInput.value = 0;
            updateStatistics();
            renderParents(); // ✅ mettre à jour la liste
            alert(data.message);
        } else {
            alert("Erreur : " + data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("Erreur lors de l'enregistrement de la vaccination");
    });
}

function updateStatistics() {
    document.getElementById("totalChildren").textContent = selectedParent.totalChildren;
    document.getElementById("vaccinatedChildren").textContent = selectedParent.vaccinatedChildren;
    document.getElementById("totalVaccines").textContent = selectedParent.vaccinatedChildren;
}

document.addEventListener("DOMContentLoaded", () => {
    renderParents();
    document.getElementById("searchInput").addEventListener("input", renderParents);
    document.getElementById("avenueFilter").addEventListener("change", renderParents);
    document.getElementById("parcelleFilter").addEventListener("change", renderParents);
});

document.getElementById("logoutBtn").addEventListener("click", () => {
    window.location.href = "../traitement/deconnexion.php"; 
});

const chatBox = document.getElementById("chatBox");
document.getElementById("chatBtn").addEventListener("click", toggleChat);
function toggleChat() { chatBox.classList.toggle("hidden"); }

function sendMessage() {
    const input = document.getElementById("chatInput");
    if(input.value.trim() === "") return;
    const messages = document.getElementById("chatMessages");
    const msgDiv = document.createElement("div");
    msgDiv.textContent = "Vous: " + input.value;
    msgDiv.className = "mb-1 text-gray-800";
    messages.appendChild(msgDiv);
    messages.scrollTop = messages.scrollHeight;
    input.value = "";
    setTimeout(() => {
        const reply = document.createElement("div");
        reply.textContent = "Superviseur: Message reçu ✔";
        reply.className = "mb-1 text-blue-700";
        messages.appendChild(reply);
        messages.scrollTop = messages.scrollHeight;
    }, 800);
}
</script>
</body>
</html>
