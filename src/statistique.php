<?php
include '../traitement/Auth/config.php';

// === Totaux généraux ===
$stmt_total = $bd->query("SELECT COALESCE(SUM(nbGarcons + nbFilles),0) AS total_enfants FROM enfants");
$total_enfants = (int)$stmt_total->fetch(PDO::FETCH_ASSOC)['total_enfants'];

$stmt_vac = $bd->query("SELECT COALESCE(SUM(nbGarcons + nbFilles),0) AS total_vaccines FROM vaccination");
$total_vaccines = (int)$stmt_vac->fetch(PDO::FETCH_ASSOC)['total_vaccines'];

$total_non_vaccines = max(0, $total_enfants - $total_vaccines);
$taux_couverture = $total_enfants > 0 ? round(($total_vaccines / $total_enfants) * 100, 2) : 0;

// === Évolution mensuelle ===
$stmt_mois = $bd->query("
    SELECT MONTH(vaccination_date) AS mois,
           COALESCE(SUM(nbGarcons + nbFilles),0) AS enfants_vaccines
    FROM vaccination
    WHERE YEAR(vaccination_date) = YEAR(CURDATE())
    GROUP BY MONTH(vaccination_date)
    ORDER BY mois
");

$mois_fr = [1=>'Jan',2=>'Fév',3=>'Mar',4=>'Avr',5=>'Mai',6=>'Juin',7=>'Juil',8=>'Août',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Déc'];
$labels = []; $values = [];
while ($row = $stmt_mois->fetch(PDO::FETCH_ASSOC)){
    $labels[] = $mois_fr[$row['mois']];
    $values[] = (int)$row['enfants_vaccines'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>📊 Tableau de bord - Vaccination</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* --- Global --- */
body {font-family: 'Poppins', sans-serif; margin:0; padding:30px; background: linear-gradient(160deg,#f5f7fa,#e3f2fd);}
.container {max-width:1200px; margin:auto;}
.header {text-align:center; margin-bottom:40px;}
.header h1 {
    font-size:32px;
    background: linear-gradient(45deg,#27ae60,#2c3e50);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.header p {color:#7f8c8d; font-size:16px;}

/* --- Cartes statistiques --- */
.stats-grid {
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap:25px; margin-bottom:50px;
}
.card {
    background:white;
    border-radius:20px;
    padding:25px;
    text-align:center;
    box-shadow:0 8px 25px rgba(0,0,0,0.1);
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
    overflow: hidden;
}
.card::after {
    content:""; position:absolute; width:100%; height:100%; top:0; left:0;
    background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(0,0,0,0.05));
    opacity:0; transition:opacity 0.3s; border-radius:20px;
}
.card:hover {transform: translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.15);}
.card:hover::after {opacity:1;}
.card h3 {font-size:17px; color:#7f8c8d; margin-bottom:12px;}
.card .number {font-size:34px; font-weight:bold;}

/* Couleurs des cartes */
.card.blue {border-left:6px solid #3498db;}
.card.green {border-left:6px solid #27ae60;}
.card.red {border-left:6px solid #e74c3c;}
.card.orange {border-left:6px solid #f39c12;}

/* --- Graphiques --- */
.charts-container {display:flex; flex-wrap:wrap; gap:30px; justify-content:center;}
.chart-box {flex:1; min-width:420px; background:white; border-radius:20px; padding:25px; box-shadow:0 8px 25px rgba(0,0,0,0.1);}
.chart-box h3 {text-align:center; margin-bottom:20px; font-size:18px; color:#34495e; font-weight:bold;}
canvas {width:100% !important; height:360px !important;}

/* --- Responsive --- */
@media(max-width:768px){.charts-container{flex-direction:column; align-items:center;} .chart-box{width:95%;}}
</style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>📈 Tableau de bord - Vaccination</h1>
        <p>Mise à jour le <?php echo date('d/m/Y'); ?></p>
    </div>

    <!-- Cartes statistiques -->
    <div class="stats-grid">
        <div class="card blue">
            <h3>Total Enfants Enregistrés</h3>
            <div class="number"><?php echo $total_enfants; ?></div>
        </div>
        <div class="card green">
            <h3>Enfants Vaccinés</h3>
            <div class="number"><?php echo $total_vaccines; ?></div>
        </div>
        <div class="card red">
            <h3>Enfants Non Vaccinés</h3>
            <div class="number"><?php echo $total_non_vaccines; ?></div>
        </div>
        <div class="card orange">
            <h3>Taux de Couverture</h3>
            <div class="number"><?php echo $taux_couverture; ?>%</div>
        </div>
    </div>

    <!-- Graphiques -->
    <div class="charts-container">
        <div class="chart-box">
            <h3>📅 Évolution Mensuelle des Vaccinations (<?php echo date('Y'); ?>)</h3>
            <canvas id="chartVaccination"></canvas>
        </div>
        <div class="chart-box">
            <h3>🧒 Répartition Vaccinés / Non Vaccinés</h3>
            <canvas id="chartRepartition"></canvas>
        </div>
    </div>
</div>

<script>
// Graphique barres mensuelles
new Chart(document.getElementById('chartVaccination'), {
    type:'bar',
    data:{
        labels: <?php echo json_encode($labels); ?>,
        datasets:[{
            label:'Enfants vaccinés',
            data: <?php echo json_encode($values); ?>,
            backgroundColor:'rgba(46,204,113,0.8)',
            borderColor:'#27ae60',
            borderWidth:2,
            borderRadius:8,
            hoverBackgroundColor:'rgba(39,174,96,1)'
        }]
    },
    options:{
        scales:{y:{beginAtZero:true, ticks:{stepSize:10}, grid:{color:'#ecf0f1'}}, x:{grid:{display:false}}},
        plugins:{legend:{display:false}}
    }
});

// Graphique circulaire
new Chart(document.getElementById('chartRepartition'), {
    type:'doughnut',
    data:{
        labels:['Vaccinés','Non Vaccinés'],
        datasets:[{
            data:[<?php echo $total_vaccines; ?>, <?php echo $total_non_vaccines; ?>],
            backgroundColor:['#2ecc71','#e74c3c'],
            borderColor:'#fff',
            borderWidth:3
        }]
    },
    options:{
        cutout:'65%',
        plugins:{
            legend:{position:'bottom', labels:{color:'#2c3e50', font:{size:14}}}
        }
    }
});
</script>

</body>
</html>
