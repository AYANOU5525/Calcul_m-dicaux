<?php
session_start();
require 'DB.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
if (!isset($_GET['id'])) {
    header('Location: Historique-IMC.php');
    exit();
}
$userId = $_SESSION['user_id'];
$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM imc_results WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $userId]);
$row = $stmt->fetch();
if (!$row) {
    header('Location: Historique-IMC.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $poids = floatval($_POST['poids']);
    $taille = floatval($_POST['taille']);
    $commentaire = $_POST['commentaire'];
    $imc = $poids / (($taille / 100) * ($taille / 100));
    require_once 'IMC.php';
    $interpretationData = getImcCategory($imc);
    $interpretation = $interpretationData[0];
    $stmt = $pdo->prepare("UPDATE imc_results SET poids=?, taille=?, imc=?, commentaire=?, interpretation=? WHERE id=? AND user_id=?");
    $stmt->execute([$poids, $taille, $imc, $commentaire, $interpretation, $id, $userId]);
    header('Location: Historique-IMC.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Résultat IMC</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>body{font-family:'Poppins',sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#333;min-height:100vh;padding:40px 0;} .box{background:rgba(255,255,255,0.97);border-radius:16px;box-shadow:0 15px 35px rgba(0,0,0,0.13);padding:40px;max-width:400px;margin:40px auto;} h2{color:#333;margin-bottom:20px;font-weight:600;} label{font-weight:500;} input,textarea{width:100%;padding:12px;border:none;background:#f5f5f5;border-radius:8px;font-size:15px;color:#333;margin-bottom:18px;} .btn{background:linear-gradient(to right,#667eea,#764ba2);color:#fff;border:none;padding:12px 25px;border-radius:8px;cursor:pointer;font-size:16px;font-weight:500;transition:all 0.3s;box-shadow:0 4px 15px rgba(102,126,234,0.4);text-decoration:none;} .btn:hover{transform:translateY(-3px);box-shadow:0 7px 20px rgba(102,126,234,0.6);} .back-link{display:block;margin-top:20px;text-align:center;color:#667eea;text-decoration:none;font-weight:500;} .back-link:hover{color:#764ba2;text-decoration:underline;} </style>
</head>
<body>
    <div class="box">
        <h2>Modifier Résultat IMC</h2>
        <form method="POST">
            <label for="poids">Poids (kg)</label>
            <input type="number" id="poids" name="poids" step="0.1" min="20" max="300" required value="<?= htmlspecialchars($row['poids']) ?>">
            <label for="taille">Taille (cm)</label>
            <input type="number" id="taille" name="taille" step="1" min="100" max="250" required value="<?= htmlspecialchars($row['taille']) ?>">
            <label for="commentaire">Commentaire</label>
            <textarea id="commentaire" name="commentaire" rows="2"><?= htmlspecialchars($row['commentaire']) ?></textarea>
            <button type="submit" class="btn">Enregistrer</button>
        </form>
        <a href="Historique-IMC.php" class="back-link">Retour à l'historique</a>
    </div>
</body>
</html> 