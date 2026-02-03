<?php
// Charger les tâches depuis le fichier JSON
$jsonFile = "Traitements/taches.json";
$taches = [];

if (file_exists($jsonFile)) {
    $data = file_get_contents($jsonFile);
    $decoded = json_decode($data, true);
    if (is_array($decoded)) {
        $taches = $decoded;
    }
}

// Fonction pour choisir couleur/icône selon statut
function statutStyle($statut) {
    switch ($statut) {
        case "à faire":
            return ["color" => "red", "icon" => "📝"];
        case "en cours":
            return ["color" => "orange", "icon" => "⏳"];
        case "terminée":
            return ["color" => "green", "icon" => "✅"];
        default:
            return ["color" => "black", "icon" => "❔"];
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
?>

<!-- ==== FORMULAIRE DE RECHERCHE / FILTRE ==== -->
<form method="GET" class="mb-4">
    <input type="text" name="keyword" placeholder="Rechercher..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
    
    <select name="statut">
        <option value="">-- Statut --</option>
        <option value="à faire" <?= ($_GET['statut'] ?? '') == 'à faire' ? 'selected' : '' ?>>À faire</option>
        <option value="en cours" <?= ($_GET['statut'] ?? '') == 'en cours' ? 'selected' : '' ?>>En cours</option>
        <option value="terminée" <?= ($_GET['statut'] ?? '') == 'terminée' ? 'selected' : '' ?>>Terminée</option>
    </select>
    
    <select name="priorite">
        <option value="">-- Priorité --</option>
        <option value="basse" <?= ($_GET['priorite'] ?? '') == 'basse' ? 'selected' : '' ?>>Basse</option>
        <option value="moyenne" <?= ($_GET['priorite'] ?? '') == 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
        <option value="haute" <?= ($_GET['priorite'] ?? '') == 'haute' ? 'selected' : '' ?>>Haute</option>
    </select>
    
    <button type="submit">Filtrer</button>
</form>

<h2 class="mb-3">Liste des tâches</h2>

<div class="row">
    <?php foreach ($tachesFiltrees as $tache): 
        $style = statutStyle($tache["statut"] ?? '');
    ?>
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title">
                        <?= $style["icon"] ?> <?= htmlspecialchars($tache["titre"] ?? '') ?>
                    </h5>
                    <p class="card-text"><?= htmlspecialchars($tache["description"] ?? '') ?></p>
                    
                    <p><strong>Priorité :</strong> <?= ucfirst($tache["priorite"] ?? "Non définie") ?></p>
                    
                    <p style="color:<?= $style["color"] ?>">
                        <strong>Statut :</strong> <?= $tache["statut"] ?? "Inconnu" ?>
                    </p>
                    
                    <p><strong>Date limite :</strong> <?= $tache["date_echeance"] ?? "Non définie" ?></p>

                    <!-- Badge retard -->
                    <?php if (!empty($tache['date_echeance']) 
                        && strtotime($tache['date_echeance']) < time() 
                        && ($tache['statut'] ?? '') !== 'terminée'): ?>
                        <span class="badge bg-danger">⚠️ En retard</span>
                    <?php endif; ?>

                    <hr>
                    <a href="index.php?modifier=<?= $tache['id'] ?? '' ?>" class="btn btn-sm btn-primary">
                        Modifier
                    </a>
                    <a href="actions.php?supprimer=<?= $tache['id'] ?? '' ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Supprimer cette tâche ?');">
                        Supprimer
                    </a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
