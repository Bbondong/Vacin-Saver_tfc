<?php
include '../traitement/Auth/config.php'; // connexion PDO

// --- Mois courant ---
$mois_num = date('n'); 
$annee = date('Y');
$mois_fr = [
    1=>'Janvier',2=>'Février',3=>'Mars',4=>'Avril',5=>'Mai',6=>'Juin',
    7=>'Juillet',8=>'Août',9=>'Septembre',10=>'Octobre',11=>'Novembre',12=>'Décembre'
];
$nom_mois = $mois_fr[$mois_num];

// --- Période ---
$firstDay = new DateTime("$annee-$mois_num-01");
$lastDay = new DateTime("$annee-$mois_num-" . $firstDay->format('t'));

// --- Création des semaines ---
$weeks = [];
$start = clone $firstDay;
while ($start <= $lastDay) {
    $end = clone $start;
    $end->modify('Sunday this week');
    if ($end > $lastDay) $end = clone $lastDay;
    $weeks[] = ['start'=>$start->format('Y-m-d'),'end'=>$end->format('Y-m-d')];
    $start->modify('+1 week Monday');
}

// --- Total enfants enregistrés ---
$stmt_total = $bd->query("SELECT COALESCE(SUM(nbGarcons + nbFilles), 0) AS total_enfants FROM enfants");
$total_enfants = (int)$stmt_total->fetch(PDO::FETCH_ASSOC)['total_enfants'];

