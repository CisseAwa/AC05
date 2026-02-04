<?php

$jsonFile = "Traitements/taches.json";

if (!file_exists($jsonFile)) {
    file_put_contents($jsonFile, "[]");
}

$taches = json_decode(file_get_contents($jsonFile), true);


function estEnRetard($tache) {
    if ($tache['statut'] != "terminée" ) {
        return strtotime($tache['date_echeance']) < time();
    }
    return false;
}



// ================== FILTRES ==================

$keyword = $_GET['keyword'] ?? '';
$filtreStatut = $_GET['statut'] ?? '';
$filtrePriorite = $_GET['priorite'] ?? '';

$tachesFiltrees = array_filter($taches, function($t) use($keyword,$filtreStatut,$filtrePriorite){

    if ($keyword) {
        $txt = strtolower($t['titre'].' '.$t['description']);
        if (strpos($txt, strtolower($keyword)) === false)
            return false;
    }

    if ($filtreStatut && $t['statut'] !== $filtreStatut)
        return false;

    if ($filtrePriorite && $t['priorite'] !== $filtrePriorite)
        return false;

    return true;
});

// ================== MODIFICATION ==================

$tacheEdit = null;

if (isset($_GET['modifier'])) {

    foreach ($taches as $t) {

        if ($t['id'] == $_GET['modifier'] && $t['statut'] != "terminée") {
            $tacheEdit = $t;
            break;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<title>Gestion des Tâches</title>

<link href="http://localhost/DevoirPhp/Traitements/action.php/" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-4">


<h2 class="text-center mb-4">📋 Gestion des Tâches</h2>


<!-- ================== FILTRE ================== -->

<form method="GET" class="row g-2 mb-4">

    <div class="col-md-4">
        <input type="text" name="keyword"
        value="<?= htmlspecialchars($keyword) ?>"
        class="form-control"
        placeholder="Rechercher...">
    </div>

    <div class="col-md-3">
        <select name="statut" class="form-select">
            <option value="">-- Statut --</option>

            <?php foreach(["à faire","en cours","terminée"] as $s): ?>
                <option <?= $s==$filtreStatut?"selected":"" ?>>
                    <?= $s ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-3">
        <select name="priorite" class="form-select">
            <option value="">-- Priorité --</option>

            <?php foreach(["basse","moyenne","haute"] as $p): ?>
                <option <?= $p==$filtrePriorite?"selected":"" ?>>
                    <?= $p ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-2 d-grid">
        <button class="btn btn-primary">Filtrer</button>
    </div>

</form>


<!-- ================== FORMULAIRE ================== -->

<div class="card mb-4 col-md-8 offset-md-2">

<div class="card-header bg-primary text-white">

<?= $tacheEdit ? "✏ Modifier la tâche" : "➕ Ajouter une tâche" ?>

</div>

<div class="card-body">

<form method="POST" action="Traitements/action.php">

<input type="hidden" name="action" value="<?= $tacheEdit?"modifier":"ajouter" ?>">

<?php if($tacheEdit): ?>
<input type="hidden" name="id" value="<?= $tacheEdit['id'] ?>">
<?php endif; ?>


<div class="mb-3">
<label>Titre</label>

<input type="text" name="titre" class="form-control"
required
value="<?= $tacheEdit['titre'] ?? '' ?>">
</div>


<div class="mb-3">
<label>Description</label>

<textarea name="description" class="form-control"><?= $tacheEdit['description'] ?? '' ?></textarea>
</div>


<div class="mb-3">
<label>Priorité</label>

<select name="priorite" class="form-select">

<?php foreach(["basse","moyenne","haute"] as $p): ?>

<option value="<?= $p ?>"
<?= isset($tacheEdit) && $tacheEdit['priorite']==$p?"selected":"" ?>>
<?= ucfirst($p) ?>

</option>

<?php endforeach; ?>

</select>
</div>


<div class="mb-3">
<label>Date limite</label>

<input type="date" name="date_echeance" class="form-control"
value="<?= $tacheEdit['date_echeance'] ?? '' ?>"
required>
</div>


<?php if($tacheEdit): ?>

<div class="mb-3">
<label>Statut</label>

<select name="statut" class="form-select">

<?php foreach(["à faire","en cours","terminée"] as $s): ?>

<option <?= $tacheEdit['statut']==$s?"selected":"" ?>>
<?= $s ?>
</option>

<?php endforeach; ?>

</select>
</div>

<?php endif; ?>


<div class="d-grid">

<button class="btn btn-success">

<?= $tacheEdit ? "Enregistrer" : "Ajouter" ?>

</button>

</div>

</form>

</div>
</div>


<!-- ================== LISTE ================== -->

<div class="row">

<?php if(empty($tachesFiltrees)): ?>

<p class="text-center text-muted">Aucune tâche trouvée</p>

<?php endif; ?>


<?php foreach($tachesFiltrees as $t):

$style = statutStyle($t['statut']);
?>

<div class="col-md-4">

<div class="card shadow mb-3">

<div class="card-body">

<?php if(estEnRetard($t)): ?>
<span class="badge bg-danger mb-2">⚠ En retard</span><br>
<?php endif; ?>


<h5>
<?= $style['icon'] ?>
<?= htmlspecialchars($t['titre']) ?>
</h5>

<p><?= htmlspecialchars($t['description']) ?></p>

<p><b>Priorité :</b> <?= ucfirst($t['priorite']) ?></p>

<span class="badge bg-<?= $style['color'] ?>">
<?= $t['statut'] ?>
</span>

<p class="mt-2">
<b>Date :</b> <?= $t['date_echeance'] ?>
</p>

<hr>

<div class="d-flex justify-content-between">

<a href="index.php?page=indexTache&modifier=<?= $t['id'] ?>" class="btn btn-sm btn-primary">
Modifier
</a>

<a href="index.php?page=indexTache&supprimer=<?= $t['id'] ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Supprimer ?')">
Supprimer
</a>

</div>

<a href="index.php?page=indexTache&id=<?= $t['id'] ?>"
class="btn btn-sm btn-info w-100 mt-2">
Changer statut
</a>

</div>
</div>
</div>

<?php endforeach; ?>

</div>


</div>

</body>
</html>
