<?php
session_start();
require_once '../traitement/Auth/config.php';

// Vérifier si connecté
if (!isset($_SESSION['admin']) && !isset($_SESSION['admin'])) {
    header('Location: ../index.php');
    exit;
}

// Récupérer ma commune et mon identité
if (isset($_SESSION['admin'])) {
    $me_type = 'agent';
    $me_id   = $_SESSION['admin']['Matricul_Agent'];
    $maCommune = $_SESSION['admin']['Nom_Comune'];
}

// Récupérer les superviseurs/admins de la même commune
$stmt = $bd->prepare("
    SELECT Matricul_admin, Nom_Admin, Post_nom_admin, Prenom_admin
    FROM admin
    WHERE Commune_affectation = :commune
    ORDER BY Nom_Admin ASC
");
$stmt->execute(['commune'=>$maCommune]);
$superviseurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ChatRapide - Discussion</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
#messages { scrollbar-width: thin; scrollbar-color: #a3bffa transparent; }
#messages::-webkit-scrollbar { width: 8px; }
#messages::-webkit-scrollbar-track { background: transparent; }
#messages::-webkit-scrollbar-thumb { background-color: #a3bffa; border-radius: 10px; border: 2px solid transparent; }
</style>
</head>
<body class="bg-gray-50 select-none max-h-screen overflow-hidden font-sans text-gray-800">
<div class="flex flex-col h-screen">
  <!-- Header global -->
  <header class="flex items-center justify-between bg-white border-b border-gray-300 px-5 py-3 shadow-sm">
    <div class="text-2xl font-extrabold text-indigo-600">ChatRapide</div>
    <div>
      <button onclick="window.location.href='../traitement/deconnexion.php'" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded px-3 py-1">Déconnexion</button>
    </div>
  </header>

  <div class="flex flex-1 min-h-0 overflow-hidden">
    <!-- Sidebar contacts -->
    <aside class="w-72 bg-white border-r border-gray-300 flex flex-col">
      <div class="px-4 py-3">
        <h2 class="font-semibold text-gray-700 mb-3">Discussions</h2>
        <input type="search" id="searchContacts" placeholder="Rechercher..." class="w-full rounded-md border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400" />
      </div>
      <nav id="contactsList" class="flex-1 overflow-y-auto">
        <ul>
          <?php foreach($superviseurs as $sup):
            $fullName = $sup['Prenom_admin'].' '.$sup['Post_nom_admin'].' '.$sup['Nom_Admin'];
            $avatarUrl = "https://ui-avatars.com/api/?name=".urlencode($fullName)."&background=".dechex(rand(0x100000,0xFFFFFF))."&color=ffffff&size=128";
          ?>
          <li class="flex items-center space-x-3 px-4 py-3 border-t border-gray-100 hover:bg-indigo-50 cursor-pointer" 
              data-id="<?= $sup['Matricul_admin'] ?>" 
              data-type="admin" 
              data-name="<?= htmlspecialchars($fullName) ?>" 
              data-avatar="<?= $avatarUrl ?>">
            <img src="<?= $avatarUrl ?>" class="w-10 h-10 rounded-full object-cover" alt="<?= htmlspecialchars($fullName) ?>">
            <span class="text-gray-900 font-medium flex-1 truncate"><?= htmlspecialchars($fullName) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </aside>

    <!-- Chat window -->
    <main class="flex-1 flex flex-col bg-white">
      <!-- Header du contact sélectionné -->
      <div id="chatHeader" class="flex items-center space-x-3 px-6 py-3 border-b border-gray-300">
        <span class="text-gray-500">Sélectionnez un contact pour commencer la discussion</span>
      </div>

      <!-- Messages -->
      <section id="messages" class="flex-1 overflow-y-auto p-6 space-y-4"></section>

      <!-- Formulaire d'envoi -->
      <form id="messageForm" class="flex items-center border-t border-gray-300 bg-white p-3">
        <textarea id="messageInput" rows="1" placeholder="Écrire un message..." class="flex-grow resize-none border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400" required></textarea>
        <button type="submit" class="ml-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg px-4 py-2">Envoyer</button>
      </form>
    </main>
  </div>
</div>

<script>
let selectedContact = null;
const contacts = document.querySelectorAll('#contactsList li');
const messagesContainer = document.getElementById('messages');
const messageForm = document.getElementById('messageForm');
const messageInput = document.getElementById('messageInput');
const chatHeader = document.getElementById('chatHeader');

// Cliquer sur un contact pour sélectionner
contacts.forEach(li => {
  li.addEventListener('click', () => {
    contacts.forEach(c=>c.classList.remove('bg-indigo-50'));
    li.classList.add('bg-indigo-50');
    selectedContact = {
      id: li.dataset.id,
      type: li.dataset.type,
      name: li.dataset.name,
      avatar: li.dataset.avatar
    };
    
    // Afficher le nom + avatar en haut du chat
    chatHeader.innerHTML = `
      <img src="${selectedContact.avatar}" class="w-10 h-10 rounded-full object-cover">
      <span class="font-semibold text-gray-700 text-lg">${selectedContact.name}</span>
    `;

    loadMessages();
  });
});

// Charger les messages
function loadMessages(){
  if(!selectedContact) return;
  fetch(`../traitement/agent/get_messages.php?contact_type=${selectedContact.type}&contact_id=${selectedContact.id}`)
    .then(r=>r.json())
    .then(data=>{
      messagesContainer.innerHTML = '';
      data.forEach(msg=>{
        const div = document.createElement('div');
        div.className = msg.sender_type === '<?= $me_type ?>' ? 'flex justify-end' : 'flex justify-start';

        const bubble = document.createElement('div');
        bubble.className = msg.sender_type === '<?= $me_type ?>'
          ? 'bg-indigo-600 text-white rounded-tl-xl rounded-r-xl rounded-bl-xl p-3 max-w-[68%]'
          : 'bg-gray-200 text-gray-900 rounded-tr-xl rounded-l-xl rounded-br-xl p-3 max-w-[68%]';
        bubble.textContent = msg.content;

        const meta = document.createElement('div');
        meta.className = 'text-xs text-gray-400 mt-1';
        meta.textContent = new Date(msg.created_at).toLocaleString();

        div.appendChild(bubble);
        div.appendChild(meta);
        messagesContainer.appendChild(div);
      });

      messagesContainer.scrollTo({top: messagesContainer.scrollHeight, behavior:'smooth'});
    });
}

// Envoyer message
messageForm.addEventListener('submit', e=>{
  e.preventDefault();
  if(!selectedContact) return alert('Sélectionnez un contact');
  const content = messageInput.value.trim();
  if(!content) return;

  const params = new URLSearchParams();
  params.append('receiver_type', selectedContact.type);
  params.append('receiver_id', selectedContact.id);
  params.append('content', content);

  fetch('../traitement/agent/send_message.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: params.toString()
  }).then(r=>r.json()).then(res=>{
    if(res.success){
      messageInput.value='';
      loadMessages();
    }
  });
});

// Rafraîchissement automatique toutes les 3 sec
setInterval(loadMessages, 3000);

// Auto-grow textarea
messageInput.addEventListener('input', ()=>{
  messageInput.style.height = 'auto';
  messageInput.style.height = messageInput.scrollHeight+'px';
});
</script>
</body>
</html>
