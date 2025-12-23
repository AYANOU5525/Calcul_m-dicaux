<?php
session_start();
require 'db.php';
header('Content-Type: text/html; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = null;
$success = null;

// Récupérer le profil existant
$stmt = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $age = intval($_POST['age']);
    $sex = $_POST['sex'];
    $country = trim($_POST['country']);
    $photo = trim($_POST['photo']);

    if (!$full_name || !$username || !$email || !$age || !$sex || !$country) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } else {
        $stmt = $pdo->prepare("UPDATE profiles SET full_name=?, username=?, age=?, sex=?, country=?, email=?, photo=? WHERE user_id=?");
        $stmt->execute([$full_name, $username, $age, $sex, $country, $email, $photo, $user_id]);
        $success = "Profil mis à jour avec succès.";
        // Rafraîchir les données
        $stmt = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $profile = $stmt->fetch();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier mon profil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', 'Comic Sans MS', cursive, sans-serif;
            background: linear-gradient(270deg, #ff6ec4, #7873f5, #42e695, #ff6ec4);
            background-size: 800% 800%;
            animation: gradientFlow 12s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }
        @keyframes gradientFlow {
            0% {background-position:0% 50%}
            50% {background-position:100% 50%}
            100% {background-position:0% 50%}
        }
        .edit-bg {
            position: absolute;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background: url('data:image/svg+xml;utf8,<svg width="1440" height="320" viewBox="0 0 1440 320" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="%23fff" fill-opacity="0.18" d="M0,160L60,170.7C120,181,240,203,360,197.3C480,192,600,160,720,133.3C840,107,960,85,1080,101.3C1200,117,1320,171,1380,197.3L1440,224L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path></svg>') repeat-x;
            opacity: 0.22;
            z-index: 0;
            filter: blur(2px) brightness(1.2);
        }
        .edit-card {
            background: rgba(255,255,255,0.55);
            backdrop-filter: blur(18px) saturate(180%);
            border-radius: 48px 12px 48px 12px;
            box-shadow: 0 0 60px 0 #ff6ec4cc, 0 0 24px #42e69599, 0 2px 12px #7873f5cc;
            padding: 64px 38px 44px 38px;
            max-width: 480px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            text-align: center;
            animation: fadeInUp 1.2s cubic-bezier(.23,1.01,.32,1) both;
        }
        h2 {
            color: #fff;
            font-size: 2.5rem;
            font-weight: 900;
            margin-bottom: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 18px;
            letter-spacing: 2px;
            text-shadow: 0 4px 24px #ff6ec4, 0 2px 8px #42e695;
            font-family: 'Poppins', 'Comic Sans MS', cursive, sans-serif;
            text-transform: uppercase;
        }
        h2 .icon-user {
            display: inline-block;
            vertical-align: middle;
            font-size: 2.2rem;
            animation: wiggle 2.5s infinite;
        }
        @keyframes wiggle {
            0%,100% { transform: rotate(-8deg); }
            20% { transform: rotate(8deg); }
            40% { transform: rotate(-8deg); }
            60% { transform: rotate(8deg); }
            80% { transform: rotate(-8deg); }
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 28px;
        }
        label {
            text-align: left;
            font-weight: 900;
            color: #ff6ec4;
            margin-bottom: 8px;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            font-size: 1.08rem;
            font-family: 'Poppins', 'Comic Sans MS', cursive, sans-serif;
        }
        input, select {
            width: 100%;
            padding: 18px;
            border: 2.5px solid #ff6ec4;
            background: rgba(255,255,255,0.85);
            border-radius: 18px;
            font-size: 1.18rem;
            color: #222;
            font-family: 'Poppins', 'Comic Sans MS', cursive, sans-serif;
            box-shadow: 0 2px 16px #ff6ec4aa, 0 1.5px 8px #42e69599;
            transition: box-shadow 0.2s, border 0.2s, background 0.2s;
        }
        input:focus, select:focus {
            outline: none;
            border: 2.5px solid #42e695;
            box-shadow: 0 0 32px #42e695cc, 0 0 12px #ff6ec4cc;
            background: #fff;
        }
        .form-actions {
            display: flex;
            justify-content: center;
            gap: 28px;
            margin-top: 22px;
        }
        .btn-pro {
            background: linear-gradient(90deg, #ff6ec4 0%, #42e695 50%, #7873f5 100%);
            color: #fff;
            border: none;
            padding: 18px 48px;
            border-radius: 18px;
            font-size: 1.25rem;
            font-weight: 900;
            letter-spacing: 1.2px;
            box-shadow: 0 0 32px #ff6ec4cc, 0 0 12px #42e695cc;
            text-decoration: none;
            transition: box-shadow 0.2s, transform 0.2s, filter 0.2s;
            cursor: pointer;
            animation: pulse 2.2s infinite;
        }
        .btn-pro:hover {
            box-shadow: 0 0 64px #42e695cc, 0 0 24px #ff6ec4cc;
            transform: scale(1.12) rotate(-2deg);
            filter: brightness(1.15) saturate(1.3);
        }
        .btn-cancel {
            background: linear-gradient(90deg, #7873f5 0%, #ff6ec4 100%);
            color: #fff;
            box-shadow: 0 0 18px #7873f5cc;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 32px #ff6ec4cc, 0 0 12px #42e695cc; }
            50% { box-shadow: 0 0 64px #42e695cc, 0 0 24px #ff6ec4cc; }
            100% { box-shadow: 0 0 32px #ff6ec4cc, 0 0 12px #42e695cc; }
        }
        .msg {
            margin-bottom: 28px;
            padding: 18px;
            border-radius: 14px;
            font-size: 1.18rem;
            font-weight: 700;
            letter-spacing: 1px;
            background: linear-gradient(90deg, #ff6ec4 0%, #42e695 100%);
            color: #fff;
            box-shadow: 0 0 18px #ff6ec4cc;
        }
        .msg-error {
            background: linear-gradient(90deg, #ff6ec4 0%, #ffb347 100%);
            color: #fff;
        }
        .msg-success {
            background: linear-gradient(90deg, #42e695 0%, #ff6ec4 100%);
            color: #fff;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(80px) scale(0.95);}
            to { opacity: 1; transform: translateY(0) scale(1);}
        }
        @media (max-width: 600px) {
            .edit-card { padding: 18px 2vw 12px 2vw; }
            h2 { font-size: 1.1rem; }
        }
    </style>
</head>
<body>
    <div class="edit-bg"></div>
    <div class="edit-card">
        <a href="Profile.php" class="btn-pro btn-cancel" style="margin-bottom:18px;float:left;">&larr; Retour au profil</a>
        <div style="clear:both;"></div>
        <h2><span class="icon-user">🦄</span> MODIFIER MON PROFIL</h2>
        <?php if ($error): ?>
            <div class="msg msg-error"><?= htmlspecialchars($error) ?></div>
        <?php elseif ($success): ?>
            <div class="msg msg-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <form method="POST">
            <label for="full_name">Nom complet *</label>
            <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($profile['full_name']) ?>" required>
            <label for="username">Pseudo *</label>
            <input type="text" id="username" name="username" value="<?= htmlspecialchars($profile['username']) ?>" required>
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($profile['email']) ?>" required>
            <label for="age">Âge *</label>
            <input type="number" id="age" name="age" min="10" max="120" value="<?= htmlspecialchars($profile['age']) ?>" required>
            <label for="sex">Sexe *</label>
            <select id="sex" name="sex" required>
                <option value="Homme" <?= $profile['sex'] == 'Homme' ? 'selected' : '' ?>>Homme</option>
                <option value="Femme" <?= $profile['sex'] == 'Femme' ? 'selected' : '' ?>>Femme</option>
                <option value="Autre" <?= $profile['sex'] == 'Autre' ? 'selected' : '' ?>>Autre</option>
            </select>
            <label for="country">Pays *</label>
            <input type="text" id="country" name="country" value="<?= htmlspecialchars($profile['country']) ?>" required>
            <label for="photo">Photo (URL)</label>
            <input type="text" id="photo" name="photo" value="<?= htmlspecialchars($profile['photo']) ?>">
            <div class="form-actions">
                <button type="submit" class="btn-pro">Enregistrer</button>
                <a href="Profile.php" class="btn-pro btn-cancel">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html> 