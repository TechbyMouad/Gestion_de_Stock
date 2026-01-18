<?php
session_start(); // بدء الجلسة
include "../model/connexion.php";
include "../model/checkAccess.php";













// ============================
// SUPPRESSION
// ============================
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = intval($_GET['id']);

    // Vérifier si l'utilisateur est utilisé dans une commande
    $stmt = $connexion->prepare("SELECT COUNT(*) FROM commande WHERE id_utilisateur=?");
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo "<script>alert('Impossible de supprimer cet utilisateur car il est utilisé.');</script>";
    } else {
        $req = $connexion->prepare("DELETE FROM utilisateur WHERE id=?");
        $req->execute([$id]);
        header("Location: utilisateur.php");
        exit;
    }
}

// ============================
// RÉCUPÉRATION POUR EDIT
// ============================
$editData = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit') {
    $id = intval($_GET['id']);
    $req = $connexion->prepare("SELECT * FROM utilisateur WHERE id=?");
    $req->execute([$id]);
    $editData = $req->fetch(PDO::FETCH_ASSOC);
}

// ============================
// INSERT / UPDATE
// ============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $role = $_POST['role'];
    $motdepasse = $_POST['motdepasse'] ?? '';

    // Vérifier si email existe déjà
    $stmt = $connexion->prepare("SELECT COUNT(*) FROM utilisateur WHERE email=? AND id<>?");
    $stmt->execute([$email, $_POST['id'] ?? 0]);
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo "<script>alert('Cet email existe déjà !');</script>";
    } else {
        if (!empty($_POST['id'])) {
            // UPDATE
            if (!empty($motdepasse)) {
                $req = $connexion->prepare("
                    UPDATE utilisateur SET 
                        nom=?, email=?, telephone=?, role=?, motdepasse=?
                    WHERE id=? 
                ");
                $req->execute([$nom, $email, $telephone, $role,$motdepasse, $_POST['id']]);
            } else {
                $req = $connexion->prepare("
                    UPDATE utilisateur SET 
                        nom=?, email=?, telephone=?, role=?
                    WHERE id=? 
                ");
                $req->execute([$nom, $email, $telephone, $role,$motdepasse, $_POST['id']]);
            }
        } else {
            // INSERT
            $req = $connexion->prepare("
            INSERT INTO utilisateur (nom, email, telephone, role, motdepasse)
            VALUES (?, ?, ?, ?, ?)
        ");
        $req->execute([$nom, $email, $telephone, $role, $motdepasse]);
        
        }
        header("Location: utilisateur.php");
        exit;
    }
}

// ============================
// PAGINATION
// ============================
$utilisateursParPage = 5;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$debut = ($page - 1) * $utilisateursParPage;

$allUsers = $connexion->query("SELECT * FROM utilisateur ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$totalUsers = count($allUsers);
$pagesTotales = ceil($totalUsers / $utilisateursParPage);

$users = array_slice($allUsers, $debut, $utilisateursParPage);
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
            <span class="links_name">Fournisseur</span>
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
          <span class="dashboard">Utilisateur</span>
        </div>
        
        <div class="search-box">
        <input type="text" id="searchInput" placeholder="Recherche..." onkeyup="rechercherNom()" />
  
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

      <br>
      <br>
      <br>
      <br>
      
      



<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion Utilisateurs</title>
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
<style>
body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px 0; }
.btn { padding:10px 20px; border-radius:6px; text-decoration:none; margin:5px; display:inline-block; cursor:pointer; }
.btn-green { background:#2ecc71; color:#fff; border:none; }
.btn-red { background:#e74c3c; color:#fff; border:none; }
.form-container { width:60%; max-width:600px; margin:20px auto; padding:20px; background:#f8f8f8; border-radius:10px; box-shadow:0 4px 12px rgba(0,0,0,0.2); }
.form-container label { display:block; margin-top:10px; font-weight:bold; }
.form-container input, .form-container select { width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc; }
.table-container { width:90%; max-width:900px; margin:30px auto; }
table { width:100%; border-collapse: separate; border-spacing:0; background:white; border-radius:12px; overflow:hidden; box-shadow:0 6px 18px rgba(0,0,0,0.1); }
table th { background:#2980b9; color:#fff; padding:14px; text-transform:uppercase; }
table td { padding:12px; border-bottom:1px solid #eee; text-align:center; }
table tr:hover { background:#f1f9ff; transition:0.25s; }
.btn-table { padding:6px 12px; border-radius:6px; cursor:pointer; color:#fff; border:none; margin:3px 0; display:flex; align-items:center; justify-content:center; gap:3px; }
.btn-edit { background:#2ecc71; }
.btn-delete { background:#e74c3c;width:fit-content }
.pagination { text-align:center; margin-top:20px; }
.pagination a { padding:8px 12px; border-radius:5px; border:1px solid #3498db; color:#3498db; text-decoration:none; margin:0 3px; }
.pagination a.active, .pagination a:hover { background:#3498db; color:#fff; }
.hidden { display:none; }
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


.sidebar {
    width: 250px;
    transition: all 0.3s ease;
}

.sidebar.active {
    width: 60px; /* réduit la sidebar quand active */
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
function showProfile(id){
    <?php foreach($users as $u): ?>
    if(id == <?= $u['id'] ?>){
        document.getElementById('profile_nom').textContent = "<?= htmlspecialchars($u['nom']) ?>";
        document.getElementById('profile_email').textContent = "<?= htmlspecialchars($u['email']) ?>";
        document.getElementById('profile_telephone').textContent = "<?= htmlspecialchars($u['telephone']) ?>";
        document.getElementById('profile_role').textContent = "<?= htmlspecialchars($u['role']) ?>";
        document.getElementById('profile_motdepasse').textContent = "<?= htmlspecialchars($u['motdepasse']) ?>";
    }
    <?php endforeach; ?>
    document.getElementById("profile").classList.remove("hidden");
    document.getElementById("table").classList.add("hidden");
    document.getElementById("addBtn").classList.add("hidden");
}
function hideProfile(){
    document.getElementById("profile").classList.add("hidden");
    document.getElementById("table").classList.remove("hidden");
    document.getElementById("addBtn").classList.remove("hidden");
}
</script>
</head>
<body>

<div style="text-align:center;">
    <button id="addBtn" class="btn btn-green" onclick="showForm()">➕ Ajouter un utilisateur</button>
</div>

<!-- FORMULAIRE -->
<div id="form" class="form-container <?= $editData ? '' : 'hidden' ?>">
    <h2><?= $editData ? "Modifier l'utilisateur" : "Ajouter un utilisateur" ?></h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
        <label>Nom</label>
        <input type="text" name="nom" required value="<?= $editData['nom'] ?? '' ?>">
        <label>Email</label>
        <input type="email" name="email" required value="<?= $editData['email'] ?? '' ?>">
        <label>Téléphone</label>
        <input type="text" name="telephone" value="<?= $editData['telephone'] ?? '' ?>">
        <label>Rôle</label>
        <select name="role">
            <?php $roles = ["admin","stock","employe"]; foreach($roles as $r){ $sel = ($editData && $editData['role']==$r)?'selected':''; echo "<option value='$r' $sel>$r</option>"; } ?>
        </select>
        <label>Mot de passe</label>
        <input type="password" name="motdepasse">
        <br>
        <button class="btn btn-green" type="submit">Valider</button>
        <button class="btn btn-red" type="button" onclick="hideForm()">Annuler</button>
    </form>
</div>

<!-- TABLE UTILISATEURS -->
<div id="table" class="<?= $editData ? 'hidden' : '' ?>">
<h2 style="text-align:center;">Liste des utilisateurs</h2>
<div class="table-container">
<table>
<tr>
<th>Nom</th><th>Email</th><th>Téléphone</th><th>Rôle</th><th>Password</th><th>Actions</th>
</tr>
<?php foreach($users as $u): ?>
<tr>

<td><?= htmlspecialchars($u['nom']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>
<td><?= htmlspecialchars($u['telephone']) ?></td>
<td><?= htmlspecialchars($u['role']) ?></td>
<td><?= htmlspecialchars($u['motdepasse']) ?></td>
<td>
    <div style="display: flex; gap: 5px; justify-content: center; align-items: center;">
        <button class="btn-table btn-edit" onclick="window.location='utilisateur.php?action=edit&id=<?= $u['id'] ?>'">
            <i class='bx bx-edit'></i> 
        </button>
        <a class="btn-table btn-delete" href="utilisateur.php?action=delete&id=<?= $u['id'] ?>" onclick="return confirm('Supprimer ?')">
            <i class='bx bx-trash'></i> 
        </a>
        <button class="btn-table btn-green" onclick="showProfile(<?= $u['id'] ?>)">
            Profil
        </button>
    </div>
</td>

</tr>
<?php endforeach; ?>
</table>
</div>

<div class="pagination">
<?php if($page>1): ?><a href="?page=<?= $page-1 ?>">&laquo; Précédent</a><?php endif; ?>
<?php for($i=1;$i<=$pagesTotales;$i++): ?>
<a href="?page=<?= $i ?>" class="<?= ($i==$page)?'active':'' ?>"><?= $i ?></a>
<?php endfor; ?>
<?php if($page<$pagesTotales): ?><a href="?page=<?= $page+1 ?>">Suivant &raquo;</a><?php endif; ?>
</div>
</div>

<!-- PROFIL -->
<div id="profile" class="form-container hidden">
<h2>Profil Utilisateur</h2>
<p><strong>Nom :</strong> <span id="profile_nom"></span></p>
<p><strong>Email :</strong> <span id="profile_email"></span></p>
<p><strong>Téléphone :</strong> <span id="profile_telephone"></span></p>
<p><strong>Rôle :</strong> <span id="profile_role"></span></p>
<p><strong>Password :</strong> <span id="profile_motdepasse"></span></p>
<br>
<button class="btn btn-red" type="button" onclick="hideProfile()">Fermer</button>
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




function showProfile() {
    document.getElementById("profileModal").classList.remove("hidden");
}

function closeProfile() {
    document.getElementById("profileModal").classList.add("hidden");
}

</script>
<script>


function rechercherNom() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let rows = document.querySelectorAll("#table table tr:not(:first-child)");

    rows.forEach(row => {
        let nom = row.cells[0].textContent.toLowerCase(); // ✅ colonne Nom

        row.style.display = nom.includes(input) ? "" : "none";
    });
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
