<?php
include "../model/connexion.php";
session_start();
include "../model/checkAccess.php";



if (isset($_GET['action']) && $_GET['action'] === 'delete') {
  $id = intval($_GET['id']);

  try {
      $req = $connexion->prepare("DELETE FROM fournisseur WHERE id=?");
      $req->execute([$id]);
      header("Location: fournisseur.php?msg=deleted");
      exit;
  } catch (PDOException $e) {
      // Vérifier si c'est une violation de contrainte FK
      if ($e->getCode() == 23000) {
          $msg = "Impossible de supprimer ce fournisseur : il est utilisé dans une commande.";
      } else {
          $msg = "Erreur lors de la suppression : " . $e->getMessage();
      }
  }
}





// ============================
// RÉCUPÉRATION FOURNISSEUR POUR EDIT
// ============================
$editData = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit') {
    $id = intval($_GET['id']);
    $req = $connexion->prepare("SELECT * FROM fournisseur WHERE id=?");
    $req->execute([$id]);
    $editData = $req->fetch(PDO::FETCH_ASSOC);
}

// ============================
// INSERT / UPDATE
// ============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $adress = $_POST['adress'] ?? '';

    if (!empty($_POST['id'])) {
        // UPDATE
        $req = $connexion->prepare("
            UPDATE fournisseur SET 
                nom=?, email=?, telephone=?, adress=?
            WHERE id=?
        ");
        $req->execute([$nom, $email, $telephone, $adress, $_POST['id']]);
    } else {
        // INSERT
        $req = $connexion->prepare("
            INSERT INTO fournisseur (nom, email, telephone, adress)
            VALUES (?, ?, ?, ?)
        ");
        $req->execute([$nom, $email, $telephone, $adress]);
    }
    header("Location: fournisseur.php");
    exit;
}

$req = $connexion->prepare("DELETE FROM fournisseur WHERE id=?");






// ============================
// PAGINATION
// ============================
$fournisseursParPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? intval($_GET['page']) : 1;
$debut = ($page - 1) * $fournisseursParPage;

$allFournisseurs = $connexion->query("SELECT * FROM fournisseur ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$totalFournisseurs = count($allFournisseurs);
$pagesTotales = ceil($totalFournisseurs / $fournisseursParPage);
$fournisseurs = array_slice($allFournisseurs, $debut, $fournisseursParPage);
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
          <span class="dashboard">fournisseurs</span>
        </div>
       
        <div class="search-box">
          <input type="text" placeholder="Recherche..." />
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
      </nav>

      <style>

.sidebar {
    width: 250px;
    transition: all 0.3s ease;
}

.sidebar.active {
    width: 60px; /* réduit la sidebar quand active */
}
  

      /* -------------------------- */
/* GENERAL */
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 20px;
}

.btn {
    padding: 10px 20px;
    border-radius: 6px;
    cursor: pointer;
    border: none;
    font-size: 14px;
}

.btn-green {
    background-color: #2ecc71;
    color: white;
}

.btn-red {
    background-color: #e74c3c;
    color: white;
}

/* -------------------------- */
/* FORMULAIRE ET TABLEAU */
.form-container {
    width: 60%;
    max-width: 600px;
    margin: 20px auto;
    padding: 20px;
    background: #f8f8f8;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.form-container label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
}

.form-container input, .form-container select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

.table-container {
    width: 90%;
    max-width: 900px;
    margin: 30px auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed; /* يجعل الأعمدة تتناسب مع حجم الجدول */
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}

table th {
    background: #2980b9;
    color: #fff;
    padding: 14px;
    text-transform: uppercase;
}

table td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    text-align: center;
    overflow: hidden;
    text-overflow: ellipsis; /* اختصار النص الطويل */
    white-space: nowrap;
}

table tr:hover {
    background: #f1f9ff;
    transition: 0.25s;
}

/* -------------------------- */
/* PROFILE BOX */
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

/* -------------------------- */
/* SEARCH BOX */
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

.search-box input {
    width: 100%;
    border: none;
    outline: none;
    font-size: 14px;
    padding-left: 10px;
    background: transparent;
    color: #333;
}

.search-box input::placeholder {
    color: #999;
}

.search-box i {
    font-size: 20px;
    color: #3498db;
    cursor: pointer;
    transition: 0.3s;
}

