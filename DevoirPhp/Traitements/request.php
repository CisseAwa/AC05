<?php
include "db.php";
function getTachesFromDb(){
    global $pdo;
    $req="select * from taches order by titre ";
    $exe=$pdo->query($req);
    
    return $exe->fetchAll();
}
function addtask($titre,$description,$priorite,$statut,$date_creation,$date_limite,$responsable){

    $stmt=$pdo->prepare("insert into taches(titre,description,priorité,statut,date_creation,date_limite,responsable) VALUES(?,?,?,?,?");
    return $stmt->execute([$titre,$description,$priorite,$statut,$date_creation,$date_limite,$responsable]);

}


?>