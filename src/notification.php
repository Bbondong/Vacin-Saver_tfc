<?php
$message = "";
$type = "";

// Vérification de l'URL
if (isset($_GET['error'])) {
    $message = htmlspecialchars($_GET['error']);
    $type = "error";
} elseif (isset($_GET['success'])) {
    $message = htmlspecialchars($_GET['success']);
    $type = "success";
}
?>

<?php if (!empty($message)): ?>
<style>
    .alert-inline {
        display: inline-flex; /* Pour ne prendre que la taille du contenu */
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 6px;
        font-family: Arial, sans-serif;
        font-size: 15px;
        color: white;
        animation: fadeIn 0.4s ease, fadeOut 0.4s ease 4.6s forwards;
        margin: 8px 0;
    }

    .alert-inline.error {
        background-color: #ff4d4d;
        border: 1px solid #cc0000;
    }

    .alert-inline.success {
        background-color: #4CAF50;
        border: 1px solid #2e7d32;
    }

    .alert-inline .icon {
        font-weight: bold;
        font-size: 18px;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-3px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeOut {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-3px); }
    }
</style>

<div class="alert-inline <?= $type ?>">
    <span class="icon"><?= $type === "error" ? "⚠️" : "✅" ?></span>
    <span class="message"><?= $message ?></span>
</div>

<script>
    // Supprime le message après 5 secondes du DOM
    setTimeout(function(){
        let alertBox = document.querySelector('.alert-inline');
        if (alertBox) {
            alertBox.remove();
        }
    }, 5000);
</script>
<?php endif; ?>
