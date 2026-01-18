<?php
session_start();
include "../model/connexion.php";
include "../model/checkAccess.php";
include "../model/articleController.php"; // contient verifierDates()

// ============================
// SUPPRESSION D’ARTICLE (GET)
// ============================
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { header("Location: article.php"); exit; }

    $stmt = $connexion->prepare("SELECT COUNT(*) FROM commande WHERE id_article = ?");
    $stmt->execute([$id]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['error'] = "Impossible de supprimer cet article car il est utilisé dans une commande";
        header("Location: article.php"); exit;
    }

    $req = $connexion->prepare("DELETE FROM article WHERE id = ?");
    $req->execute([$id]);
    $_SESSION['success'] = "Article supprimé avec succès";
    header("Location: article.php"); exit;
}

// ============================
// ÉDITION D’ARTICLE (GET)
// ============================
if (isset($_GET['action']) && $_GET['action'] === 'edit') {
    $id = intval($_GET['id'] ?? 0);
    if (!$id) { header("Location: article.php"); exit; }

    $req = $connexion->prepare("SELECT * FROM article WHERE id = ?");
    $req->execute([$id]);
    $editData = $req->fetch(PDO::FETCH_ASSOC);
    if (!$editData) {
        $_SESSION['error'] = "Article introuvable";
        header("Location: article.php"); exit;
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultat = verifierDates($_POST['date_fabrication'], $_POST['date_expiration']);
    if (!$resultat['valide']) {
        $_SESSION['error'] = $resultat['message'];
        header("Location: article.php"); exit;
    }

// ============================
// INSERT / UPDATE (POST)
// ============================


    if (!empty($_POST['id'])) {
        $req = $connexion->prepare("
            UPDATE article SET 
                nom_article=?, categorie=?, quantite=?, prix_unitaire=?, date_fabrication=?, date_expiration=?
            WHERE id=?
        ");
        $req->execute([
            $_POST['nom_article'],
            $_POST['categorie'],
            $_POST['quantite'],
            $_POST['prix_unitaire'],
            $_POST['date_fabrication'],
            $_POST['date_expiration'],
            $_POST['id']
        ]);
        $_SESSION['success'] = "Article modifié avec succès";
    } else {
        $req = $connexion->prepare("
            INSERT INTO article (nom_article, categorie, quantite, prix_unitaire, date_fabrication, date_expiration)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $req->execute([
            $_POST['nom_article'],
            $_POST['categorie'],
            $_POST['quantite'],
            $_POST['prix_unitaire'],
            $_POST['date_fabrication'],
            $_POST['date_expiration'],
        ]);
        $_SESSION['success'] = "Article ajouté avec succès";
    }

    header("Location: article.php"); exit;
}




 


// ============================
// PAGINATION
// ============================
$articlesParPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$debut = ($page - 1) * $articlesParPage;

$allArticles = $connexion->query("SELECT * FROM article ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$totalArticles = count($allArticles);
$pagesTotales = ceil($totalArticles / $articlesParPage);

// Articles pour la page courante
$articles = array_slice($allArticles, $debut, $articlesParPage);
?>

<!DOCTYPE html>
<html lang="fr" dir="ltr"> 
<head>
<meta charset="UTF-8" />
<title>Gestion Articles</title>
<link rel="stylesheet" href="../public/css/style.css" />
<link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<style>
/* ============================ */
/* STYLE ARTICLE ET PROFIL MODAL */
/* ============================ */
body {
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    margin:0; padding:0;
}

/* BOUTON AJOUTER */
.btn { padding: 10px 20px; border-radius: 6px; text-decoration:none; margin:5px; display:inline-block; cursor:pointer; }
.btn-green { background:#2ecc71; color:#fff; border:none; }
.btn-red { background:#e74c3c; color:#fff; border:none; }

/* FORMULAIRE */
.form-container {
    width: 60%; max-width: 600px; margin: 20px auto;
    padding: 20px; background: #f8f8f8; border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2); margin-top:12px;
}
.form-container label { display:block; margin-top:10px; font-weight:bold; }
.form-container input, .form-container select { width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc; box-sizing:border-box; }
.form-container button { margin-top:15px; }

/* TABLEAU MODERNE */
.table-container { width: 90%; max-width: 900px; margin: 30px auto; }
table { width: 110%; border-collapse: separate; border-spacing: 0; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 6px 18px rgba(0,0,0,0.1); }
table th { background: #2980b9; color: #fff; font-weight: bold; padding: 14px; font-size: 15px; letter-spacing: 0.5px; text-transform: uppercase; }
table td { padding: 12px; color: #333; font-size: 14px; border-bottom: 1px solid #eee; text-align: center; }
table tr:last-child td { border-bottom: none; }
table tr:hover { background: #f1f9ff; transition: 0.25s; }
.btn-table { padding: 6px 12px; border-radius: 6px; font-size: 13px; cursor: pointer; border: none; color: #fff; display:flex; align-items:center; justify-content:center; gap:5px; }
.btn-edit { background: #2ecc71; width:fit-content; }
.btn-delete { background: #e74c3c; width:fit-content; }

/* PAGINATION */
.pagination { text-align:center; margin-top:20px; }
.pagination a { padding:8px 12px; margin:0 3px; border-radius:5px; border:1px solid #3498db; text-decoration:none; color:#3498db; }
.pagination a.active, .pagination a:hover { background:#3498db; color:#fff; }

/* MASQUER FORMULAIRE */
.hidden { display:none; }

/* PROFIL */
.profile-wrapper { position: relative; }
.profile-box { display: flex; align-items: center; gap: 10px; cursor: pointer; }
.profile-box img { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid #3498db; }
.profile-box i { font-size: 18px; color: #555; }
/* MENU DÉROULANT */
.profile-menu { position: absolute; top: 55px; right: 0; width: 170px; background: white; border-radius: 10px; box-shadow: 0 8px 25px rgba(0,0,0,0.15); display: none; flex-direction: column; overflow: hidden; z-index: 1000; }
.profile-menu a { padding: 12px 15px; text-decoration: none; color: #333; display: flex; align-items: center; gap: 10px; transition: 0.25s; }
.profile-menu a:hover { background: #3498db; color: white; }

/* SEARCH BOX */
.search-box { position: relative; width: 260px; height: 42px; background: #ffffff; border-radius: 25px; display: flex; align-items: center; padding: 0 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: 0.3s ease; }
.search-box:hover { box-shadow: 0 6px 18px rgba(0,0,0,0.2); }
.search-box input { width: 100%; border: none; outline: none; font-size: 14px; padding-left: 10px; background: transparent; color: #333; }
.search-box input::placeholder { color: #999; }
.search-box i { font-size: 20px; color: #3498db; cursor: pointer; transition: 0.3s; }
.search-box:focus-within { border: 2px solid #3498db; box-shadow: 0 0 0 4px rgba(52,152,219,0.2); }

/* MODAL PROFIL */
#profileModal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); justify-content:center; align-items:center; z-index:9999; }
#profileModal > div { background:white; padding:20px; border-radius:12px; width:300px; text-align:left; position:relative; }
#profileModal button { margin-top:10px; padding:8px 15px; border:none; border-radius:6px; background:#e74c3c; color:white; cursor:pointer; }

.sidebar {
    width: 250px;
    transition: all 0.3s ease;
}

.sidebar.active {
    width: 60px; /* réduit la sidebar quand active */
}



/* ============================ */
/* SIDEBAR RESPONSIVE */
/* ============================ */
@media screen and (max-width: 992px) {
    .sidebar {
        width: 70px; /* réduit la sidebar */
    }
    .sidebar .links_name {
        display: none; /* cacher le texte */
    }
    .sidebar .logo_name {
        display: none;
    }
    .home-section {
        left: 70px; /* espace pour sidebar réduite */
    }
    .sidebar.active {
        width: 250px;
    }
}




@media screen and (max-width: 768px) {
    .form-container {
        width: 90%;
        padding: 15px;
    }
    .form-container input,
    .form-container select {
        padding: 8px;
        font-size: 14px;
    }
    .form-container button {
        width: 100%;
        padding: 10px;
        margin-top: 10px;
    }
}


@media screen and (max-width: 768px) {
    .table-container table {
        width: 100%;
        font-size: 12px;
    }
    .table-container table th,
    .table-container table td {
        padding: 8px;
    }
    .btn-table {
        padding: 4px 8px;
        font-size: 12px;
    }
    table { 
        display: block; 
        overflow-x: auto; /* permet le scroll horizontal */
        white-space: nowrap;
    }
}



@media screen and (max-width: 768px) {
    nav .search-box {
        width: 150px; /* réduit la barre de recherche */
    }
    nav .sidebar-button span.dashboard {
        display: none; /* cacher le texte dashboard */
    }
}


@media screen and (max-width: 480px) {
    #profileModal > div {
        width: 90%;
        padding: 15px;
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
        <li><a href="../vue/Fournisseur.php"><i class="bx bx-list-ul"></i><span class="links_name">fournisseurs</span></a></li>
        <li><a href="../vue/stock.php"><i class="bx bx-coin-stack"></i><span class="links_name">Stock</span></a></li>
        <li><a href="../vue/toutes_commandes.php"><i class="bx bx-book-alt"></i><span class="links_name">Tout les commmandes</span></a></li>
        <li><a href="../vue/utilisateur.php"><i class="bx bx-user"></i><span class="links_name">Utilisateur</span></a></li>
        <li class="log_out"><a href="../vue/deconexion.php"><i class="bx bx-log-out"></i><span class="links_name">Déconnexion</span></a></li>
    </ul>
</div>

<section  class="home-section">
<nav>
    <div class="sidebar-button"><i class="bx bx-menu sidebarBtn"></i><span class="dashboard">Article</span></div>
    <div class="search-box"><input type="text" id="searchInput" placeholder="Recherche..." /><i class="bx bx-search"></i></div>

    <div class="profile-wrapper">
        <div class="profile-box" onclick="toggleMenu()">
        <img src="../public/img/<?= isset($_SESSION['photo']) && !empty($_SESSION['photo']) ? htmlspecialchars($_SESSION['photo']) : 'mouad.jpg' ?>" alt="Photo utilisateur">
            <i class="bx bx-chevron-down"></i>
        </div>
        <div class="profile-menu" id="profileMenu">
            <a href="javascript:void(0)" onclick="showProfile()"><i class="bx bx-user"></i> Mon profil</a>
            <a href="deconexion.php"><i class="bx bx-log-out"></i> Déconnexion</a>
        </div>
    </div>
</nav>

<BR><BR><BR><BR>
<div style="text-align:center;">
    <button id="addBtn" class="btn btn-green" onclick="showForm()">➕ Ajouter un article</button>
</div>

<!-- FORMULAIRE -->
<div id="form" class="form-container <?= $editData ? '' : 'hidden' ?>">
    <form method="POST">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
        <label>Nom article</label>
        <input type="text" name="nom_article" required value="<?= $editData['nom_article'] ?? '' ?>">
        <label>Catégorie</label>
        <select name="categorie" required>
            <?php
            $categories = ["Ordinateur","Imprimante","Accessoire"];
            foreach ($categories as $cat) {
                $selected = ($editData && $editData['categorie']==$cat) ? "selected" : "";
                echo "<option value='$cat' $selected>$cat</option>";
            }
            ?>
        </select>
        <label>Quantité</label>
        <input type="number" name="quantite" required value="<?= $editData['quantite'] ?? '' ?>">
        <label>Prix unitaire</label>
        <input type="number" name="prix_unitaire" required value="<?= $editData['prix_unitaire'] ?? '' ?>">
        <label>Date fabrication</label>
        <input type="datetime-local" name="date_expiration"
               value="<?= isset($editData) ? date('Y-m-d\TH:i', strtotime($editData['date_fabrication'])) : '' ?>" required>
        <label>Date expiration</label>
        <input type="datetime-local" name="date_fabrication"
               value="<?= isset($editData) ? date('Y-m-d\TH:i', strtotime($editData['date_expiration'])) : '' ?>" required>
        <br>
        <button class="btn btn-green" type="submit">Valider</button>
        <button class="btn btn-red" type="button" onclick="hideForm()">Annuler</button>
    </form>
</div>





<?php if (isset($_SESSION['error'])): ?>
<script>alert("<?= $_SESSION['error'] ?>");</script>
<?php unset($_SESSION['error']); endif; ?>

<?php if (isset($_SESSION['success'])): ?>
<script>alert("<?= $_SESSION['success'] ?>");</script>
<?php unset($_SESSION['success']); endif; ?>


<!-- TABLEAU -->
<div id="table" class="<?= $editData ? 'hidden' : '' ?>">
    <h2 style="text-align:center;">Liste des articles</h2>
    <div class="table-container">
    <table>
        <tr>
           <th>Nom article</th><th>Catégorie</th><th>Quantité</th>
            <th>Prix</th><th>Fabrication</th><th>Expiration</th><th>Actions</th>
        </tr>
        <?php foreach($articles as $a): ?>

            
        <tr>
            <td><?= htmlspecialchars($a['nom_article']) ?></td>
            <td><?= htmlspecialchars($a['categorie']) ?></td>
            <td><?= $a['quantite'] ?></td>
            <td><?= $a['prix_unitaire'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($a['date_fabrication'])) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($a['date_expiration'])) ?></td>

            <td>
    <div style="display: flex; gap: 5px; justify-content: center; align-items: center;">

        <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'stock'): ?>
            <!-- Modifier -->
            <button class="btn-table btn-edit"
                onclick="window.location='article.php?action=edit&id=<?= $a['id'] ?>'">
                <i class='bx bx-edit'></i>
            </button>
        <?php endif; ?>

        <?php if ($_SESSION['role'] === 'admin'): ?>
            <!-- Supprimer -->
            <a class="btn-table btn-delete"
               href="article.php?action=delete&id=<?= $a['id'] ?>"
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
</div>

<!-- MODAL PROFIL -->
<div id="profileModal">
<div>
    <h3>Profil Utilisateur</h3>
    <br>
    <p><strong>Nom :</strong> <?= isset($_SESSION['nom']) ? htmlspecialchars($_SESSION['nom']) : '' ?></p>
    <br>
    <p><strong>Email :</strong> <?= isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '' ?></p>
    <br>
    <p><strong>Téléphone :</strong> <?= isset($_SESSION['telephone']) && !empty($_SESSION['telephone']) ? htmlspecialchars($_SESSION['telephone']) : 'Non défini' ?></p>
    <br>
    <p><strong>Rôle :</strong> <?= isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : '' ?></p>
    <br>
    <p><strong>Password :</strong> ********</p>
    <br>
    <button onclick="closeProfile()">Fermer</button>
</div>


</div>

<script>
// FORMULAIRE AJOUT/MODIF
function showForm() { document.getElementById("form").classList.remove("hidden"); document.getElementById("addBtn").classList.add("hidden"); document.getElementById("table").classList.add("hidden"); }
function hideForm() { document.getElementById("form").classList.add("hidden"); document.getElementById("addBtn").classList.remove("hidden"); document.getElementById("table").classList.remove("hidden"); }

// MENU PROFIL
function toggleMenu() { const menu = document.getElementById("profileMenu"); menu.style.display = menu.style.display === "block" ? "none" : "block"; }
document.addEventListener("click", function(e) { if (!e.target.closest(".profile-wrapper")) { document.getElementById("profileMenu").style.display = "none"; } });

// MODAL PROFIL
function showProfile(){ document.getElementById("profileModal").style.display = "flex"; }
function closeProfile(){ document.getElementById("profileModal").style.display = "none"; }




const sidebar = document.querySelector(".sidebar");
const sidebarBtn = document.querySelector(".sidebarBtn");

sidebarBtn.addEventListener("click", () => {
    sidebar.classList.toggle("active"); // ajoute/enlève la classe active
});

</script>


<script>
// RECHERCHE PAR NOM D’ARTICLE
const searchInput = document.getElementById("searchInput");
const tableRows = document.querySelectorAll("#table table tr:not(:first-child)");

searchInput.addEventListener("keyup", function () {
    const filter = this.value.toLowerCase();

    tableRows.forEach(row => {
        const nomArticleCell = row.cells[0]; // ✅ colonne Nom article
        const nomArticle = nomArticleCell.textContent.toLowerCase();

        if (nomArticle.includes(filter)) {
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>








</body>
</html>
