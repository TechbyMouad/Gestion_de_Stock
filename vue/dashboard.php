<?php
include "../model/connexion.php";
session_start();

include "../model/checkAccess.php";




$nom_session = $_SESSION['nom'] ?? '';
$role_session = $_SESSION['role'] ?? '';
$email_session = $_SESSION['email'] ?? '';
$telephone_session = $_SESSION['telephone'] ?? '';
$photo_session = $_SESSION['photo'] ?? '';
$motdepasse_session = $_SESSION['motdepasse'] ?? '';

// ----------- STATISTIQUES --------------
$nbArticles = $connexion->query("SELECT COUNT(*) FROM article")->fetchColumn();
$nbFournisseurs = $connexion->query("SELECT COUNT(*) FROM fournisseur")->fetchColumn();
$nbCommandes = $connexion->query("SELECT COUNT(*) FROM commande")->fetchColumn();
$nbUsers = $connexion->query("SELECT COUNT(*) FROM utilisateur")->fetchColumn();
$stockTotal = $connexion->query("SELECT SUM(quantite) FROM article")->fetchColumn();

$topArticles = $connexion->query("
    SELECT nom_article, quantite
    FROM article
    ORDER BY quantite DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr" dir="ltr"> 
  <head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../public/css/style.css" />
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>


.sidebar {
    width: 250px;
    transition: all 0.3s ease;
}

.sidebar.active {
    width: 60px; /* réduit la sidebar quand active */
}

      body { font-family: Arial; background:#f4f4f4; margin:0; padding:0; overflow:hidden; }
      .dashboard-wrapper { width:100%; height:100vh; overflow:hidden; padding:10px; display:flex; flex-direction:column; align-items:center; justify-content:flex-start; }
      h1 { margin-top:10px; }
      .cards { display:flex; justify-content:center; gap:20px; margin-top:10px; }
      .card { width:180px; background:white; padding:15px; border-radius:12px; text-align:center; box-shadow:0 4px 10px rgba(0,0,0,0.12); }
      .card i { font-size:35px; color:#3498db; }
      .card h3 { margin:8px 0; }
      .card p { font-size:20px; font-weight:bold; }
      .row-charts { display:flex; justify-content:center; gap:20px; margin-top:20px; }
      .chart-box { width:400px; height:280px; background:white; padding:15px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
      .table-container { width:450px; height:250px; overflow:auto; background:white; padding:10px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); margin-top:15px; }
      table { width:100%; border-collapse:collapse; }
      table th { background:#2980b9; color:white; padding:10px; }
      table td { padding:8px; border-bottom:1px solid #eee; }
      .profile-wrapper { position: relative; }
      .profile-box { display: flex; align-items: center; gap: 10px; cursor: pointer; }
      .profile-box img { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid #3498db; }
      .profile-box i { font-size: 18px; color: #555; }
      .profile-menu { position: absolute; top: 55px; right: 0; width: 170px; background: white; border-radius: 10px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); display: none; flex-direction: column; overflow: hidden; z-index: 1000; }
      .profile-menu a { padding: 12px 15px; text-decoration: none; color: #333; display: flex; align-items: center; gap: 10px; transition: 0.25s; }
      .profile-menu a:hover { background: #3498db; color: white; }

      /* MODAL PROFIL */
      #profileModal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:9999; }
      #profileModal div { background:white; padding:20px; border-radius:12px; width:300px; text-align:left; position:relative; }
      #profileModal button { margin-top:10px; padding:8px 15px; border:none; border-radius:6px; background:#e74c3c; color:white; cursor:pointer; }





      /* -------------------------- */
/* SIDEBAR RESPONSIVE */
/* -------------------------- */
@media screen and (max-width: 992px) {
    .sidebar {
        width: 70px; /* sidebar صغيرة */
    }
    .sidebar .links_name,
    .sidebar .logo_name {
        display: none;
    }
    .home-section {
        left: 70px;
    }
}

/* -------------------------- */
/* DASHBOARD WRAPPER */
/* -------------------------- */
@media screen and (max-width: 1200px) {
    .cards {
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }
    .card {
        width: 160px;
        font-size: 14px;
    }
    .row-charts {
        flex-direction: column;
        align-items: center;
    }
    .chart-box {
        width: 90%;
        max-width: 400px;
        margin-bottom: 20px;
    }
}

/* -------------------------- */
/* TABLE CONTAINER */
/* -------------------------- */
@media screen and (max-width: 768px) {
    .table-container {
        width: 90%;
        max-width: 100%;
        overflow-x: auto;
    }
    table {
        font-size: 12px;
    }
    table th, table td {
        padding: 6px;
    }
}

/* -------------------------- */
/* PROFILE MODAL */
/* -------------------------- */
@media screen and (max-width: 480px) {
    #profileModal div {
        width: 90%;
        padding: 15px;
    }
}

/* -------------------------- */
/* GENERAL ADJUSTMENTS FOR SMALL SCREENS */
/* -------------------------- */
@media screen and (max-width: 768px) {
    .dashboard-wrapper {
        padding: 5px;
    }
    h1 {
        font-size: 20px;
        text-align: center;
    }
    .cards {
        gap: 10px;
    }
    .card p {
        font-size: 18px;
    }
}

    </style>
  </head>
<body>
<div class="sidebar">
<a href="../vue/dashboard.php" style="text-decoration:none; color:inherit;">
  <div class="logo-details">
    <i class="bx bxl-c-plus-plus"></i>
    <span class="logo_name">D-CLIC</span>
  </div>
</a>
  <ul class="nav-links">
    <li><a href="../vue/dashboard.php" class="active"><i class="bx bx-grid-alt"></i><span class="links_name">Dashboard</span></a></li>
    <li><a href="../vue/article.php"><i class="bx bx-box"></i><span class="links_name">Article</span></a></li>
    <li><a href="../vue/commande.php"><i class="bx bx-list-ul"></i><span class="links_name">Commandes</span></a></li>
    <li><a href="../vue/Fournisseur.php"><i class="bx bx-list-ul"></i><span class="links_name">Fournisseur</span></a></li>
    <li><a href="../vue/stock.php"><i class="bx bx-coin-stack"></i><span class="links_name">Stock</span></a></li>
    <li><a href="../vue/toutes_commandes.php"><i class="bx bx-book-alt"></i><span class="links_name">Tout les commmandes</span></a></li>
    <li><a href="../vue/utilisateur.php"><i class="bx bx-user"></i><span class="links_name">Utilisateur</span></a></li>
    <li class="log_out"><a href="../vue/deconexion.php"><i class="bx bx-log-out"></i><span class="links_name">Déconnexion</span></a></li>
  </ul>
</div>







<section class="home-section">



<nav>
  <div class="sidebar-button"><i class="bx bx-menu sidebarBtn"></i><span class="dashboard">Dashboard</span></div>
  <div class="profile-wrapper">
    <div class="profile-box" onclick="toggleMenu()">
    <img src="../public/img/<?= isset($_SESSION['photo']) && !empty($_SESSION['photo']) ? htmlspecialchars($_SESSION['photo']) : 'mouad.jpg' ?>" alt="Photo utilisateur">
        <i class="bx bx-chevron-down"></i>
    </div>
    <div class="profile-menu" id="profileMenu">
    <a onclick="showProfile()"><i class="bx bx-user"></i> Mon profil</a>
        <a href="deconexion.php"><i class="bx bx-log-out"></i> Déconnexion</a>
    </div>
  </div>
</nav>


<br>
<br>
<br>
<br>

<div class="dashboard-wrapper">

<?php if($nom_session && $role_session): ?>
    <div style="text-align:center; margin-bottom:20px; font-size:20px; color:#2c3e50;">
        <?php
        if($role_session === 'admin') {
            echo "👑 Bonjour Admin <strong>$nom_session</strong>, bienvenue sur le dashboard !";
        } elseif($role_session === 'employe') {
            echo "💼 Bonjour Employé <strong>$nom_session</strong>, bienvenue !";
        } elseif($role_session === 'stock') {
            echo "📦 Bonjour Stock <strong>$nom_session</strong>, bienvenue !";
        } else {
            echo "Bonjour <strong>$nom_session</strong>, bienvenue !";
        }
        ?>
    </div>
<?php endif; ?>

<h1>📊 Tableau de bord</h1>

<div class="cards">
    <div class="card"><i class='bx bx-layer'></i><h3>Articles</h3><p><?= $nbArticles ?></p></div>
    <div class="card"><i class='bx bx-user'></i><h3>Fournisseurs</h3><p><?= $nbFournisseurs ?></p></div>
    <div class="card"><i class='bx bx-cart-alt'></i><h3>Commandes</h3><p><?= $nbCommandes ?></p></div>
    <div class="card"><i class='bx bx-group'></i><h3>Utilisateurs</h3><p><?= $nbUsers ?></p></div>
    <div class="card"><i class='bx bx-package'></i><h3>Stock total</h3><p><?= $stockTotal ?></p></div>
</div>

<div class="row-charts">
    <div class="chart-box"><h3 style="text-align:center;">📦 Top Articles</h3><canvas id="barChart"></canvas></div>
    <div class="chart-box"><h3 style="text-align:center;">📊 Fournisseurs / Commandes</h3><canvas id="pieChart"></canvas></div>
</div>

<div class="table-container">
    <h3 style="text-align:center;">🏆 Top 5 Articles</h3>
    <table>
        <tr><th>Article</th><th>Quantité</th></tr>
        <?php foreach ($topArticles as $a): ?>
        <tr>
            <td><?= $a['nom_article'] ?></td>
            <td><?= $a['quantite'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</div>

<div id="profileModal">
    <div>
        <h3>Profil Utilisateur</h3>
        <br>
        <p><strong>Nom :</strong> <?= isset($_SESSION['nom']) ? htmlspecialchars($_SESSION['nom']) : '' ?></p>
        <br>
        <p><strong>Email :</strong> <?= isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '' ?></p>
        <br>
        <p><strong>Téléphone :</strong> <?= isset($_SESSION['telephone']) ? htmlspecialchars($_SESSION['telephone']) : '' ?></p>
        <br>
        <p><strong>Rôle :</strong> <?= isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : '' ?></p>
        <br>
        <p><strong>Password :</strong> ********</p>
        <br>
        <button onclick="closeProfile()">Fermer</button>
    </div>
</div>





</div>

<script>
const labels = <?= json_encode(array_column($topArticles, 'nom_article')) ?>;
const quantities = <?= json_encode(array_column($topArticles, 'quantite')) ?>;

new Chart(document.getElementById('barChart'), { type: 'bar', data: { labels: labels, datasets: [{ data: quantities }] } });
new Chart(document.getElementById('pieChart'), { type: 'pie', data: { labels: ['Fournisseurs', 'Commandes'], datasets: [{ data: [<?= $nbFournisseurs ?>, <?= $nbCommandes ?>] }] } });

function toggleMenu() {
    const menu = document.getElementById("profileMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

document.addEventListener("click", function(e) {
    if (!e.target.closest(".profile-wrapper")) {
        document.getElementById("profileMenu").style.display = "none";
    }
});

function showProfile(){ document.getElementById("profileModal").style.display = "flex"; }
function closeProfile(){ document.getElementById("profileModal").style.display = "none"; }



const sidebar = document.querySelector(".sidebar");
const sidebarBtn = document.querySelector(".sidebarBtn");

sidebarBtn.addEventListener("click", () => {
    sidebar.classList.toggle("active"); // ajoute/enlève la classe active
});

</script>







</body>
</html>
