<?php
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
