 <?php
session_start();
include "../model/connexion.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST['email'];
    $motdepasse = $_POST['motdepasse'];

    $stmt = $connexion->prepare(
        "SELECT * FROM utilisateur WHERE email = ? AND motdepasse = ?"
    );
    $stmt->execute([$email, $motdepasse]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['photo'] = $user['photo'] ?? "mouad.jpg"; // facultatif
        $_SESSION['telephone'] = $user['telephone']; // doit exister dans la table
        $_SESSION['motdepasse'] = $user['motdepasse']; // si tu veux vraiment stocker le mot de passe (pas recommandé)




        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', Arial, sans-serif;
}

body {
    background: linear-gradient(135deg, #1d2671, #c33764);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0;
}

/* BOX LOGIN */
.login-box {
    background: #ffffff;
    width: 360px;
    padding: 35px 30px;
    border-radius: 14px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
    animation: fadeIn 0.8s ease-in-out;
}

/* TITRE */
.login-box h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
}

/* INPUT */
.login-box input {
    width: 100%;
    padding: 12px 14px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ddd;
    outline: none;
    font-size: 14px;
    transition: 0.3s;
}

.login-box input:focus {
    border-color: #007BFF;
    box-shadow: 0 0 0 2px rgba(0,123,255,0.15);
}

/* BOUTON */
.login-box button {
    width: 100%;
    padding: 12px;
    background: #007BFF;
    border: none;
    border-radius: 8px;
    color: white;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-box button:hover {
    background: #0056b3;
    transform: translateY(-1px);
}

/* ERREUR */
.error {
    background: #ffe6e6;
    color: #c0392b;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    text-align: center;
    font-size: 14px;
}

/* ANIMATION */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

</head>




<body>

<div class="login-box">
    <h2>Connexion</h2>

    <?php if ($message): ?>
        <p class="error"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST" onsubmit="startLoading()">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="motdepasse" placeholder="Mot de passe" required>

    <button type="submit" id="loginBtn">Se connecter</button>

    <div class="loading" id="loading">
        <div class="spinner"></div>
       
    </div>
</form>

</div>


<script>
function startLoading() {
    document.getElementById("loginBtn").disabled = true;
    document.getElementById("loginBtn").innerText = "Connexion...";
    document.getElementById("loading").style.display = "block";
}
</script>


</body>
</html>
