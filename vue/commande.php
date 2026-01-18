<?php
include "../model/connexion.php";
session_start();
include "../model/checkAccess.php";

/* ============================
   SUPPRESSION COMMANDE
============================ */
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = intval($_GET['id']);
    $req = $connexion->prepare("DELETE FROM commande WHERE id=?");
    $req->execute([$id]);
    header("Location: commande.php");
    exit;
}

/* ============================
   EDIT COMMANDE
============================ */
$editData = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit') {
    $id = intval($_GET['id']);
    $req = $connexion->prepare("SELECT * FROM commande WHERE id=?");
    $req->execute([$id]);
    $editData = $req->fetch(PDO::FETCH_ASSOC);
}

/* ============================
   INSERT / UPDATE + RUPTURE DE STOCK
============================ */
$errorMessage = "";
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_article     = $_POST['id_article'] ?? null;
    $id_fournisseur = $_POST['id_fournisseur'] ?? null;
    $quantite       = (int)($_POST['quantite'] ?? 0);
    $prix           = $_POST['prix'] ?? null;
    $date_commande  = $_POST['date_commande'] ?? null;

    /* ===== CALCUL STOCK RESTANT ===== */
    if (!empty($_POST['id'])) {
        // UPDATE → ignorer la commande actuelle
        $reqStock = $connexion->prepare("
            SELECT a.quantite - COALESCE(SUM(c.quantite),0) AS stock_restant
            FROM article a
            LEFT JOIN commande c 
                ON c.id_article = a.id AND c.id != ?
            WHERE a.id = ?
        ");
        $reqStock->execute([$_POST['id'], $id_article]);
    } else {
        // INSERT
        $reqStock = $connexion->prepare("
            SELECT a.quantite - COALESCE(SUM(c.quantite),0) AS stock_restant
            FROM article a
            LEFT JOIN commande c ON c.id_article = a.id
            WHERE a.id = ?
        ");
        $reqStock->execute([$id_article]);
    }

    $stock = $reqStock->fetch(PDO::FETCH_ASSOC);
    $stockRestant = $stock['stock_restant'] ?? 0;

    /* ===== RUPTURE DE STOCK ===== */
    if ($quantite > $stockRestant) {
        $errorMessage = "❌ Rupture de stock : quantité disponible = $stockRestant";
    } else {

        try {
            if (!empty($_POST['id'])) {
                // UPDATE
                $req = $connexion->prepare("
                    UPDATE commande SET 
                        id_article=?, id_fournisseur=?, quantite=?, prix=?, date_commande=?
                    WHERE id=?
                ");
                $req->execute([
                    $id_article,
                    $id_fournisseur,
                    $quantite,
                    $prix,
                    $date_commande,
                    $_POST['id']
                ]);
                header("Location: commande.php");
                exit;

            } else {
                // INSERT
                $req = $connexion->prepare("
                    INSERT INTO commande 
                        (id_article, id_fournisseur, quantite, prix, date_commande)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $req->execute([
                    $id_article,
                    $id_fournisseur,
                    $quantite,
                    $prix,
                    $date_commande
                ]);
                $successMessage = "✅ Commande ajoutée avec succès";
            }

        } catch (PDOException $e) {
            $errorMessage = "Erreur lors de l'enregistrement de la commande";
        }
    }
}

/* ============================
   PAGINATION
============================ */
$commandesParPage = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$debut = ($page - 1) * $commandesParPage;

$allCommandes = $connexion->query("
    SELECT c.*, a.nom_article, f.nom AS fournisseur_nom
    FROM commande c
    LEFT JOIN article a ON c.id_article = a.id
    LEFT JOIN fournisseur f ON c.id_fournisseur = f.id
    ORDER BY c.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$totalCommandes = count($allCommandes);
$pagesTotales = ceil($totalCommandes / $commandesParPage);
$commandes = array_slice($allCommandes, $debut, $commandesParPage);

/* ============================
   SELECTS
============================ */
$articles = $connexion->query("SELECT * FROM article")->fetchAll(PDO::FETCH_ASSOC);
$fournisseurs = $connexion->query("SELECT * FROM fournisseur")->fetchAll(PDO::FETCH_ASSOC);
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
          <a href="../vue/deconexion.php">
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
          <span class="dashboard"> commandes</span>
        </div>
        <div class="search-box"><input type="text" id="searchInput" placeholder="Recherche..." /><i class="bx bx-search"></i></div>
</div>
        <div class="profile-wrapper">
    <div class="profile-box" onclick="toggleMenu()">
    <img 
    src="../public/img/<?= !empty($_SESSION['photo']) 
        ? htmlspecialchars($_SESSION['photo'], ENT_QUOTES, 'UTF-8') 
        : 'mouad.jpg' ?>" 
    alt="Photo utilisateur"
>
        <i class="bx bx-chevron-down"></i>
    </div>

    <div class="profile-menu" id="profileMenu">
    <a onclick="showProfile()"><i class="bx bx-user"></i> Mon profil</a>


        <a href="deconexion.php"><i class="bx bx-log-out"></i> Déconnexion</a>
    </div>
</div>

      </nav>

      

</body>















<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Commandes</title>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>

.sidebar {
    width: 250px;
    transition: all 0.3s ease;
}

.sidebar.active {
    width: 60px; /* réduit la sidebar quand active */
}

body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px 0; }
.btn { padding: 10px 20px; border-radius: 6px; text-decoration:none; margin:5px; display:inline-block; cursor:pointer; }
.btn-green { background:#2ecc71; color:#fff; border:none; }
.btn-red { background:#e74c3c; color:#fff; border:none; }
.form-container { width: 60%; max-width: 600px; margin: 20px auto; padding: 20px; background: #f8f8f8; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
.form-container label { display:block; margin-top:10px; font-weight:bold; }
.form-container input, .form-container select { width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc; box-sizing:border-box; }
.form-container button { margin-top:15px; }
.table-container { width: 90%; max-width: 900px; margin: 30px auto; }
table { width: 110%; border-collapse: separate; border-spacing: 0; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 18px rgba(0,0,0,0.1); }
table th { background: #2980b9; color: #fff; font-weight: bold; padding: 14px; font-size: 15px; text-transform: uppercase; }
table td { padding: 12px; color: #333; font-size: 14px; border-bottom: 1px solid #eee; }
table tr:last-child td { border-bottom: none; }
table tr:hover { background: #f1f9ff; transition: 0.25s; }
.btn-table { padding:6px 12px; border-radius:6px; font-size:13px; cursor:pointer; border:none; color:#fff; display:inline-flex; align-items:center; gap:4px;}
.btn-edit { background: #2ecc71; }
.btn-delete { background: #e74c3c; }
.pagination { text-align:center; margin-top:20px; }
.pagination a { padding:8px 12px; margin:0 3px; border-radius:5px; border:1px solid #3498db; text-decoration:none; color:#3498db; }
.pagination a.active, .pagination a:hover { background:#3498db; color:#fff; }
.hidden { display:none; }
.message-error { width:90%; margin:10px auto; padding:10px; background:#f8d7da; color:#721c24; border:1px solid #f5c6cb; border-radius:5px; }
.message-success { width:90%; margin:10px auto; padding:10px; background:#d4edda; color:#155724; border:1px solid #c3e6cb; border-radius:5px; }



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


/* -------------------------- */
/* FORMULAIRE ET TABLEAU */
/* -------------------------- */
@media screen and (max-width: 1200px) {
    .form-container {
        width: 80%;
        padding: 15px;
    }
    .table-container {
        width: 95%;
    }
}

@media screen and (max-width: 992px) {
    .form-container {
        width: 90%;
        padding: 12px;
    }
    .table-container {
        width: 100%;
        overflow-x: auto; /* يسمح بالتمرير الأفقي */
    }
    .table-container table {
        min-width: 600px; /* يمنع الجدول من الانكماش */
    }
    table th, table td {
        padding: 8px;
        font-size: 13px;
    }
    .btn {
        padding: 8px 15px;
        font-size: 14px;
    }
}

@media screen and (max-width: 768px) {
    body {
        padding: 10px 5px;
    }
    .form-container {
        width: 95%;
        padding: 10px;
    }
    .table-container {
        width: 100%;
        overflow-x: auto; /* تمرير أفقي دائم */
    }
    table th, table td {
        font-size: 12px;
        padding: 6px;
    }
    .btn {
        padding: 6px 12px;
        font-size: 13px;
    }
    .search-box {
        width: 90%;
        margin-top: 10px;
    }
}

/* -------------------------- */
/* SIDEBAR & NAVIGATION */
/* -------------------------- */
@media screen and (max-width: 992px) {
    .sidebar {
        width: 60px;
    }
    .sidebar .links_name,
    .sidebar .logo_name {
        display: none;
    }
    .home-section {
        margin-left: 60px;
    }
    .sidebar-button .dashboard {
        display: none;
    }
}

/* -------------------------- */
/* PROFILE MODAL & MENU */
/* -------------------------- */
@media screen and (max-width: 480px) {
    #profileModal .profile-modal-content {
        width: 90%;
        padding: 15px;
    }
    .profile-menu {
        width: 140px;
    }
}

/* -------------------------- */
/* TABLEAU & SCROLL HORIZONTAL */
/* -------------------------- */
.table-container {
    width: 100%;
    overflow-x: auto; /* يظهر شريط التمرير إذا لزم */
    -webkit-overflow-scrolling: touch; /* تمرير سلس على الموبايل */
}

.table-container table {
    width: 100%;
    min-width: 600px; /* يمنع الجدول من الانكماش */
    border-collapse: collapse;
}

/* Rendre le bouton ajouter plus responsive */
#addBtn {
    width: 90%;
    max-width: 300px;
    margin: 0 auto 20px auto;
}


</style>
<script>
function showForm() {
    document.getElementById("form").classList.remove("hidden");
    document.getElementById("addBtn").classList.add("hidden");
    document.getElementById("table").classList.add("hidden");
}
function hideForm() {
    document.getElementById("form").classList.add("hidden");
    document.getElementById("addBtn").classList.remove("hidden");
    document.getElementById("table").classList.remove("hidden");
}
</script>
</head>
<body>


<br>
<br>
<br>
<br>




<div style="text-align:center;">
    <button id="addBtn" class="btn btn-green" onclick="showForm()">➕ Ajouter une commande</button>
</div>

<?php if(!empty($errorMessage)): ?>
    <div class="message-error"><?= $errorMessage ?></div>
<?php endif; ?>
<?php if(!empty($successMessage)): ?>
    <div class="message-success"><?= $successMessage ?></div>
<?php endif; ?>

<!-- FORMULAIRE -->
<div id="form" class="form-container <?= $editData ? '' : 'hidden' ?>">
    <h2><?= $editData ? "Modifier la commande" : "Ajouter une commande" ?></h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">

        <label>Article</label>
        <select name="id_article" required>
            <option value="">-- Sélectionnez un article --</option>
            <?php foreach($articles as $a): ?>
                <option value="<?= $a['id'] ?>" <?= ($editData && $editData['id_article']==$a['id'])?'selected':'' ?>>
                    <?= htmlspecialchars($a['nom_article']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Fournisseur</label>
        <select name="id_fournisseur" required>
            <option value="">-- Sélectionnez un fournisseur --</option>
            <?php foreach($fournisseurs as $f): ?>
                <option value="<?= $f['id'] ?>" <?= ($editData && $editData['id_fournisseur']==$f['id'])?'selected':'' ?>>
                    <?= htmlspecialchars($f['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Quantité</label>
        <input type="number" name="quantite" required value="<?= $editData['quantite'] ?? '' ?>">

        <label>Prix</label>
        <input type="number" name="prix" required value="<?= $editData['prix'] ?? '' ?>">

        <label>Date commande</label>
        <input type="datetime-local" name="date_commande" required value="<?= isset($editData['date_commande']) ? date('Y-m-d\TH:i', strtotime($editData['date_commande'])) : '' ?>">

        <button class="btn btn-green" type="submit">Valider</button>
        <button class="btn btn-red" type="button" onclick="hideForm()">Annuler</button>
    </form>
</div>

<!-- TABLEAU -->
<div id="table" class="<?= $editData ? 'hidden' : '' ?>">
    <h2 style="text-align:center;">Liste des commandes</h2>
    <div class="table-container">
    <table>
        <tr>
           
            <th>Article</th>
            <th>Fournisseur</th>
            <th>Quantité</th>
            <th>Prix</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        <?php foreach($commandes as $c): ?>
        <tr>
           
            <td><?= htmlspecialchars($c['nom_article']) ?></td>
            <td><?= htmlspecialchars($c['fournisseur_nom']) ?></td>
            <td><?= $c['quantite'] ?></td>
            <td><?= $c['prix'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
            <td>
    <div style="display: flex; gap: 5px; justify-content: center; align-items: center;">

        <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'stock'): ?>
            <!-- Modifier -->
            <button class="btn-table btn-edit"
                onclick="window.location='commande.php?action=edit&id=<?= $c['id'] ?>'">
                <i class='bx bx-edit'></i>
            </button>
        <?php endif; ?>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <!-- Supprimer -->
            <a class="btn-table btn-delete"
               href="commande.php?action=delete&id=<?= $c['id'] ?>"
               onclick="return confirm('Voulez-vous supprimer cet article ?')">
                <i class='bx bx-trash'></i>
            </a>
        <?php endif; ?>

    </div>
</td>


        </tr>
        <?php endforeach; ?>
    </table>
    </div>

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
</script>

<script>
const searchInput = document.getElementById("searchInput");
const tableRows = document.querySelectorAll("#table table tr:not(:first-child)"); // ignorer l'en-tête

searchInput.addEventListener("keyup", function() {
    const filter = this.value.toLowerCase();

    tableRows.forEach(row => {
        // Vérifier toutes les cellules sauf la dernière (Actions)
        const cells = Array.from(row.cells).slice(0, row.cells.length - 1);
        const match = cells.some(cell => cell.textContent.toLowerCase().includes(filter));
        row.style.display = match ? "" : "none"; // afficher ou cacher la ligne
    });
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
