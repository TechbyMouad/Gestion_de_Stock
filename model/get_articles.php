<?php
include "connexion.php";

function getArticles()
{
    $sql = "SELECT * FROM article ORDER BY id_article DESC";
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute();
    return $req->fetchAll();
}

function getArticleById($id)
{
    $sql = "SELECT * FROM article WHERE id_article = ?";
    $req = $GLOBALS['connexion']->prepare($sql);
    $req->execute([$id]);
    return $req->fetch();
}
