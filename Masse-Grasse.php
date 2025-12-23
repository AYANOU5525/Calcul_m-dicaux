<?php
session_start();
require 'DB.php';
// Instructions SQL à exécuter une seule fois pour créer la table :
// CREATE TABLE IF NOT EXISTS masse_grasse_results (
//   id INT AUTO_INCREMENT PRIMARY KEY,
//   user_id INT NOT NULL,
//   sexe ENUM('Homme','Femme') NOT NULL,
//   age INT NOT NULL,
//   poids FLOAT NOT NULL,
//   taille FLOAT NOT NULL,
//   tour_taille FLOAT NOT NULL,
//   tour_cou FLOAT NOT NULL,
//   tour_hanches FLOAT DEFAULT NULL,
//   masse_grasse FLOAT NOT NULL,
//   date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// );

$mg_result = null;
$error = null;
if (isset($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $sexe = $_POST['sexe'];
    $age = intval($_POST['age']);
    $poids = floatval($_POST['poids']);
    $taille = floatval($_POST['taille']);
    $tour_taille = floatval($_POST['tour_taille']);
    $tour_cou = floatval($_POST['tour_cou']);
    $tour_hanches = isset($_POST['tour_hanches']) ? floatval($_POST['tour_hanches']) : null;
    if ($age > 0 && $poids > 0 && $taille > 0 && $tour_taille > 0 && $tour_cou > 0 && in_array($sexe, ['Homme','Femme'])) {
        if ($sexe === 'Homme') {
            $mg = 495 / (1.0324 - 0.19077 * log10($tour_taille - $tour_cou) + 0.15456 * log10($taille)) - 450;
        } else {
            if ($tour_hanches > 0) {
                $mg = 495 / (1.29579 - 0.35004 * log10($tour_taille + $tour_hanches - $tour_cou) + 0.22100 * log10($taille)) - 450;
            } else {
                $error = "Veuillez renseigner le tour de hanches pour les femmes.";
            }
        }
        if (!isset($error)) {
            $mg_result = $mg;
            $stmt = $pdo->prepare("INSERT INTO masse_grasse_results (user_id, sexe, age, poids, taille, tour_taille, tour_cou, tour_hanches, masse_grasse) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $sexe, $age, $poids, $taille, $tour_taille, $tour_cou, $tour_hanches, $mg]);
        }
    } else {
        $error = "Veuillez remplir tous les champs correctement.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calcul de la Masse Grasse</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg, #f8fafc 0%, #e9e6f7 100%); min-height: 100vh; margin: 0; padding: 0; }
        .main-nav { width: 100%; background: #fff; box-shadow: 0 2px 8px rgba(102,126,234,0.07); display: flex; justify-content: center; align-items: center; padding: 0; margin-bottom: 30px; z-index: 9; }
        .main-nav ul { list-style: none; display: flex; flex-wrap: wrap; padding: 0; margin: 0; }
        .main-nav li { margin: 0 18px; }
        .main-nav a { display: block; padding: 16px 0 14px 0; color: #667eea; font-weight: 500; font-size: 1.08rem; text-decoration: none; border-bottom: 2px solid transparent; transition: color 0.2s, border-bottom 0.2s; }
        .main-nav a:hover, .main-nav .active { color: #764ba2; border-bottom: 2.5px solid #764ba2; }
        @media (max-width: 900px) { .main-nav ul { flex-wrap: wrap; } .main-nav li { margin: 0 8px; } }
        @media (max-width: 600px) { .main-nav a { font-size: 0.98rem; padding: 12px 0 10px 0; } }
        .mg-container { display: flex; flex-wrap: wrap; gap: 32px; justify-content: center; align-items: flex-start; margin: 0 auto; max-width: 1000px; padding: 30px 10px 40px 10px; }
        .mg-form-col, .mg-history-col { flex: 1 1 340px; min-width: 300px; max-width: 420px; }
        .mg-form-col { order: 1; } .mg-history-col { order: 2; }
        .mg-box { background: rgba(255, 255, 255, 0.98); border-radius: 18px; box-shadow: 0 6px 32px rgba(102,126,234,0.10); padding: 36px 28px 28px 28px; margin-bottom: 0; display: flex; flex-direction: column; align-items: stretch; transition: box-shadow 0.2s, transform 0.2s; }
        .mg-box:hover { box-shadow: 0 12px 36px rgba(118,75,162,0.13); transform: translateY(-2px) scale(1.01); }
        h2 { color: #5a4ca2; margin-bottom: 22px; text-align: center; font-weight: 700; font-size: 2rem; letter-spacing: 0.5px; }
        h3 { color: #764ba2; margin-bottom: 18px; text-align: center; font-weight: 600; font-size: 1.2rem; }
        form { display: flex; flex-direction: column; }
        .input-group { position: relative; margin-bottom: 18px; }
        .input-group label { display: block; margin-bottom: 7px; font-weight: 500; color: #5a4ca2; letter-spacing: 0.2px; }
        input, select { width: 100%; padding: 14px; border: none; background-color: #f5f5fa; border-radius: 10px; font-size: 1rem; color: #333; transition: box-shadow 0.2s, background 0.2s; font-family: 'Poppins', sans-serif; }
        input:focus, select:focus { outline: none; box-shadow: 0 0 0 2px #b3a6e6; background-color: #fff; }
        .button-group, .mg-box form button { display: flex; justify-content: center; margin-top: 10px; }
        .mg-box form button, .btn, .btn-primary, .btn-danger { background: linear-gradient(to right, #667eea, #764ba2); color: #fff; border: none; padding: 12px 28px; border-radius: 8px; cursor: pointer; font-size: 1rem; font-weight: 500; letter-spacing: 0.5px; transition: all 0.2s; box-shadow: 0 4px 15px rgba(102,126,234,0.10); text-decoration: none; margin: 0 6px 0 0; }
        .mg-box form button:hover, .btn:hover, .btn-primary:hover, .btn-danger:hover { background: linear-gradient(to right, #764ba2, #667eea); transform: translateY(-2px); box-shadow: 0 7px 20px rgba(102,126,234,0.18); }
        .btn-danger { background: linear-gradient(to right, #e74c3c, #c0392b); }
        .btn-danger:hover { background: linear-gradient(to right, #c0392b, #e74c3c); }
        .list-group { list-style: none; padding: 0; margin: 0; }
        .list-group-item { margin-bottom: 10px; padding: 15px; background: #f8f9fa; border-left: 4px solid #764ba2; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .error-message { background-color: rgba(244, 67, 54, 0.08); color: #c0392b; padding: 12px; border-radius: 8px; margin-top: 20px; font-size: 15px; text-align: center; border-left: 4px solid #e74c3c; }
        .success-message { background-color: rgba(76, 175, 80, 0.08); color: #2ecc71; padding: 12px; border-radius: 8px; margin-top: 20px; font-size: 15px; text-align: center; border-left: 4px solid #2ecc71; }
        @media (max-width: 900px) { .mg-container { flex-direction: column; gap: 18px; } .mg-form-col, .mg-history-col { max-width: 100%; } .mg-form-col, .mg-history-col { order: unset; } .mg-box { padding: 22px 8px 18px 8px; } }
        @media (max-width: 600px) { .main-nav a { font-size: 0.98rem; padding: 12px 0 10px 0; } .mg-box { padding: 12px 2vw 10px 2vw; } }
    </style>
    <script>
    function toggleHanchesField() {
        var sexe = document.getElementById('sexe').value;
        var hanchesGroup = document.getElementById('hanches-group');
        if (sexe === 'Femme') {
            hanchesGroup.style.display = 'block';
        } else {
            hanchesGroup.style.display = 'none';
        }
    }
    </script>
</head>
<body>
    <nav class="main-nav">
        <ul>
            <li><a href="Index.php">Accueil</a></li>
            <li><a href="IMC.php">Calcul IMC</a></li>
            <li><a href="Menstruation.php">Calcul Menstruations</a></li>
            <li><a href="Calories.php">Besoins Caloriques</a></li>
            <li><a href="Poids-Ideal.php">Poids Idéal</a></li>
            <li><a href="Taille-Hanches.php">Rapport Taille-Hanches</a></li>
            <li><a href="Masse-Grasse.php" class="active">Masse Grasse</a></li>
            <li><a href="FCMax.php">Fréquence Cardiaque Max</a></li>
            <li><a href="Hydratation.php">Hydratation</a></li>
        </ul>
    </nav>
    <div class="mg-container">
        <div class="mg-box mg-form-col">
            <h2>Calcul de la Masse Grasse</h2>
            <div class="explain">La masse grasse correspond au pourcentage de graisse dans votre corps. Formule US Navy : nécessite le tour de taille, tour de cou (et tour de hanches pour les femmes).</div>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="login-msg">Connectez-vous pour utiliser ce calcul.</div>
            <?php else: ?>
                <form method="POST">
                    <div class="input-group">
                        <label for="sexe">Sexe</label>
                        <select id="sexe" name="sexe" required onchange="toggleHanchesField()">
                            <option value="Homme">Homme</option>
                            <option value="Femme">Femme</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="age">Âge</label>
                        <input type="number" id="age" name="age" min="10" max="120" required>
                    </div>
                    <div class="input-group">
                        <label for="poids">Poids (kg)</label>
                        <input type="number" id="poids" name="poids" step="0.1" min="20" max="300" required>
                    </div>
                    <div class="input-group">
                        <label for="taille">Taille (cm)</label>
                        <input type="number" id="taille" name="taille" step="1" min="100" max="250" required>
                    </div>
                    <div class="input-group">
                        <label for="tour_taille">Tour de taille (cm)</label>
                        <input type="number" id="tour_taille" name="tour_taille" step="0.1" min="40" max="200" required>
                    </div>
                    <div class="input-group">
                        <label for="tour_cou">Tour de cou (cm)</label>
                        <input type="number" id="tour_cou" name="tour_cou" step="0.1" min="20" max="80" required>
                    </div>
                    <div class="input-group" id="hanches-group" style="display:none;">
                        <label for="tour_hanches">Tour de hanches (cm)</label>
                        <input type="number" id="tour_hanches" name="tour_hanches" step="0.1" min="40" max="200">
                    </div>
                    <div class="button-group">
                        <button type="submit">Calculer ma masse grasse</button>
                    </div>
                </form>
                <script>document.addEventListener('DOMContentLoaded', toggleHanchesField);</script>
                <?php if ($error): ?>
                    <div class="error-message"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if ($mg_result): ?>
                    <div class="success-message">Votre masse grasse estimée est de <strong><?= number_format($mg_result, 1) ?></strong> %.</div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="mg-box mg-history-col">
            <h3 style="text-align:center;margin-bottom:18px;">Historique Masse Grasse</h3>
            <ul class="list-group">
            <?php
            $userId = $_SESSION['user_id'];
            $stmt = $pdo->prepare("SELECT * FROM masse_grasse_results WHERE user_id = ? ORDER BY date_created DESC LIMIT 5");
            $stmt->execute([$userId]);
            $results = $stmt->fetchAll();
            if ($results && count($results) > 0) {
                foreach ($results as $row) {
                    echo "<li class='list-group-item'>";
                    echo "<strong>Masse grasse:</strong> " . number_format($row['masse_grasse'], 1) . " %<br>";
                    echo "<strong>Sexe:</strong> " . htmlspecialchars($row['sexe']) . "<br>";
                    echo "<strong>Âge:</strong> " . htmlspecialchars($row['age']) . "<br>";
                    echo "<strong>Poids:</strong> " . htmlspecialchars($row['poids']) . " kg<br>";
                    echo "<strong>Taille:</strong> " . htmlspecialchars($row['taille']) . " cm<br>";
                    echo "<strong>Tour de taille:</strong> " . htmlspecialchars($row['tour_taille']) . " cm<br>";
                    echo "<strong>Tour de cou:</strong> " . htmlspecialchars($row['tour_cou']) . " cm<br>";
                    if ($row['sexe'] === 'Femme') {
                        echo "<strong>Tour de hanches:</strong> " . htmlspecialchars($row['tour_hanches']) . " cm<br>";
                    }
                    echo "<strong>Date:</strong> " . date('d/m/Y', strtotime($row['date_created'])) . "<br>";
                    echo "</li>";
                }
            } else {
                echo "<li style='text-align:center;color:#888;'>Aucune masse grasse enregistrée.</li>";
            }
            ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</body>
</html> 