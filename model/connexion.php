<?php
$nom_serveur = "localhost";
$nom_base_de_donne = "Gestion_de_stock";
$utilisateur = "root";
$motpass = "root"; // MAMP: root/root

try {
    $connexion = new PDO("mysql:host=$nom_serveur;dbname=$nom_base_de_donne;charset=utf8", $utilisateur, $motpass);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die("Erreur de connexion : " . $e->getMessage());
}




$pass = password_hash('admin123', PASSWORD_DEFAULT);

$sql = "INSERT INTO utilisateur (nom, email, motdepasse, role) 
        VALUES ('Komche', 'admin@d-clic.com', '$pass', 'admin')";
?>
