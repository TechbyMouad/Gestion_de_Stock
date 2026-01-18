<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$permissions = [

    'admin' => [
        'dashboard.php',
        'article.php',
        'commande.php',
        'stock.php',
        'Fournisseur.php',
        'utilisateur.php',
        'toutes_commandes.php'
    ],

    'stock' => [
        'dashboard.php',
        'article.php',
        'stock.php'
        
    ],

    'employe' => [
        'dashboard.php',
        'commande.php',
        'article.php',
        'toutes_commandes.php'



    ]
];



