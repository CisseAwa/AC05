<?php
// ================= MODIFICATION =================

if (isset($_POST['action']) && $_POST['action'] === 'modifier') {

    //Récupération des données via extract(plus simple et rapide)
    extract($_POST);
    // on prepare la requête
    $req = "UPDATE tache SET titre=?, description=?, date_limite=?, priorite=?, statut=?,responsable=? WHERE id=?";
    $stmt = $pdo->prepare($req);
    //on vérifie si les champs de modification ne sont pas vides
    if(empty($titre) || empty($description) || empty($date_limite) || empty($priorite))
    {
        header("Location: ../index.php?page=indexTache&error=1");
        exit();
    }
    // on vérifie si la date limite n'est pas inférieure à la date d'aujourd'hui
    if($date_limite < date ('Y-m-d'))
    {
        header("Location: ../index.php?page=indexTache&error=2");
        exit();
    }
    //Execution de la requête  
    $stmt->execute([$titre, $description, $date_limite, $priorite,$statut,$responsable,   $id]);
    header("Location: ../index.php?page=indexTache");
    exit();
    
}

// ================= SUPPRESSION =================

if (isset($_GET['supprimer'])) {

    $id = $_GET['supprimer'];

    $taches = array_filter($taches, function($t) use ($id) {
        return $t['id'] != $id;
    });

    saveTaches($taches);

    header("Location: ../indexTache.php");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tasks = json_decode(file_get_contents("tasks.json"), true);

    $newTask = [
        "id" => count($tasks) + 1,
        "titre" => $_POST["titre"],
        "description" => $_POST["description"],
        "priorite" => $_POST["priorite"],
        "statut" => "à faire",
        "date_creation" => date("Y-m-d H:i"),,
        "date_limite" => $_POST["date_limite"],
        "responsable" => $_POST["responsable"]
    ];

    
    $tasks[] = $newTask;
    file_put_contents("tasks.json", json_encode($tasks, JSON_PRETTY_PRINT));
    header("Location: index.php");
}
?>

<form method="POST">
  <input type="text" name="titre" placeholder="Titre" required>
  <textarea name="description" placeholder="Description"></textarea>
  <select name="priorite">
    <option value="basse">Basse</option>
    <option value="moyenne">Moyenne</option>
    <option value="haute">Haute</option>
  </select>
  <input type="date" name="date_limite" required>
  <input type="text" name="responsable" placeholder="Responsable">
  <button type="submit">Ajouter</button>
</form>
