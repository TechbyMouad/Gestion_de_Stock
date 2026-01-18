<?php
session_start();

include "connexion.php";

if(  
    !empty($_POST['nom_article']) &&
    !empty($_POST['categorie']) &&
    !empty($_POST['quantite']) &&
    !empty($_POST['prix_unitaire']) &&
    !empty($_POST['date_expiration']) &&
    !empty($_POST['date_fabrication'])
){
    $sql = "INSERT INTO article 
            (nom_article, categorie, quantite, prix_unitaire, date_expiration, date_fabrication) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $req = $connexion->prepare($sql);


    $req->execute(array(  
        $_POST['nom_article'],
        $_POST['categorie'],
        $_POST['quantite'],
        $_POST['prix_unitaire'],
        $_POST['date_expiration'],
        $_POST['date_fabrication']
    ));
     
    if ($connexion->lastInsertId() != 0) {

        $_SESSION['message']['text'] = "Article ajouté avec succès";
        $_SESSION['message']['type']=" succes";

    
    } else {
    
        $_SESSION['message']['text'] = "Une erreur s'est produite lors de l'ajout de l'article";
        $_SESSION['message']['type'] = "danger";
    
    }
    
    } else {
    
        $_SESSION['message']["text"] = "Une information obligatoire n’est pas renseignée";
        $_SESSION['message']['type'] = "danger";
    
    }
    

header("location:../vue/article.php");

?>


