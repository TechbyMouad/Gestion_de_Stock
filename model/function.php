 <?php
 function getArticle($id = null) {
    if(!empty($id)) {
        $sql = "SELECT * FROM article WHERE id_article = ?";
        $req = $GLOBALS['connexion']->prepare($sql);
        return $req->fetch(PDO::FETCH_ASSOC);
    } else {
        $sql = "SELECT * FROM article";
        $req = $GLOBALS['connexion']->prepare($sql);
        $req->execute();
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
