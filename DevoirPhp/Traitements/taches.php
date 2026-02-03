<?php
// Fichier JSON où sont stockées les tâches
$jsonFile = __DIR__ . "/taches.json";


 ///Charger toutes les tâches
 
function getAllTaches() {
    global $jsonFile;
    if (!file_exists($jsonFile)) {
        return [];
    }
    $data = file_get_contents($jsonFile);
    $decoded = json_decode($data, true);
    return is_array($decoded) ? $decoded : [];
}


 ///Récupérer une tâche par son ID
 
function getTacheById($id) {
    $taches = getAllTaches();
    foreach ($taches as $tache) {
        if ($tache['id'] == $id) {
            return $tache;
        }
    }
    return null;
}


  ///Sauvegarder toutes les tâches
 
function saveTaches($taches) {
    global $jsonFile;
    file_put_contents($jsonFile, json_encode($taches, JSON_PRETTY_PRINT));
}


  ///Ajouter une nouvelle tâche
 
function addTache($titre, $description, $priorite, $date_limite, $responsable = "Anonyme") {
    $taches = getAllTaches();
    $nouvelleTache = [
        "id" => count($taches) + 1,
        "titre" => $titre,
        "description" => $description,
        "priorité" => $priorite,
        "statut" => "à faire",
        "date_creation" => date("Y-m-d"),
        "date_limite" => $date_limite,
        "responsable" => $responsable
    ];
    $taches[] = $nouvelleTache;
    saveTaches($taches);
}


 /// Modifier une tâche existante
 
function updateTache($id, $titre, $description, $priorite, $statut, $date_limite) {
    $taches = getAllTaches();
    foreach ($taches as &$tache) {
        if ($tache['id'] == $id) {
            $tache['titre'] = $titre;
            $tache['description'] = $description;
            $tache['priorité'] = $priorite;
            $tache['statut'] = $statut;
            $tache['date_limite'] = $date_limite;
            break;
        }
    }
    saveTaches($taches);
}

  ///Supprimer une tâche
 
function deleteTache($id) {
    $taches = getAllTaches();
    $taches = array_filter($taches, fn($tache) => $tache['id'] != $id);
    saveTaches(array_values($taches));
}
?>