.search-box:focus-within {
    border: 2px solid #3498db;
    box-shadow: 0 0 0 4px rgba(52,152,219,0.2);
}

/* -------------------------- */
/* RESPONSIVE MEDIA QUERIES */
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

    table th, table td {
        padding: 8px;
        font-size: 13px;
    }

    .btn {
        padding: 8px 15px;
        font-size: 14px;
    }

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

@media screen and (max-width: 768px) {
    body {
        padding: 10px 5px;
    }
    .form-container {
        width: 95%;
        padding: 10px;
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

@media screen and (max-width: 480px) {
    #profileModal .profile-modal-content {
        width: 90%;
        padding: 15px;
    }

    .profile-menu {
        width: 140px;
    }
}

/* Rendre le bouton ajouter plus responsive */
#addBtn {
    width: 90%;
    max-width: 300px;
    margin: 0 auto 20px auto;
}
</style>
     







    


</body>




















<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Fournisseurs</title>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px 0; }

.btn { padding: 10px 20px; border-radius: 6px; margin:5px; cursor:pointer; text-decoration:none; display:inline-block; }
.btn-green { background:#2ecc71; color:#fff; border:none; }
.btn-red { background:#e74c3c; color:#fff; border:none; }

.form-container { width: 60%; max-width: 600px; margin: 20px auto; padding: 20px; background: #f8f8f8; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); }
.form-container label { display:block; margin-top:10px; font-weight:bold; }
.form-container input { width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc; box-sizing:border-box; }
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
    <button id="addBtn" class="btn btn-green" onclick="showForm()">➕ Ajouter un fournisseur</button>
</div>

<!-- FORMULAIRE -->
<div id="form" class="form-container <?= $editData ? '' : 'hidden' ?>">
    <h2><?= $editData ? "Modifier le fournisseur" : "Ajouter un fournisseur" ?></h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
        <label>Nom</label>
        <input type="text" name="nom" required value="<?= $editData['nom'] ?? '' ?>">
        <label>Email</label>
        <input type="email" name="email" required value="<?= $editData['email'] ?? '' ?>">
        <label>Téléphone</label>
        <input type="text" name="telephone" required value="<?= $editData['telephone'] ?? '' ?>">
        <label>Adresse</label>
        <input type="text" name="adress" required value="<?= $editData['adress'] ?? '' ?>">
        <button class="btn btn-green" type="submit">Valider</button>
        <button class="btn btn-red" type="button" onclick="hideForm()">Annuler</button>
    </form>
</div>

<!-- TABLEAU -->
<div id="table" class="<?= $editData ? 'hidden' : '' ?>">
    <h2 style="text-align:center;">Liste des fournisseurs</h2>
    <div class="table-container">
    <table>
        <tr>
            
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Adresse</th>
            <th>Actions</th>
        </tr>
        <?php foreach($fournisseurs as $f): ?>
        <tr>
           
            <td><?= htmlspecialchars($f['nom']) ?></td>
            <td><?= htmlspecialchars($f['email']) ?></td>
            <td><?= htmlspecialchars($f['telephone']) ?></td>
            <td><?= htmlspecialchars($f['adress']) ?></td>
            <td>
                <button class="btn-table btn-edit" onclick="window.location='fournisseur.php?action=edit&id=<?= $f['id'] ?>'; showForm();">
                    <i class='bx bx-edit-alt'></i> 




                    </button>
    <button class="btn-table btn-delete" onclick="if(confirm('Voulez-vous supprimer ce fournisseur ?')) window.location='fournisseur.php?action=delete&id=<?= $f['id'] ?>'">
        <i class='bx bx-trash'></i>
    </button>
</td>
                </button>




               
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



<script>
// INPUT DE RECHERCHE
const searchInput = document.querySelector(".search-box input");

// LIGNES DU TABLEAU (sans l'entête)
const tableRows = document.querySelectorAll("#table table tr:not(:first-child)");

searchInput.addEventListener("keyup", function () {
    const filter = this.value.toLowerCase();

    tableRows.forEach(row => {
        const nameCell = row.cells[0]; // ✅ colonne Nom
        const nom = nameCell.textContent.toLowerCase();

        row.style.display = nom.includes(filter) ? "" : "none";
    });
});
</script>

</body>
</html>
