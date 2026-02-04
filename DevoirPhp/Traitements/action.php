<?php

$jsonFile = __DIR__ . "/taches.json"; // chemin absolu plus sûr

// Si le fichier n'existe pas, on le crée vide
if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, "[]");
}
if (file_exists($jsonFile)) {
    $data = file_get_contents($jsonFile);
    $decoded = json_decode($data, true);
    if (is_array($decoded)) {
        $taches = $decoded;
    }
}

// Appliquer recherche et filtres
$keyword = $_GET['keyword'] ?? '';
$filtreStatut = $_GET['statut'] ?? '';
$filtrePriorite = $_GET['priorite'] ?? '';

$tachesFiltrees = array_filter($taches, function($tache) use ($keyword, $filtreStatut, $filtrePriorite) {
    $ok = true;

    // Recherche par mot-clé (titre ou description)
    if ($keyword) {
        $ok = stripos($tache['titre'] ?? '', $keyword) !== false 
           || stripos($tache['description'] ?? '', $keyword) !== false;
    }

    // Filtre par statut
    if ($ok && $filtreStatut) {
        $ok = ($tache['statut'] ?? '') === $filtreStatut;
    }

    // Filtre par priorité
    if ($ok && $filtrePriorite) {
        $ok = ($tache['priorite'] ?? '') === $filtrePriorite;
    }

    return $ok;
});
$taches = json_decode(file_get_contents($jsonFile), true);

// Si json_decode échoue, on force un tableau vide
if (!is_array($taches)) {
    $taches = [];
}

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($action === "changerStatut" && $id) {
    foreach ($taches as &$tache) {
        if ($tache['id'] == $id) {
            if ($tache['statut'] == "à faire") {
                $tache['statut'] = "en cours";
            } elseif ($tache['statut'] == "en cours") {
                $tache['statut'] = "terminée";
            }
            break;
        }
    }
    file_put_contents($jsonFile, json_encode($taches, JSON_PRETTY_PRINT));
}

header("Location: ../indexTache.php");
exit;

$jsonFile = "Traitements/taches.json";
$taches = json_decode(file_get_contents($jsonFile), true);

// Générer un nouvel ID (par ex. max+1)
$newId = count($taches) ? max(array_column($taches, 'id')) + 1 : 1;

$nouvelleTache = [
    "id" => $newId,
    "titre" => $_POST['titre'],
    "description" => $_POST['description'],
    "priorite" => $_POST['priorite'],
    "statut" => "à faire", // statut initial
    "date_creation" => date("Y-m-d"),
    "date_echeance" => $_POST['date_echeance'],
    "responsable" => $_POST['responsable'] ?? "Non assigné"
];

$taches[] = $nouvelleTache;

file_put_contents($jsonFile, json_encode($taches, JSON_PRETTY_PRINT));

header("Location: ../indexTache.php");
exit;

$basePath = __DIR__;

$jsonFile = $basePath . "/taches.json";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_GET['id'];
    $taches = json_decode(file_get_contents('taches.json'), true);

    foreach ($taches as &$tache) {
        if ($tache['id'] == $id && $tache['statut'] != 'terminée') {
            $tache['titre'] = $_POST['titre'];
            $tache['description'] = $_POST['description'];
            $tache['priorite'] = $_POST['priorite'];
            $tache['date_limite'] = $_POST['date_limite'];
        }
    }
    file_put_contents('taches.json', json_encode($taches, JSON_PRETTY_PRINT));
    header('Location: indexTache.php');
}

/* Charger les tâches */
function loadTaches() {
    global $jsonFile;

    if (!file_exists($jsonFile)) {
        file_put_contents($jsonFile, "[]");
    }

    return json_decode(file_get_contents($jsonFile), true);
}

/* Sauvegarder */
function saveTaches($taches) {
    global $jsonFile;

    file_put_contents(
        $jsonFile,
        json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

/* Nettoyage basique */
function clean($data) {
    return htmlspecialchars(trim($data));
}

// ================= CHARGEMENT =================

$taches = loadTaches();


// ================= AJOUT =================

if (isset($_POST['action']) && $_POST['action'] == "ajouter") {

    $newTache = [
        "id" => time(),
        "titre" => clean($_POST['titre']),
        "description" => clean($_POST['description']),
        "priorite" => clean($_POST['priorite']),
        "statut" => "à faire",
        "date_creation" => date("Y-m-d"),
        "date_echeance" => $_POST['date_echeance']
    ];

    $taches[] = $newTache;

    saveTaches($taches);

    header("Location: ../indexTache.php");
    exit;
}



// ================= SUPPRESSION =================

if (isset($_GET['supprimer'])) {

    $id = $_GET['supprimer'];
    $req = "Delete from taches Where id=?";
    $traitement = $pdo->query($req);
    $taches = array_filter($taches, function($t) use ($id) {
        return $t['id'] != $id;
    });

    saveTaches($taches);

    header("Location: ../indexTache.php");
    exit;
}


// ================= CHANGER STATUT =================

if (isset($_GET['action']) && $_GET['action'] == "changerStatut") {

    $id = $_GET['id'];

    foreach ($taches as &$t) {

        if ($t['id'] == $id) {

            if ($t['statut'] == "à faire") {
                $t['statut'] = "en cours";
            }
            elseif ($t['statut'] == "en cours") {
                $t['statut'] = "terminée";
            }

            break;
        }
    }

    saveTaches($taches);

    header("Location: ../indexTache.php");
    exit;
}

header("Location: ../indexTache.php");
exit;
$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? '';

if ($action === "changerStatut" && $id) {
    foreach ($taches as &$tache) {
        if ($tache['id'] == $id) {
            // Seulement si statut est "à faire" ou "en cours"
            if ($tache['statut'] == "à faire") {
                $tache['statut'] = "en cours";
            } elseif ($tache['statut'] == "en cours") {
                $tache['statut'] = "terminée";
            }
            break;
        }
    }
    file_put_contents($jsonFile, json_encode($taches, JSON_PRETTY_PRINT));
}

// Retour à la liste
header("Location: ../indexTache.php");
exit;



