<?php
// Charger les tâches existantes
$taches = [];
if (file_exists("../Traitements/taches.json")) {
    $taches = json_decode(file_get_contents("../Traitements/taches.json"), true);
}
$taches = json_decode(file_get_contents("tasks.json"), true);
$id = $_GET["id"];

foreach ($taches as &$taches) {
    if ($taches["id"] == $id) {
        if ($taches["statut"] == "à faire") $taches["statut"] = "en cours";
        elseif ($taches["statut"] == "en cours") $taches["statut"] = "terminée";
    }
}
file_put_contents("tasks.json", json_encode($taches, JSON_PRETTY_PRINT));
header("Location: index.php");


$jsonFile = "Traitements/taches.json";
$taches = [];

if (file_exists($jsonFile)) {
    $taches = json_decode(file_get_contents($jsonFile), true);
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && $_POST["action"] === "modifier") {
    $id = $_POST["id"];

    foreach ($taches as &$tache) {
        if ($tache["id"] == $id) {
            // Vérifier le statut
            if ($tache["statut"] === "à faire" || $tache["statut"] === "en cours") {
                $tache["titre"] = $_POST["titre"];
                $tache["description"] = $_POST["description"];
                $tache["priorite"] = $_POST["priorite"];
                $tache["date_echeance"] = $_POST["date_echeance"];
                // Le statut peut aussi être modifié si besoin
                $tache["statut"] = $_POST["statut"];
            }
        }
    }

    file_put_contents($jsonFile, json_encode($taches, JSON_PRETTY_PRINT));
    header("Location: indexTache.php");
    exit;
}


// Vérifier l'action
$action = $_POST['action'] ?? ($_GET['action'] ?? null);

if ($action === "ajouter") {
    // Créer une nouvelle tâche
    $newTache = [
        "id" => uniqid(), // identifiant unique
        "titre" => $_POST['titre'],
        "description" => $_POST['description'],
        "priorite" => $_POST['priorite'],
        "statut" => $_POST['statut'],
        "date_creation" => date("Y-m-d"),
        "date_echeance" => $_POST['date_echeance'] // récupérée du formulaire
    ];

    // Ajouter la tâche au tableau
    $taches[] = $newTache;

} elseif ($action === "modifier") {
    // Modifier une tâche existante
    foreach ($taches as &$tache) {
        if ($tache['id'] === $_POST['id']) {
            $tache['titre'] = $_POST['titre'];
            $tache['description'] = $_POST['description'];
            $tache['priorite'] = $_POST['priorite'];
            $tache['statut'] = $_POST['statut'];
            $tache['date_echeance'] = $_POST['date_echeance'];
            break;
        }
    }

} elseif (isset($_GET['supprimer'])) {
    // Supprimer une tâche
    $id = $_GET['supprimer'];
    $taches = array_filter($taches, fn($t) => $t['id'] !== $id);
}

file_put_contents("../Traitements/taches.json", json_encode($taches, JSON_PRETTY_PRINT));
header("Location: ../index.php");
exit;
?>
<?php
$jsonFile = "taches.json";
if (isset($_GET['action']) && $_GET['action'] === "changerStatut" && isset($_GET['id'])) {
    $id = $_GET['id'];

    $data = file_get_contents($jsonFile);
    $taches = json_decode($data, true);

    foreach ($taches as &$tache) {
        if ($tache['id'] == $id) {
            // Cycle des statuts
            if ($tache['statut'] === "à faire") {
                $tache['statut'] = "en cours";
            } elseif ($tache['statut'] === "en cours") {
                $tache['statut'] = "terminée";
            }
            break;
        }
    }

    file_put_contents($jsonFile, json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: ../index.php"); // retour à la liste
    exit;
}
if (isset($_GET['action']) && $_GET['action'] === "supprimer" && isset($_GET['id'])) {
    $id = $_GET['id'];

    $data = file_get_contents("taches.json");
    $taches = json_decode($data, true);

    // Supprimer la tâche avec l'id donné
    $taches = array_filter($taches, function($tache) use ($id) {
        return $tache['id'] != $id;
    });

    file_put_contents("taches.json", json_encode(array_values($taches), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: ../index.php");
    exit;
}
if (isset($_POST['action']) && $_POST['action'] === "modifier") {
    $id = $_POST['id'];
    $data = file_get_contents("taches.json");
    $taches = json_decode($data, true);

    foreach ($taches as &$tache) {
        if ($tache['id'] == $id) {
            // Autoriser modification seulement si statut != terminée
            if ($tache['statut'] !== "terminée") {
                $tache['titre'] = $_POST['titre'];
                $tache['description'] = $_POST['description'];
                $tache['priorite'] = $_POST['priorite'];
                $tache['date_echeance'] = $_POST['date_echeance'];
            }
            break;
        }
    }

    file_put_contents("taches.json", json_encode($taches, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: ../index.php");
    exit;
}


