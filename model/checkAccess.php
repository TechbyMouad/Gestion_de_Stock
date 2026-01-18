<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "permissions.php";

// Utilisateur non connecté
if (!isset($_SESSION['role'])) {
    header("Location: ../vue/login.php");
    exit;
}

$page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'];

// Page non autorisée
if ($role !== 'admin') {
    if (!isset($permissions[$role]) || !in_array($page, $permissions[$role])) {
        echo "<script>
        alert('Accès refusé : vous n’avez pas l’autorisation.');
            window.location.href='../vue/dashboard.php';
        </script>";
        exit;
    }
}



