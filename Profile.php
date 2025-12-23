<?php
session_start();
require 'db.php';
header('Content-Type: text/html; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

// Fetch the latest IMC record for the user
$imcStmt = $pdo->prepare("SELECT * FROM imc_results WHERE user_id = ? ORDER BY date_created DESC LIMIT 1");
$imcStmt->execute([$user_id]);
$imcData = $imcStmt->fetch();

// Function to interpret IMC value
function interpretIMC($imc) {
    if ($imc < 18.5) {
        return ["Insuffisance pondérale", "#3498db"];
    } elseif ($imc >= 18.5 && $imc < 25) {
        return ["Poids normal", "#2ecc71"];
    } elseif ($imc >= 25 && $imc < 30) {
        return ["Surpoids", "#f39c12"];
    } elseif ($imc >= 30 && $imc < 35) {
        return ["Obésité modérée (Classe I)", "#e67e22"];
    } elseif ($imc >= 35 && $imc < 40) {
        return ["Obésité sévère (Classe II)", "#e74c3c"];
    } else {
        return ["Obésité morbide (Classe III)", "#c0392b"];
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil - Mon Suivi Santé</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(120deg, #a18cd1 0%, #fbc2eb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .profile-bg {
            position: absolute;
            top: 0; left: 0; width: 100vw; height: 100vh;
            background: url('data:image/svg+xml;utf8,<svg width="1440" height="320" viewBox="0 0 1440 320" fill="none" xmlns="http://www.w3.org/2000/svg"><path fill="%23fff" fill-opacity="0.25" d="M0,160L60,170.7C120,181,240,203,360,197.3C480,192,600,160,720,133.3C840,107,960,85,1080,101.3C1200,117,1320,171,1380,197.3L1440,224L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path></svg>') repeat-x;
            opacity: 0.12;
            z-index: 0;
        }
        .profile-main-card {
            background: rgba(255,255,255,0.92);
            border-radius: 32px;
            box-shadow: 0 8px 32px rgba(102,126,234,0.18);
            padding: 48px 36px 36px 36px;
            max-width: 420px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            z-index: 2;
            text-align: center;
            animation: fadeInUp 0.7s cubic-bezier(.23,1.01,.32,1) both;
        }
        .profile-photo img {
            width: 120px; height: 120px;
            border-radius: 50%;
            border: 5px solid #a18cd1;
            box-shadow: 0 0 24px #fbc2eb99;
            object-fit: cover;
            margin-bottom: 18px;
        }
        .profile-badges {
            margin-bottom: 10px;
        }
        .profile-badges .badge {
            display: inline-block;
            background: #e0e7ff;
            color: #5a4ca2;
            border-radius: 16px;
            padding: 6px 16px;
            margin: 0 6px 10px 6px;
            font-size: 1rem;
            font-weight: 500;
        }
        .profile-info-list {
            margin: 18px 0 24px 0;
            color: #555;
            font-size: 1.05rem;
            text-align: left;
        }
        .profile-info-list div {
            margin-bottom: 8px;
            display: flex;
            align-items: center;
        }
        .profile-info-list svg {
            margin-right: 8px;
            color: #a18cd1;
        }
        .profile-actions {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin: 24px 0 18px 0;
        }
        .btn-pro {
            background: linear-gradient(90deg, #667eea 0%, #f472b6 100%);
            color: #fff;
            border: none;
            padding: 12px 28px;
            border-radius: 10px;
            font-size: 1.08rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 0 16px #f472b6aa;
            text-decoration: none;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .btn-pro:hover {
            box-shadow: 0 0 32px #f472b6cc, 0 0 8px #667eea99;
            transform: scale(1.07);
        }
        .btn-logout {
            background: linear-gradient(90deg, #ff6b6b 0%, #ff8e8e 100%);
        }
        .imc-card {
            margin-top: 32px;
            background: rgba(102,126,234,0.08);
            border-radius: 18px;
            padding: 18px 0 12px 0;
            box-shadow: 0 2px 12px rgba(102,126,234,0.10);
        }
        .imc-label {
            font-size: 1.08rem;
            color: #5a4ca2;
            margin-bottom: 6px;
        }
        .imc-value {
            font-size: 2.1rem;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .imc-interpretation {
            display: inline-block;
            color: #fff;
            border-radius: 8px;
            padding: 4px 18px;
            font-size: 1.05rem;
            margin-bottom: 6px;
        }
        .imc-date {
            color: #888;
            font-size: 0.98rem;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px);}
            to { opacity: 1; transform: translateY(0);}
        }
        @media (max-width: 600px) {
            .profile-main-card { padding: 24px 6vw 18px 6vw; }
        }
    </style>
</head>
<body>
    <div class="profile-bg"></div>
    <div class="profile-main-card">
        <a href="Index.php" class="btn-pro btn-cancel" style="margin-bottom:18px;float:left;">&larr; Retour à l'accueil</a>
        <div style="clear:both;"></div>
        <div class="profile-photo">
            <?php
            $photo = !empty($profile['photo']) ? $profile['photo'] : ('https://ui-avatars.com/api/?name=' . urlencode(!empty($profile['full_name']) ? $profile['full_name'] : 'Profil'));
            ?>
            <img src="<?php echo htmlspecialchars($photo); ?>" alt="Photo de profil">
        </div>
        <h2><?php echo htmlspecialchars(!empty($profile['full_name']) ? $profile['full_name'] : 'Utilisateur'); ?></h2>
        <div class="profile-badges">
            <?php if (!empty($profile['sex'])): ?>
                <span class="badge">👤 <?= htmlspecialchars($profile['sex']) ?></span>
            <?php endif; ?>
            <?php if (!empty($profile['age'])): ?>
                <span class="badge">🎂 <?= htmlspecialchars($profile['age']) ?> ans</span>
            <?php endif; ?>
            <?php if (!empty($profile['country'])): ?>
                <span class="badge">🌍 <?= htmlspecialchars($profile['country']) ?></span>
            <?php endif; ?>
        </div>
        <div class="profile-info-list">
            <?php if (!empty($profile['username'])): ?>
                <div><b>Pseudo :</b> <?= htmlspecialchars($profile['username']) ?></div>
            <?php endif; ?>
            <?php if (!empty($profile['email'])): ?>
                <div><b>Email :</b> <?= htmlspecialchars($profile['email']) ?></div>
            <?php endif; ?>
        </div>
        <div class="profile-actions">
            <a href="edit-profile.php" class="btn-pro">Modifier</a>
            <a href="logout.php" class="btn-pro btn-logout">Déconnexion</a>
    </div>
</body>
</html>