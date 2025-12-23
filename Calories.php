<?php
session_start();
require 'DB.php';
// Instructions SQL à exécuter une seule fois pour créer la table :
// CREATE TABLE IF NOT EXISTS calories_results (
//   id INT AUTO_INCREMENT PRIMARY KEY,
//   user_id INT NOT NULL,
//   bmr FLOAT NOT NULL,
//   activite VARCHAR(50) NOT NULL,
//   calories FLOAT NOT NULL,
//   date_created TIMESTAMP DEFAULT CURRENT_TIMESTAMP
// );

$calories_result = null;
$error = null;
if (isset($_SESSION['user_id']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $activite = $_POST['activite'];
    $facteurs = [
        'Repos' => 1.2,
        'Légère' => 1.375,
        'Modérée' => 1.55,
        'Intense' => 1.725,
        'Très intense' => 1.9
    ];
    if (isset($facteurs[$activite])) {
        $calories = $facteurs[$activite]; // Utiliser le facteur d'activité directement
        $calories_result = $calories;
        $stmt = $pdo->prepare("INSERT INTO calories_results (user_id, activite, calories) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $activite, $calories]);
    } else {
        $error = "Veuillez remplir tous les champs correctement.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Besoins Caloriques Journaliers</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e9e6f7 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }
        .main-nav {
            width: 100%;
            background: #fff;
            box-shadow: 0 2px 8px rgba(102,126,234,0.07);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
            margin-bottom: 30px;
            z-index: 9;
        }
        .main-nav ul {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            padding: 0;
            margin: 0;
        }
        .main-nav li {
            margin: 0 18px;
        }
        .main-nav a {
            display: block;
            padding: 16px 0 14px 0;
            color: #667eea;
            font-weight: 500;
            font-size: 1.08rem;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            transition: color 0.2s, border-bottom 0.2s;
        }
        .main-nav a:hover, .main-nav .active {
            color: #764ba2;
            border-bottom: 2.5px solid #764ba2;
        }
        @media (max-width: 900px) {
            .main-nav ul { flex-wrap: wrap; }
            .main-nav li { margin: 0 8px; }
        }
        @media (max-width: 600px) {
            .main-nav a { font-size: 0.98rem; padding: 12px 0 10px 0; }
        }
        .calories-container {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            justify-content: center;
            align-items: flex-start;
            margin: 0 auto;
            max-width: 1000px;
            padding: 30px 10px 40px 10px;
        }
        .calories-form-col, .calories-history-col {
            flex: 1 1 340px;
            min-width: 300px;
            max-width: 420px;
        }
        .calories-form-col { order: 1; }
        .calories-history-col { order: 2; }
        .calories-box {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 18px;
            box-shadow: 0 6px 32px rgba(102,126,234,0.10);
            padding: 36px 28px 28px 28px;
            margin-bottom: 0;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .calories-box:hover {
            box-shadow: 0 12px 36px rgba(118,75,162,0.13);
            transform: translateY(-2px) scale(1.01);
        }
        h2 {
            color: #5a4ca2;
            margin-bottom: 22px;
            text-align: center;
            font-weight: 700;
            font-size: 2rem;
            letter-spacing: 0.5px;
        }
        h3 {
            color: #764ba2;
            margin-bottom: 18px;
            text-align: center;
            font-weight: 600;
            font-size: 1.2rem;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        .input-group {
            position: relative;
            margin-bottom: 18px;
        }
        .input-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 500;
            color: #5a4ca2;
            letter-spacing: 0.2px;
        }
        input, select {
            width: 100%;
            padding: 14px;
            border: none;
            background-color: #f5f5fa;
            border-radius: 10px;
            font-size: 1rem;
            color: #333;
            transition: box-shadow 0.2s, background 0.2s;
            font-family: 'Poppins', sans-serif;
        }
        input:focus, select:focus {
            outline: none;
            box-shadow: 0 0 0 2px #b3a6e6;
            background-color: #fff;
        }
        .button-group, .calories-box form button {
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }
        .calories-box form button, .btn, .btn-primary, .btn-danger {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: #fff;
            border: none;
            padding: 12px 28px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(102,126,234,0.10);
            text-decoration: none;
            margin: 0 6px 0 0;
        }
        .calories-box form button:hover, .btn:hover, .btn-primary:hover, .btn-danger:hover {
            background: linear-gradient(to right, #764ba2, #667eea);
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(102,126,234,0.18);
        }
        .btn-danger {
            background: linear-gradient(to right, #e74c3c, #c0392b);
        }
        .btn-danger:hover {
            background: linear-gradient(to right, #c0392b, #e74c3c);
        }
        .list-group {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .list-group-item {
            margin-bottom: 10px;
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #764ba2;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .error-message {
            background-color: rgba(244, 67, 54, 0.08);
            color: #c0392b;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 15px;
            text-align: center;
            border-left: 4px solid #e74c3c;
        }
        .success-message {
            background-color: rgba(76, 175, 80, 0.08);
            color: #2ecc71;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 15px;
            text-align: center;
            border-left: 4px solid #2ecc71;
        }
        @media (max-width: 900px) {
            .calories-container { flex-direction: column; gap: 18px; }
            .calories-form-col, .calories-history-col { max-width: 100%; }
            .calories-form-col, .calories-history-col { order: unset; }
            .calories-box { padding: 22px 8px 18px 8px; }
        }
        @media (max-width: 600px) {
            .main-nav a { font-size: 0.98rem; padding: 12px 0 10px 0; }
            .calories-box { padding: 12px 2vw 10px 2vw; }
        }
    </style>
</head>
<body>
    <nav class="main-nav">
        <ul>
            <li><a href="Index.php">Accueil</a></li>
            <li><a href="IMC.php">Calcul IMC</a></li>
            <li><a href="Menstruation.php">Calcul Menstruations</a></li>
            <li><a href="BMR.php">Métabolisme de Base</a></li>
            <li><a href="Calories.php" class="active">Besoins Caloriques</a></li>
            <li><a href="Poids-Ideal.php">Poids Idéal</a></li>
            <li><a href="Taille-Hanches.php">Rapport Taille-Hanches</a></li>
            <li><a href="Masse-Grasse.php">Masse Grasse</a></li>
            <li><a href="FCMax.php">Fréquence Cardiaque Max</a></li>
            <li><a href="Hydratation.php">Hydratation</a></li>
        </ul>
    </nav>
    <div class="calories-container">
        <div class="calories-box calories-form-col">
            <h2>Besoins Caloriques Journaliers</h2>
            <div class="explain">Estimez le nombre de calories dont vous avez besoin chaque jour selon votre niveau d'activité physique.</div>
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="login-msg">Connectez-vous pour utiliser ce calcul.</div>
            <?php else: ?>
                <form method="POST">
                    <div class="input-group">
                        <label for="activite">Niveau d'activité</label>
                        <select id="activite" name="activite" required>
                            <option value="Repos">Repos (peu ou pas d'exercice)</option>
                            <option value="Légère">Légère (1-3 jours/semaine)</option>
                            <option value="Modérée">Modérée (3-5 jours/semaine)</option>
                            <option value="Intense">Intense (6-7 jours/semaine)</option>
                            <option value="Très intense">Très intense (2x/jour, travail physique)</option>
                        </select>
                    </div>
                    <div class="button-group">
                        <button type="submit">Calculer mes besoins</button>
                    </div>
                </form>
                <?php if ($error): ?>
                    <div class="error-message"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if ($calories_result): ?>
                    <div class="success-message">Votre besoin calorique journalier est de <strong><?= number_format($calories_result, 0) ?></strong> kcal.</div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="calories-box calories-history-col">
            <h3 style="text-align:center;margin-bottom:18px;">Historique Besoins Caloriques</h3>
            <ul class="list-group">
            <?php
            $userId = $_SESSION['user_id'];
            $stmt = $pdo->prepare("SELECT * FROM calories_results WHERE user_id = ? ORDER BY date_created DESC LIMIT 5");
            $stmt->execute([$userId]);
            $results = $stmt->fetchAll();
            if ($results && count($results) > 0) {
                foreach ($results as $row) {
                    echo "<li class='list-group-item'>";
                    echo "<strong>Calories:</strong> " . number_format($row['calories'], 0) . " kcal<br>";
                    echo "<strong>Activité:</strong> " . htmlspecialchars($row['activite']) . "<br>";
                    echo "<strong>Date:</strong> " . date('d/m/Y', strtotime($row['date_created'])) . "<br>";
                    echo "</li>";
                }
            } else {
                echo "<li style='text-align:center;color:#888;'>Aucun besoin calorique enregistré.</li>";
            }
            ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</body>
</html> 