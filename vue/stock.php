<?php
session_start();
include "../model/connexion.php";
include "../model/checkAccess.php";

// Nombre d'articles par page
$articlesParPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $articlesParPage;

// Requête pour récupérer les articles avec la quantité restante
$stmt = $connexion->prepare("
    SELECT a.id, a.nom_article, 
           a.quantite - COALESCE(SUM(c.quantite), 0) AS stock_restant
    FROM article a
    LEFT JOIN commande c ON c.id_article = a.id
    GROUP BY a.id, a.nom_article, a.quantite
    ORDER BY a.id DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $articlesParPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nombre total d'articles
$totalArticles = $connexion->query("SELECT COUNT(*) FROM article")->fetchColumn();
$totalPages = ceil($totalArticles / $articlesParPage);
?>


<!DOCTYPE html>
<html lang="fr" dir="ltr">
<head>
<meta charset="UTF-8" />
<title>Stock - D-CLIC</title>
<link rel="stylesheet" href="../public/css/style.css" />
<link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<style>
.sidebar {
    width: 250px;
    transition: all 0.3s ease;
}

.sidebar.active {
    width: 60px; /* réduit la sidebar quand active */
}


/* HOME SECTION ET TITRE */
.home-section { padding:20px; margin-top:0px; }
h1 { text-align:center; color:#2980b9; margin-bottom:30px; }

/* TABLEAU */
.table-container {
    width: 80%;
    margin: 0 auto;
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.1);
    overflow-x:auto;
}
table { width:100%; border-collapse:collapse; }
table th {
    background:#2980b9;
    color:white;
    padding:12px;
    text-align:center;
}
table td {
    padding:10px;
    border-bottom:1px solid #eee;
    text-align:center;
}
table tr:hover { background:#f1f9ff; }

/* BARRE DE RECHERCHE */
.search-box {
    position: relative;
    display: flex;
    align-items: center;
    margin-left: 20px;
}
.search-box input {
    padding: 8px 30px 8px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    outline: none;
}
.search-box i {
    position: absolute;
    right: 10px;
    color: #555;
    pointer-events: none;
}

/* PAGINATION */
.pagination-link {
    text-decoration: none;
    padding: 5px 10px;
    border: 1px solid #2980b9;
    border-radius: 5px;
    color: #2980b9;
    transition: 0.3s;
    margin: 0 3px;
}
.pagination-link:hover {
    background:#2980b9;
    color:white;
}



.profile-wrapper {
    position: relative;
}

.profile-box {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.profile-box img {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #3498db;
}



.profile-box i {
    font-size: 18px;
    color: #555;
}

/* MENU DÉROULANT */
.profile-menu {
    position: absolute;
    top: 55px;
    right: 0;
    width: 170px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    display: none;
    flex-direction: column;
    overflow: hidden;
    z-index: 1000;
}

.profile-menu a {
    padding: 12px 15px;
    text-decoration: none;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
    transition: 0.25s;
}

.profile-menu a:hover {
    background: #3498db;
    color: white;
}



.search-box {
    position: relative;
    width: 260px;
    height: 42px;
    background: #ffffff;
    border-radius: 25px;
    display: flex;
    align-items: center;
    padding: 0 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: 0.3s ease;
}

.search-box:hover {
    box-shadow: 0 6px 18px rgba(0,0,0,0.2);
}

/* INPUT */
.search-box input {
    width: 100%;
    border: none;
    outline: none;
    font-size: 14px;
    padding-left: 10px;
    background: transparent;
    color: #333;
}

/* PLACEHOLDER */
.search-box input::placeholder {
    color: #999;
}

/* ICON */
.search-box i {
    font-size: 20px;
    color: #3498db;
    cursor: pointer;
    transition: 0.3s;
}

/* FOCUS */
.search-box:focus-within {
    border: 2px solid #3498db;
    box-shadow: 0 0 0 4px rgba(52,152,219,0.2);
}



#profileModal {
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.5);
    display:flex;
    justify-content:center;
    align-items:center;
    z-index:1000;
}

.profile-modal-content {
    background:white;
    padding:20px;
    border-radius:10px;
    width:300px;
    text-align:center;
}


.hidden {
    display: none !important;
}


.btn {
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    font-size: 14px;
}

.btn-red {
    background-color: #e74c3c !important;
    color: white !important;
}




/* -------------------------- */
/* TABLEAU ET HOME SECTION */
/* -------------------------- */
.table-container {
    width: 80%;
    margin: 0 auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    overflow-x: auto; /* permet scrolling horizontal */
}

table { width: 100%; border-collapse: collapse; }
table th, table td { padding: 12px; text-align: center; }
table tr:hover { background: #f1f9ff; }

/* -------------------------- */
/* RECHERCHE & INPUT */
/* -------------------------- */
.search-box {
    width: 260px;
    margin-left: 20px;
}
.search-box input {
    width: 100%;
}

/* -------------------------- */
/* PROFILE MENU / MODAL */
/* -------------------------- */
.profile-menu {
    width: 170px;
}
.profile-modal-content {
    width: 300px;
}

/* -------------------------- */
/* PAGINATION */
/* -------------------------- */
.pagination-link {
    margin: 0 3px;
    padding: 5px 10px;
    border-radius: 5px;
}

/* -------------------------- */
/* MEDIA QUERIES */
/* -------------------------- */

/* Tablettes */
@media screen and (max-width: 992px) {
    .table-container { width: 95%; padding: 15px; }
    table th, table td { padding: 10px; font-size: 14px; }
    .search-box { width: 80%; margin: 10px auto; }
}

/* Mobiles */
@media screen and (max-width: 768px) {
    body { padding: 10px 5px; }
    .table-container { width: 100%; padding: 10px; }
    table th, table td { padding: 8px; font-size: 12px; }
    .search-box { width: 90%; margin: 10px auto; }
    .sidebar { width: 60px; }
    .sidebar .links_name, .sidebar .logo_name { display: none; }
    .home-section { margin-left: 60px; padding: 15px; }
    .profile-menu { width: 140px; }
    .profile-modal-content { width: 90%; padding: 15px; }
    .pagination-link { padding: 4px 8px; font-size: 12px; }
}

/* Très petits écrans */
@media screen and (max-width: 480px) {
    table th, table td { font-size: 11px; padding: 6px; }
    .search-box input { font-size: 12px; padding: 6px 10px; }
}



</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
<a href="../vue/dashboard.php" style="text-decoration:none; color:inherit;">
  <div class="logo-details">
    <i class="bx bxl-c-plus-plus"></i>
    <span class="logo_name">D-CLIC</span>
  </div>
</a>
  <ul class="nav-links">
    <li><a href="../vue/dashboard.php"><i class="bx bx-grid-alt"></i><span class="links_name">Dashboard</span></a></li>
    <li><a href="../vue/article.php"><i class="bx bx-box"></i><span class="links_name">Article</span></a></li>
    <li><a href="../vue/commande.php"><i class="bx bx-list-ul"></i><span class="links_name">Commandes</span></a></li>
    <li><a href="../vue/Fournisseur.php"><i class="bx bx-list-ul"></i><span class="links_name">
fournisseurs</span></a></li>
    <li><a href="../vue/stock.php" class="active"><i class="bx bx-coin-stack"></i><span class="links_name">Stock</span></a></li>
    <li><a href="../vue/toutes_commandes.php"><i class="bx bx-book-alt"></i><span class="links_name">Tout les commandes</span></a></li>
    <li><a href="../vue/utilisateur.php"><i class="bx bx-user"></i><span class="links_name">Utilisateur</span></a></li>
    <li class="log_out"><a href="../vue/deconexion.php"><i class="bx bx-log-out"></i><span class="links_name">Déconnexion</span></a></li>
  </ul>
</div>

<!-- HOME SECTION -->
<section  class="home-section">
  <nav style="margin-top:-20px">
    <div class="sidebar-button">
      <i class="bx bx-menu sidebarBtn"></i>
      <span class="dashboard">Stock</span>
    </div>

    <!-- BARRE DE RECHERCHE -->
    <div class="search-box">
    <input type="text" id="searchInput" placeholder="Recherche..." />
      <i class="bx bx-search"></i>
    </div>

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
<br><br><br><br><br>
  <h1>📦 Gestion du Stock</h1>
  <div class="table-container">
  <table>
  <tr>
    <th>Nom de l'article</th>
    <th>Stock restant</th>
    <th>État</th>
  </tr>

  <?php foreach($articles as $a): ?>
<?php
    $stockRestant = max(0, $a['stock_restant']);
?>
<tr>
    <td><?= htmlspecialchars($a['nom_article']) ?></td>
    <td><?= $stockRestant ?></td>
    <td>
        <?php if ($stockRestant <= 0): ?>
            <span class="rupture">❌ Rupture</span>
        <?php elseif ($stockRestant <= 5): ?>
            <span class="faible">⚠️ Stock faible</span>
        <?php else: ?>
            <span class="ok">✅ En stock</span>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach; ?>

  
  
  
 
</table>


    <!-- PAGINATION -->
   
  </div>


  <div style="text-align:center; margin-top:20px;">
    <?php if($totalPages > 1): ?>
        <?php if($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>" class="pagination-link">« Précédent</a>
        <?php endif; ?>

        <?php for($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>" class="pagination-link" 
               style="<?= $i==$page?'font-weight:bold;color:#2980b9;':'' ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if($page < $totalPages): ?>
            <a href="?page=<?= $page + 1 ?>" class="pagination-link">Suivant »</a>
        <?php endif; ?>
    <?php endif; ?>
    </div>
</section>

<!-- MODALE PROFIL UTILISATEUR -->
<div id="profileModal" class="hidden">
  <div class="profile-modal-content">
      <h3>Profil Utilisateur</h3>
      <p><strong>Nom :</strong> <?= htmlspecialchars($_SESSION['nom'] ?? '') ?></p>
      <br>
      <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['email'] ?? '') ?></p>
      <br>
      <p><strong>Téléphone :</strong> <?= htmlspecialchars($_SESSION['telephone'] ?? '') ?></p>
      <br>
      <p><strong>Rôle :</strong> <?= htmlspecialchars($_SESSION['role'] ?? '') ?></p>
      <br>
      <p><strong>Password :</strong> ********</p>
      <br>
      <button id="closeProfileBtn" class="btn btn-red">Fermer</button>
  </div>
</div>

<script>
// SIDEBAR TOGGLE
let sidebar = document.querySelector(".sidebar");
let sidebarBtn = document.querySelector(".sidebarBtn");
sidebarBtn.onclick = function() { sidebar.classList.toggle("active"); }

// MENU PROFIL
function toggleMenu() {
    const menu = document.getElementById("profileMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}
document.addEventListener("click", function(e) {
    if (!e.target.closest(".profile-wrapper")) {
        document.getElementById("profileMenu").style.display = "none";
    }
});

// MODAL PROFIL
const profileModal = document.getElementById("profileModal");
const closeProfileBtn = document.getElementById("closeProfileBtn");
function showProfile() { profileModal.classList.remove("hidden"); }
function closeProfile() { profileModal.classList.add("hidden"); }
closeProfileBtn.addEventListener("click", closeProfile);
profileModal.addEventListener("click", function(e){
    if(e.target === profileModal) closeProfile();
});

// RECHERCHE
const searchInput = document.getElementById("searchInput");
const tableRows = document.querySelectorAll(".table-container table tr:not(:first-child)");
searchInput.addEventListener("keyup", function () {
    const filter = this.value.toLowerCase();
    tableRows.forEach(row => {
        const nomArticleCell = row.cells[0];
        const nomArticle = nomArticleCell.textContent.toLowerCase();
        row.style.display = nomArticle.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>
