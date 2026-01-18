<?php

include "../model/connexion.php";
session_start();
include "../model/checkAccess.php";



// ============================
// SUPPRESSION
// ============================
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = intval($_GET['id']);

    // تأكد أن الحذف آمن من المفاتيح الأجنبية
    $stmtCheck = $connexion->prepare("SELECT COUNT(*) FROM commande WHERE id=?");
    $stmtCheck->execute([$id]);
    $count = $stmtCheck->fetchColumn();

    if ($count > 0) {
        echo "<script>alert('Cette commande ne peut pas être supprimée car elle est associée à d’autres informations' );</script>";
    } else {
        $req = $connexion->prepare("DELETE FROM commande WHERE id=?");
        $req->execute([$id]);
        header("Location: toutes_commandes.php");
        exit;
    }
}

// ============================
// PAGINATION
// ============================
$commandesParPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $commandesParPage;

// استعلام لجلب الطلبات
$stmt = $connexion->prepare("
    SELECT c.id, a.nom_article, c.quantite, c.date_commande
    FROM commande c
    JOIN article a ON c.id_article = a.id
    ORDER BY c.id DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $commandesParPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// عدد الطلبات الكلي
$totalCommandes = $connexion->query("SELECT COUNT(*) FROM commande")->fetchColumn();
$pagesTotales = ceil($totalCommandes / $commandesParPage);
?>








<?php


include_once  "../model/function.php";

?>


<!DOCTYPE html>
<html lang="fr" dir="ltr"> 
  <head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../public/css/style.css" />
    <!-- Boxicons CDN Link -->
    <link
      href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css"
      rel="stylesheet"
    />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  </head>
  <body>
    <div style="margin-top:-20px" class="sidebar">
  
<a href="../vue/dashboard.php" style="text-decoration:none; color:inherit;">
  <div class="logo-details">
    <i class="bx bxl-c-plus-plus"></i>
    <span class="logo_name">D-CLIC</span>
  </div>
</a>
      <ul class="nav-links">
        <li>
          <a href="../vue/dashboard.php" class="active">
            <i class="bx bx-grid-alt"></i>
            <span class="links_name">Dashboard</span>
          </a>
        </li>
        <li>
          <a href="../vue/article.php">
            <i class="bx bx-box"></i>
            <span class="links_name">Article</span>
          </a>
        </li>
        <li>
          <a href="../vue/commande.php">
            <i class="bx bx-list-ul"></i>
            <span class="links_name">Commandes</span>
          </a>
        </li>

        <li>
          <a href="../vue/Fournisseur.php">
            <i class="bx bx-list-ul"></i>
            <span class="links_name">fournisseurs</span>
          </a>
        </li>






        
        <li>
          <a href="../vue/stock.php">
            <i class="bx bx-coin-stack"></i>
            <span class="links_name">Stock</span>
          </a>
        </li>
        <li>
          <a href="../vue/toutes_commandes.php">
            <i class="bx bx-book-alt"></i>
            <span class="links_name">Tout les commmandes</span>
          </a>
        </li>
        <li>
          <a href="../vue/utilisateur.php">
            <i class="bx bx-user"></i>
            <span class="links_name">Utilisateur</span>
          </a>
        </li>
        <!-- <li>
          <a href="#">
            <i class="bx bx-message" ></i>
            <span class="links_name">Messages</span>
          </a>
        </li>
        <li>
          <a href="#">
            <i class="bx bx-heart" ></i>
            <span class="links_name">Favrorites</span>
          </a>
        </li> -->
        
        <li class="log_out">
          <a href="">
            <i class="bx bx-log-out"></i>
            <span class="links_name">Déconnexion</span>
          </a>
        </li>
      </ul>
    </div>
    <section style="margin-top:-20px" class="home-section">
      <nav>
        <div class="sidebar-button">
          <i class="bx bx-menu sidebarBtn"></i>
          <span class="dashboard">Toutes les Commandes</span>
        </div>
        <div class="search-box">
    <input type="text" id="searchInput"  placeholder="Recherche..."  />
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














<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Toutes les Commandes</title>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>

.sidebar {
    width: 250px;
    transition: all 0.3s ease;
}

.sidebar.active {
    width: 60px; /* réduit la sidebar quand active */
}

body { font-family: Arial, sans-serif; background: #f4f4f4; margin:0; padding:20px 0; }
.table-container { width:90%; max-width:900px; margin:30px auto; }
table { width:110%; border-collapse: separate; border-spacing: 0; background:white; border-radius:12px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.1); }
table th { background:#2980b9; color:#fff; font-weight:bold; padding:14px; font-size:15px; letter-spacing:0.5px; text-transform:uppercase; }
table td { padding:12px; color:#333; font-size:14px; border-bottom:1px solid #eee; text-align:center; }
table tr:last-child td { border-bottom:none; }
table tr:hover { background:#f1f9ff; transition:0.25s; }
.btn-table { padding:6px 12px; border-radius:6px; font-size:13px; cursor:pointer; border:none; color:#fff; display:flex; align-items:center; justify-content:center; gap:5px; }
.btn-edit { background:#2ecc71; width:fit-content; }
.btn-delete { background:#e74c3c; width:fit-content; }
.pagination { text-align:center; margin-top:20px; }
.pagination a { padding:8px 12px; margin:0 3px; border-radius:5px; border:1px solid #3498db; text-decoration:none; color:#3498db; }
.pagination a.active, .pagination a:hover { background:#3498db; color:#fff; }
h2 { text-align:center; color:#2980b9; margin-bottom:30px; }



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
/* TABLEAU COMMANDES */
/* -------------------------- */
.table-container {
    width: 90%;
    max-width: 1000px;
    margin: 30px auto;
    overflow-x: auto; /* تمكين التمرير الأفقي على الموبايل */
}

table { 
    width: 100%; 
    border-collapse: collapse;
    min-width: 600px; /* جدول ثابت على الشاشات الكبيرة */
}
table th, table td { 
    padding: 12px; 
    text-align: center; 
    font-size: 14px;
}
table th { background: #2980b9; color: #fff; text-transform: uppercase; }
table tr:hover { background: #f1f9ff; transition: 0.25s; }

.btn-table { padding: 6px 12px; border-radius: 6px; font-size: 13px; cursor: pointer; border: none; color: #fff; display:flex; align-items:center; justify-content:center; gap:5px; }
.btn-edit { background:#2ecc71; }
.btn-delete { background:#e74c3c; }

/* -------------------------- */
/* PAGINATION */
/* -------------------------- */
.pagination { text-align: center; margin-top: 20px; }
.pagination a { padding: 8px 12px; margin: 0 3px; border-radius: 5px; border:1px solid #3498db; text-decoration:none; color:#3498db; }
.pagination a.active, .pagination a:hover { background: #3498db; color: #fff; }

/* -------------------------- */
/* PROFILE / MENU / SEARCH BOX */
/* -------------------------- */
.search-box {
    width: 260px;
    margin-left: 20px;
    display: flex;
    align-items: center;
    padding: 0 14px;
    border-radius: 25px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transition: 0.3s ease;
}
.search-box input { width: 100%; border: none; outline: none; font-size: 14px; background: transparent; color: #333; }
.search-box i { font-size: 20px; color: #3498db; cursor: pointer; }

.profile-wrapper { position: relative; }
.profile-box img { width: 42px; height: 42px; border-radius: 50%; border: 2px solid #3498db; object-fit: cover; }
.profile-menu { position: absolute; top: 55px; right: 0; width: 170px; background: white; border-radius: 10px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); display: none; flex-direction: column; z-index: 1000; }
.profile-menu a { padding: 12px 15px; display: flex; align-items: center; gap: 10px; color: #333; text-decoration: none; transition: 0.25s; }
.profile-menu a:hover { background: #3498db; color: white; }

#profileModal { position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5); display:flex; justify-content:center; align-items:center; z-index:1000; }
.profile-modal-content { background:white; padding:20px; border-radius:10px; width:300px; max-width:90%; text-align:center; }

/* -------------------------- */
/* MEDIA QUERIES */
/* -------------------------- */

/* Tablettes */
@media screen and (max-width: 992px) {
    .table-container { width: 95%; }
    table th, table td { padding: 10px; font-size: 13px; }
    .search-box { width: 80%; margin: 10px auto; }
}

/* Mobiles */
@media screen and (max-width: 768px) {
    .table-container { width: 100%; padding: 0 10px; }
    table th, table td { font-size: 12px; padding: 8px; }
    .pagination a { padding: 5px 8px; font-size: 12px; }
    .search-box { width: 90%; margin: 10px auto; }
    .profile-menu { width: 140px; }
}

/* Très petits écrans */
@media screen and (max-width: 480px) {
    table th, table td { font-size: 11px; padding: 6px; }
    .btn-table { font-size: 11px; padding: 4px 8px; }
    .search-box input { font-size: 12px; padding: 6px 10px; }
}







</style>
</head>
<body>


<br>
<br>
<br>
<br>
<br>

<h2>📦 Toutes les Commandes</h2>

<div class="table-container">
<table>
    <tr>
   
        <th>Nom Article</th>
        <th>Quantité</th>
        <th>Date Commande</th>
      
    </tr>
    <?php foreach($commandes as $c): ?>
    <tr>
     
        <td><?= htmlspecialchars($c['nom_article']) ?></td>
        <td><?= $c['quantite'] ?></td>
        <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
        

    </tr>
    <?php endforeach; ?>
</table>
</div>

<!-- PAGINATION -->
<div class="pagination">
    <?php if($page > 1): ?>
        <a href="?page=<?= $page-1 ?>">&laquo; Précédent</a>
    <?php endif; ?>

    <?php for($i=1; $i <= $pagesTotales; $i++): ?>
        <a href="?page=<?= $i ?>" class="<?= ($i==$page)?'active':'' ?>"><?= $i ?></a>
    <?php endfor; ?>

    <?php if($page < $pagesTotales): ?>
        <a href="?page=<?= $page+1 ?>">Suivant &raquo;</a>
    <?php endif; ?>
</div>



<script>
function toggleMenu() {
    const menu = document.getElementById("profileMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}

// Fermer si on clique ailleurs
document.addEventListener("click", function(e) {
    if (!e.target.closest(".profile-wrapper")) {
        document.getElementById("profileMenu").style.display = "none";
    }
});








// 🔍 Recherche par NOM ARTICLE
const searchInput = document.getElementById("searchInput");
const table = document.querySelector(".table-container table");
const rows = table.getElementsByTagName("tr");

searchInput.addEventListener("keyup", function () {
    const filter = this.value.toLowerCase();

    for (let i = 1; i < rows.length; i++) { // ignorer l'en-tête
        const nomArticleCell = rows[i].cells[0]; // ✅ Nom Article
        const text = nomArticleCell.textContent.toLowerCase();

        rows[i].style.display = text.includes(filter) ? "" : "none";
    }
});






function showProfile() {
    document.getElementById("profileModal").classList.remove("hidden");
}

function closeProfile() {
    document.getElementById("profileModal").classList.add("hidden");
}


const sidebar = document.querySelector(".sidebar");
const sidebarBtn = document.querySelector(".sidebarBtn");

sidebarBtn.addEventListener("click", () => {
    sidebar.classList.toggle("active"); // ajoute/enlève la classe active
});




</script>








<!-- MODALE PROFIL UTILISATEUR -->
<div id="profileModal" class="hidden">
    <div class="profile-modal-content">
        <h3>Profil Utilisateur</h3>
        <br>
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
        <button onclick="closeProfile()" class="btn btn-red">Fermer</button>
        
    </div>
</div>

</body>
</html>
