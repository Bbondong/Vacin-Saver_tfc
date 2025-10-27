<?php
session_start();
require_once '../traitement/Auth/config.php';
// Vérifier que l'admin est connecté
if (!isset($_SESSION['admin'])) {
    header('Location: ../index.php');
    exit();
}

$admin = $_SESSION['admin'];
$current_date = date('Y-m-d');

// Récupération de la dernière id
$rqt = $bd->prepare('SELECT id_Annee_vacinnation
                     FROM annee_vacinnation
                     ORDER BY id_Annee_vacinnation DESC
                     LIMIT 1');
$rqt->execute();
$lastId = $rqt->fetchColumn(); // ✅ retourne directement l'ID

// Utilisation de l'ID pour récupérer les communes
$requette = $bd->prepare('SELECT Commune_affectation 
                          FROM admin 
                          WHERE id_Annee_vacinnation = :id_Annee_vacinnation');
$requette->bindParam(':id_Annee_vacinnation', $lastId, PDO::PARAM_INT);
$requette->execute();

// Si tu veux toutes les communes
$communes = $requette->fetchAll(PDO::FETCH_COLUMN);

foreach ($communes as $commune) {

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Administrateur</title>
    <?php include '../notif/notification.php'; ?>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary: #4361ee;
        --primary-light: #4895ef;
        --secondary: #3f37c9;
        --danger: #f72585;
        --success: #4cc9f0;
        --dark: #212529;
        --light: #f8f9fa;
        --gray: #6c757d;
        --border-radius: 12px;
        --box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
        padding: 2rem;
        color: var(--dark);
    }

    .admin-dashboard {
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
        position: relative;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 2rem;
        background: var(--primary);
        color: white;
    }

    .admin-info {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .admin-info span {
        font-size: 0.9rem;
        opacity: 0.9;
    }

    .logout-btn {
        background: var(--danger);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
    }

    .logout-btn:hover {
        background: #d1146b;
        transform: translateY(-2px);
    }

    .dashboard-content {
        padding: 2rem;
    }

    .section-title {
        margin-bottom: 1.5rem;
        color: var(--secondary);
        position: relative;
        padding-bottom: 0.5rem;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: var(--primary-light);
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }

    .action-btn {
        background: var(--primary);
        color: white;
        border: none;
        padding: 0.75rem 1.25rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .action-btn:hover {
        background: var(--secondary);
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }

    .action-btn i {
        font-size: 1rem;
    }

    .form-section {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        padding: 1.5rem;
        margin-top: 1.5rem;
        display: none;
        animation: fadeIn 0.3s ease;
    }

    .form-section.active {
        display: block;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }

    .input-group {
        position: relative;
    }

    .input-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--dark);
    }

    .input-group input,
    .input-group select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-family: 'Poppins', sans-serif;
        transition: var(--transition);
        background: var(--light);
    }

    .input-group input:focus,
    .input-group select:focus {
        outline: none;
        border-color: var(--primary-light);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
    }

    .input-group input[readonly] {
        background: #e9ecef;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        margin-top: 1.5rem;
    }

    .submit-btn {
        background: var(--success);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
    }

    .submit-btn:hover {
        background: #3ab8db;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .dashboard-content {
            padding: 1.5rem;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
    </style>
</head>

<body>
    <div class="admin-dashboard">
        <div class="admin-header">
            <div class="admin-info">
                <h2>Tableau de Bord Administrateur</h2>
                <span>Connecté en tant que: <?= htmlspecialchars($admin['Nom_Admin'], ENT_QUOTES, 'UTF-8'); ?></span>
                <span>Date: <?= $current_date; ?></span>
            </div>
            <form action="../traitement/deconnexion.php" method="POST">
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </button>
            </form>
        </div>

        <div class="dashboard-content">
            <h3 class="section-title">Actions Administratives</h3>
            <?php include '../src/notification.php'; ?>
            <div class="action-buttons">
                <button id="createVaccinationYearBtn" class="action-btn">
                    <i class="fas fa-calendar-plus"></i> Année de Vaccination
                </button>
                <button id="createSupervisorBtn" class="action-btn">
                    <i class="fas fa-user-tie"></i> Superviseur
                </button>
                <button id="createDepartmentBtn" class="action-btn">
                    <i class="fas fa-building"></i> Département
                </button>
            </div>

            <!-- Formulaire Année de Vaccination -->
            <div id="vaccinationYearForm" class="form-section">
                <h3 class="section-title">Nouvelle Année de Vaccination</h3>
                <form action="../traitement/Admin/process_vaccination.php" method="POST">
                    <div class="form-grid">
                        <div class="input-group">
                            <label for="Annee">Année</label>
                            <input type="text" id="Annee" name="Annee" required>
                        </div>
                        <div class="input-group">
                            <label for="Periode">Période</label>
                            <input type="text" id="Periode" name="Periode" required>
                        </div>
                        <div class="input-group">
                            <label for="Debut_vacination">Date de Début</label>
                            <input type="date" id="Debut_vacination" name="Debut_vacination" required>
                        </div>
                        <div class="input-group">
                            <label for="Fin_vacination">Date de Fin</label>
                            <input type="date" id="Fin_vacination" name="Fin_vacination" required>
                        </div>
                        <div class="input-group">
                            <label for="Matricul_admin">Matricule Admin</label>
                            <input type="text" id="Matricul_admin" name="Matricul_admin"
                                value="<?= htmlspecialchars($admin['Matricul_admin'], ENT_QUOTES, 'UTF-8'); ?>"
                                readonly>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>

            <!-- Formulaire Superviseur -->
            <div id="supervisorForm" class="form-section">
                <h3 class="section-title">Nouveau Superviseur</h3>
                <form action="../traitement/Admin/process_supervisor.php" method="POST">
                    <div class="form-grid">
                        <div class="input-group">
                            <label for="Email">Email</label>
                            <input type="email" id="Email" name="Email" required>
                        </div>
                        <div class="input-group">
                            <label for="Nom_Admin">Nom</label>
                            <input type="text" id="Nom_Admin" name="Nom_Admin" required>
                        </div>
                        <div class="input-group">
                            <label for="Post_nom_admin">Post-nom</label>
                            <input type="text" id="Post_nom_admin" name="Post_nom_admin" required>
                        </div>
                        <div class="input-group">
                            <label for="Prenom_admin">Prénom</label>
                            <input type="text" id="Prenom_admin" name="Prenom_admin" required>
                        </div>
                        <div class="input-group">
                            <label for="Quartier_affectation">Quartier d'Affectation</label>
                            <input type="text" id="Commune_affectation" name="Commune_affectation" required>
                        </div>
                        <div class="input-group">
                            <label for="Grade_Fonction_admin">Grade/Fonction</label>
                            <input type="text" id="Grade_Fonction_admin" name="Grade_Fonction_admin" required>
                        </div>
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>

            <!-- Formulaire Département -->
            <div id="departmentForm" class="form-section">
                <h3 class="section-title">Nouveau Département</h3>
                <form action="../traitement/Admin/process_department.php" method="POST">
                    <div class="form-grid">
                        <div class="input-group">
                            <label for="Nom_departement">Nom du Département</label>
                            <select id="Nom_departement" name="Nom_departement" required>
                                <option value="" disabled selected>-- Sélectionnez un département --</option>
                                <option value="Vaccination">Vaccination</option>
                                <option value="Sensibilisation">Sensibilisation</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="Role">Rôle</label>
                            <input type="text" id="Role" name="Role" required>
                        </div>
                        <div class="input-group">
                            <label for="Quartier_affectation">Quartier d'Affectation</label>
                            <select id="Quartier_affectation" name="Quartier_affectation" required>
                                <?php
        if (!empty($communes)) {
            // Pré-remplir avec le premier quartier et bloquer la sélection
            foreach ($communes as $index => $commune) {
                $selected = ($index === 0) ? 'selected' : '';
                echo '<option value="' . htmlspecialchars($commune, ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>' 
                     . htmlspecialchars($commune, ENT_QUOTES, 'UTF-8') . '</option>';
            }
        } else {
            echo '<option value="" disabled>Aucun quartier disponible</option>';
        }
        ?>
                            </select>
                        </div>

                    </div>
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const actionButtons = [{
                id: 'createVaccinationYearBtn',
                form: 'vaccinationYearForm'
            },
            {
                id: 'createSupervisorBtn',
                form: 'supervisorForm'
            },
            {
                id: 'createDepartmentBtn',
                form: 'departmentForm'
            }
        ];

        actionButtons.forEach(button => {
            const btn = document.getElementById(button.id);
            const form = document.getElementById(button.form);
            const otherForms = actionButtons.filter(b => b.id !== button.id).map(b => document
                .getElementById(b.form));

            btn.addEventListener('click', function() {
                otherForms.forEach(f => f.classList.remove('active'));
                form.classList.toggle('active');
                if (!form.classList.contains('active')) {
                    form.classList.add('active');
                }
            });
        });

        const forms = document.querySelectorAll('.form-section');
        forms.forEach(form => {
            form.addEventListener('animationend', function() {
                this.style.animation = '';
            });
        });
    });
    </script>
</body>

</html>