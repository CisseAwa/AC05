<?php
// Charger les tâches depuis le fichier JSON
$jsonFile = "Traitements/taches.json"; $taches = []; 
// Charger le fichier JSON si disponible 
 if (file_exists($jsonFile)) { 
    $data = file_get_contents($jsonFile); 
    $decoded = json_decode($data, true); 
    // Vérifier que le décodage est correct 
if (is_array($decoded)) {
     $taches = $decoded; 
     } ;
     };

// Calcul des statistiques
$total = count($taches);
$terminees = 0;
$retard = 0;

foreach ($taches as $tache) {
    if ($tache['statut'] === "terminée") {
        $terminees++;
    }

    if (!empty($tache['date_echeance']) 
        && strtotime($tache['date_echeance']) < time() 
        && $tache['statut'] !== 'terminée') {
        $retard++;
    }
}

$pourcentage = $total > 0 ? round(($terminees / $total) * 100, 2) : 0;


// Pourcentage de tâches terminées
$pourcentage = $total > 0 ? round(($terminees / $total) * 100, 2) : 0;
?>

<h1 class="text-center mb-4">Tableau de bord</h1>

<div class="row text-center">
    <div class="col-md-3">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title">Total des tâches</h5>
                <p class="display-6"><?= $total ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title">Tâches terminées</h5>
                <p class="display-6 text-success"><?= $terminees ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title">% terminées</h5>
                <p class="display-6"><?= $pourcentage ?>%</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title">Tâches en retard</h5>
                <p class="display-6 text-danger"><?= $retard ?></p>
            </div>
        </div>
    </div>
</div>
