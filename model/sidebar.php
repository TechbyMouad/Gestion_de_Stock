<?php
include "../model/permissions.php";
$role = $_SESSION['role'];
?>

<ul class="nav-links">

<?php if (in_array('dashboard.php', $permissions[$role])): ?>
<li><a href="../vue/dashboard.php"><i class="bx bx-grid-alt"></i> Dashboard</a></li>
<?php endif; ?>

<?php if (in_array('article.php', $permissions[$role])): ?>
<li><a href="../vue/article.php"><i class="bx bx-box"></i> Article</a></li>
<?php endif; ?>

<?php if (in_array('commande.php', $permissions[$role])): ?>
<li><a href="../vue/commande.php"><i class="bx bx-list-ul"></i> Commandes</a></li>
<?php endif; ?>

<?php if (in_array('stock.php', $permissions[$role])): ?>
<li><a href="../vue/stock.php"><i class="bx bx-coin-stack"></i> Stock</a></li>
<?php endif; ?>

<?php if (in_array('utilisateur.php', $permissions[$role])): ?>
<li><a href="../vue/utilisateur.php"><i class="bx bx-user"></i> Utilisateur</a></li>
<?php endif; ?>

<li class="log_out">
    <a href="../vue/deconexion.php">
        <i class="bx bx-log-out"></i> Déconnexion
    </a>
</li>

</ul>
