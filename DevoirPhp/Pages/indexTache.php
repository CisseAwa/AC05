<form method="GET" class="mb-4">
    <input type="text" name="keyword" placeholder="Rechercher..." value="<?= $_GET['keyword'] ?? '' ?>">
    
    <select name="statut">
        <option value="">-- Statut --</option>
        <option value="à faire" <?= ($_GET['statut'] ?? '') == 'à faire' ? 'selected' : '' ?>>À faire</option>
        <option value="en cours" <?= ($_GET['statut'] ?? '') == 'en cours' ? 'selected' : '' ?>>En cours</option>
        <option value="terminée" <?= ($_GET['statut'] ?? '') == 'terminée' ? 'selected' : '' ?>>Terminée</option>
    </select>
    
    <select name="priorite">
        <option value="">-- Priorite --</option>
        <option value="basse" <?= ($_GET['priorite'] ?? '') == 'basse' ? 'selected' : '' ?>>Basse</option>
        <option value="moyenne" <?= ($_GET['priorite'] ?? '') == 'moyenne' ? 'selected' : '' ?>>Moyenne</option>
        <option value="haute" <?= ($_GET['priorite'] ?? '') == 'haute' ? 'selected' : '' ?>>Haute</option>
    </select>
    
    <button type="submit">Filtrer</button>
</form>

<h1 class="text-center mb-4">Gestion des Tâches</h1>

        <!-- ==== FORMULAIRE AJOUT / MODIFICATION ==== -->
        <div class="card mb-4 col-md-6 offset-3">
            <div class="card-header bg-primary text-white">
                <?=
                // Initialiser la variable de modification
                $taches_a_modifier = null;
                 $taches_a_modifier ? "Modifier une tâche" : "Ajouter une tâche" ?>
            </div>

            <div class="card-body">
                <form method="POST" action="http://localhost/DevoirPhp/Traitements/action.php">

                    <input type="hidden" name="action" value="<?= $taches_a_modifier ? "modifier" : "ajouter" ?>">

                    <?php if ($taches_a_modifier): ?>
                        <input type="hidden" name="id" value="<?= $taches_a_modifier['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input type="text" class="form-control" name="titre" required
                            value="<?= $taches_a_modifier['titre'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3"><?= $taches_a_modifier['description'] ?? '' ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Priorite</label>
                        <select class="form-select" name="priorite">
                            <option value="basse" <?= isset($taches_a_modifier) && $taches_a_modifier['priorite'] == "basse" ? "selected" : "" ?>>Basse</option>
                            <option value="moyenne" <?= isset($taches_a_modifier) && $taches_a_modifier['priorite'] == "moyenne" ? "selected" : "" ?>>Moyenne</option>
                            <option value="haute" <?= isset($taches_a_modifier) && $taches_a_modifier['priorite'] == "haute" ? "selected" : "" ?>>Haute</option>
                        </select>
                    </div>
                        <div class="mb-3">
                            <label class="form-label">Date d'échéance</label>
                                <input type="date" class="form-control" name="date_echeance"
                                    value="<?= $taches_a_modifier['date_echeance'] ?? '' ?>">
                        </div>

                    <div class="mb-3">
                        <label class="form-label">statut</label>
                        <select class="form-select" name="statut">
                            <option value="à faire" <?= isset($taches_a_modifier) && $taches_a_modifier['statut'] == "à faire" ? "selected" : "" ?>>A Faire</option>
                            <option value="en cours" <?= isset($taches_a_modifier) && $taches_a_modifier['statut'] == "en cours" ? "selected" : "" ?>>En Cours</option>
                            <option value="terminée" <?= isset($taches_a_modifier) && $taches_a_modifier['statut'] == "terminée" ? "selected" : "" ?>>Terminée</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <?= $taches_a_modifier ? "Enregistrer les modifications" : "Ajouter la tâche" ?>
                    </button>

                    <?php if ($taches_a_modifier): ?>
                        <a href="index.php" class="btn btn-secondary">Annuler</a>
                    <?php endif; ?>
                         
                </form>
            </div>
        </div>

        <!-- ==== LISTE DES TÂCHES ==== -->
            <?php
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
?>

<h1 class="text-center mb-4">Liste des tâches</h1>

<div class="row">
    <?php
// Appliquer recherche et filtres
$keyword = $_GET['keyword'] ?? '';
$filtreStatut = $_GET['statut'] ?? '';
$filtrePriorite = $_GET['priorite'] ?? '';

$tachesFiltrees = array_filter($taches, function($tache) use ($keyword, $filtreStatut, $filtrePriorite) {
    $ok = true;

    // Recherche par mot-clé (titre ou description)
    if ($keyword) {
        $ok = stripos($taches['titre'], $keyword) !== false || stripos($taches['description'], $keyword) !== false;
    }

    // Filtre par statut
    if ($ok && $filtreStatut) {
        $ok = $taches['statut'] === $filtreStatut;
    }

    // Filtre par priorité
    if ($ok && $filtrePriorite) {
        $ok = $taches['priorite'] === $filtrePriorite;
    }

    return $ok;
});
?>

<?php foreach ($taches as $tache): 
    $style = statutStyle($tache["statut"]);
?>
    <div class="col-md-4">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h5 class="card-title">
                    <?= $style["icon"] ?> <?= htmlspecialchars($tache["titre"]) ?>
                </h5>
                <p class="card-text"><?= htmlspecialchars($tache["description"]) ?></p>
                <p><strong>Priorite :</strong> <?= isset($tache["priorite"]) ? ucfirst($tache["priorite"]) : "Non définie" ?></p>
                <p style="color:<?= $style["color"] ?>">
                    <strong>Statut :</strong> <?= $tache["statut"] ?>
                </p>
                <p><strong>Date limite:</strong> <?= $tache["date_echeance"] ?></p>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
        <?php foreach ($tachesFiltrees as $tache): ?>
    <div class="col-md-4">
        <div class="card mb-3 shadow-sm">
            <div class="card-body">

                <h5 class="card-title">
                    <?= htmlspecialchars($tache['titre']) ?>
                </h5>

                <p class="card-text">
                    <?= htmlspecialchars($tache['description']) ?>
                </p>

                <span class="badge bg-<?= $tache['statut'] == "terminée" ? "success" : "warning" ?>">
                    <?= $tache['statut'] ?>
                </span>

                <hr>

                <a href="index.php?modifier=<?= $tache['id'] ?>" class="btn btn-sm btn-primary">
                    Modifier
                </a>

                <a href="actions.php?supprimer=<?= $tache['id'] ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Supprimer cette tâche ?');">
                   Supprimer
                </a>
                <p style="color:<?= $style["color"] ?>">
                    <strong>Statut :</strong> <?= $tache["statut"] ?>
                </p>

                <a href="Traitements/action.php?action=changerStatut&id=<?= $tache['id'] ?>" 
                    class="btn btn-sm btn-info">
                        Changer de statut
                </a>

            </div>
        </div>
    </div>
<?php endforeach; ?>