// --- Enfants non vaccinés (pas présents dans table vaccination) ---
$stmt_non_vac = $bd->query("
    SELECT COALESCE(SUM(e.nbGarcons + e.nbFilles), 0) AS non_vaccines
    FROM enfants e
    LEFT JOIN vaccination v ON e.id_Information = v.id_Information
    WHERE v.id_Information IS NULL
");
$total_non_vaccines = (int)$stmt_non_vac->fetch(PDO::FETCH_ASSOC)['non_vaccines'];

// --- Préparation des données hebdomadaires ---
$jsWeeksData = [];

foreach ($weeks as $index => $week) {
    // Enfants vaccinés pendant cette semaine
    $stmt_vac = $bd->prepare("
        SELECT COALESCE(SUM(nbGarcons + nbFilles), 0) AS enfants_vaccines
        FROM vaccination 
        WHERE vaccination_date BETWEEN :start AND :end
    ");
    $stmt_vac->execute([':start'=>$week['start'], ':end'=>$week['end']]);
    $vaccines = (int)$stmt_vac->fetch(PDO::FETCH_ASSOC)['enfants_vaccines'];

    // Non vaccinés = tous les enfants dont id_Information n’existe pas dans vaccination
    $stmt_non = $bd->prepare("
        SELECT COALESCE(SUM(e.nbGarcons + e.nbFilles), 0) AS non_vaccines
        FROM enfants e
        LEFT JOIN vaccination v ON e.id_Information = v.id_Information
        WHERE v.id_Information IS NULL
          AND :start <= CURRENT_DATE() AND :end >= CURRENT_DATE()
    ");
    $stmt_non->execute([':start'=>$week['start'], ':end'=>$week['end']]);
    $non_vaccines = (int)$stmt_non->fetch(PDO::FETCH_ASSOC)['non_vaccines'];

    // Couverture vaccinale
    $taux = $total_enfants > 0 ? round(($vaccines / $total_enfants) * 100, 2) : 0;

    $jsWeeksData[] = [
        'name' => "Semaine " . ($index + 1),
        'start' => $week['start'],
        'end' => $week['end'],
        'enfantVaccine' => $vaccines,
        'communeNonEnregistre' => $non_vaccines,
        'total' => $total_enfants,
        'taux' => $taux
    ];
}

$jsData = json_encode($jsWeeksData);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Rapport Vaccination - <?php echo $nom_mois.' '.$annee; ?></title>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
.container{max-width:1200px;margin:0 auto;background:#fff;border-radius:15px;box-shadow:0 20px 40px rgba(0,0,0,0.1);padding:30px;}
.header{text-align:center;margin-bottom:30px;}
.title{font-size:24px;font-weight:bold;color:#2c3e50;margin-bottom:10px;}
.subtitle{font-size:18px;color:#7f8c8d;margin-bottom:20px;}
.chart-container{display:flex;gap:30px;align-items:flex-start;}
.chart-wrapper{flex:2;background:white;border-radius:10px;padding:20px;box-shadow:0 10px 25px rgba(0,0,0,0.1);}
.chart{position:relative;height:400px;border-left:3px solid #34495e;border-bottom:3px solid #34495e;padding:20px;background:#f9f9f9;}
.y-axis{position:absolute;left:-50px;top:0;height:100%;display:flex;flex-direction:column-reverse;justify-content:space-between;align-items:flex-end;padding:20px 0;}
.y-label{font-size:14px;font-weight:bold;color:#2c3e50;margin-right:10px;}
.bars-container{display:flex;justify-content:space-around;align-items:flex-end;height:100%;padding:20px 0;}
.week-group{display:flex;flex-direction:column;align-items:center;gap:5px;flex:1;}
.bars{display:flex;gap:3px;align-items:flex-end;height:300px;}
.bar{width:25px;border-radius:4px 4px 0 0;transition:all 0.6s;position:relative;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.2);}
.bar.enfant-vaccine{background:linear-gradient(to top,#27ae60,#2ecc71);}
.bar.non-vaccine{background:linear-gradient(to top,#c0392b,#e74c3c);}
.bar-value{position:absolute;top:-25px;left:50%;transform:translateX(-50%);font-size:12px;font-weight:bold;color:#2c3e50;background:white;padding:2px 6px;border-radius:4px;opacity:0;transition:opacity 0.3s;}
.bar:hover .bar-value{opacity:1;}
.week-label{margin-top:10px;font-size:14px;font-weight:bold;color:#2c3e50;text-align:center;}
.legend{flex:1;background:white;border-radius:10px;padding:20px;box-shadow:0 10px 25px rgba(0,0,0,0.1);}
.legend-item{display:flex;align-items:center;margin-bottom:15px;padding:10px;border-radius:8px;}
.legend-color{width:20px;height:20px;border-radius:4px;margin-right:10px;}
.legend-color.enfant-vaccine{background:linear-gradient(45deg,#27ae60,#2ecc71);}
.legend-color.non-vaccine{background:linear-gradient(45deg,#c0392b,#e74c3c);}
.legend-value{font-weight:bold;color:#333;}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1 class="title">Rapport Vaccination – <?php echo $nom_mois.' '.$annee; ?></h1>
        <p class="subtitle">Analyse des enfants vaccinés et non vaccinés</p>
    </div>

    <div class="chart-container">
        <div class="chart-wrapper">
            <div class="chart">
                <div class="y-axis">
                    <div class="y-label">0</div>
                    <div class="y-label">20</div>
                    <div class="y-label">40</div>
                    <div class="y-label">60</div>
                    <div class="y-label">80</div>
                    <div class="y-label">100</div>
                </div>
                <div class="bars-container" id="bars-container"></div>
            </div>
        </div>

        <div class="legend">
            <h3 class="legend-title">Légende</h3>
            <div class="legend-item">
                <div class="legend-color enfant-vaccine"></div>
                <span>Enfants vaccinés :</span>&nbsp;<span class="legend-value" id="legend-enfant-vaccine">0</span>
            </div>
            <div class="legend-item">
                <div class="legend-color non-vaccine"></div>
                <span>Enfants non vaccinés :</span>&nbsp;<span class="legend-value" id="legend-non-vaccine">0</span>
            </div>
        </div>
    </div>
</div>

<script>
const data = <?php echo $jsData; ?>;
const barsContainer = document.getElementById('bars-container');
const maxValue = Math.max(...data.map(w => Math.max(w.enfantVaccine, w.communeNonEnregistre)), 100);

let totalVaccines = 0;
let totalNonVaccines = 0;

data.forEach(week => {
    totalVaccines += week.enfantVaccine;
    totalNonVaccines += week.communeNonEnregistre;

    const group = document.createElement('div');
    group.classList.add('week-group');

    const bars = document.createElement('div');
    bars.classList.add('bars');

    const barV = document.createElement('div');
    barV.classList.add('bar', 'enfant-vaccine');
    barV.style.height = (week.enfantVaccine / maxValue) * 100 + '%';
    barV.innerHTML = `<div class="bar-value">${week.enfantVaccine}</div>`;
    bars.appendChild(barV);

    const barNV = document.createElement('div');
    barNV.classList.add('bar', 'non-vaccine');
    barNV.style.height = (week.communeNonEnregistre / maxValue) * 100 + '%';
    barNV.innerHTML = `<div class="bar-value">${week.communeNonEnregistre}</div>`;
    bars.appendChild(barNV);

    group.appendChild(bars);
    const label = document.createElement('div');
    label.classList.add('week-label');
    label.textContent = week.name;
    group.appendChild(label);

    barsContainer.appendChild(group);
});

document.getElementById('legend-enfant-vaccine').textContent = totalVaccines;
document.getElementById('legend-non-vaccine').textContent = totalNonVaccines;
</script>
</body>
</html>
