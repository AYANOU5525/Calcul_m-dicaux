<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    
    // Vérifier si l'utilisateur existe dans la table users
    $check_user = $pdo->prepare("SELECT id FROM users WHERE id = ?");
    $check_user->execute([$user_id]);
    
    if (!$check_user->fetch()) {
        $_SESSION['error'] = "Erreur: Utilisateur non trouvé dans la base de données.";
    } else {
        $poids = $_POST['poids'];
        $taille = $_POST['taille'];
        $imc = $poids / (($taille / 100) * ($taille / 100));
        $commentaire = $_POST['commentaire'];
        $interpretationData = getImcCategory($imc);
        $interpretation = $interpretationData[0]; // Récupérer uniquement l'interprétation

        $stmt = $pdo->prepare("INSERT INTO imc_results (user_id, poids, taille, imc, commentaire,interpretation) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $poids, $taille, $imc, $commentaire, $interpretation])) {
            $_SESSION['success'] = "Résultat IMC soumis avec succès.";
            header("Location: Index.php");
            exit();
        } else {
            $_SESSION['error'] = "Erreur lors de la soumission du résultat IMC: " . implode(", ", $stmt->errorInfo());
        }
    
    }
}
// Fonction pour déterminer la catégorie IMC avec interprétation
function getImcCategory($imc) {
    if ($imc < 18.5) return [
        "Insuffisance pondérale", 
        "#3498db", 
        "Votre poids est inférieur à la normale. Un suivi médical peut être nécessaire pour s'assurer que vous recevez tous les nutriments essentiels."
    ];
    if ($imc < 25) return [
        "Corpulence normale", 
        "#2ecc71", 
        "Votre poids est dans la fourchette normale pour votre taille. Continuez à maintenir un mode de vie sain."
    ];
    if ($imc < 30) return [
        "Surpoids", 
        "#f39c12", 
        "Votre poids est légèrement supérieur à la normale. Envisagez d'adopter une alimentation équilibrée et de faire de l'exercice régulièrement."
    ];
    if ($imc < 35) return [
        "Obésité modérée", 
        "#e74c3c", 
        "Votre IMC indique une obésité modérée. Il est recommandé de consulter un professionnel de santé pour des conseils personnalisés."
    ];
    if ($imc < 40) return [
        "Obésité sévère", 
        "#c0392b", 
        "Votre IMC indique une obésité sévère. Un suivi médical est fortement recommandé pour réduire les risques de complications de santé."
    ];
    return [
        "Obésité morbide", 
        "#8e44ad", 
        "Votre IMC indique une obésité morbide. Une consultation médicale est nécessaire pour établir un plan de gestion adapté à votre situation."
    ];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Calculer mon IMC</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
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
        .imc-container {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            justify-content: center;
            align-items: flex-start;
            margin: 0 auto;
            max-width: 1000px;
            padding: 30px 10px 40px 10px;
        }
        .imc-form-col, .imc-history-col {
            flex: 1 1 340px;
            min-width: 300px;
            max-width: 420px;
        }
        .imc-form-col { order: 1; }
        .imc-history-col { order: 2; }
        .imc-box {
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
        .imc-box:hover {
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
        input, textarea {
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
        input:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 0 2px #b3a6e6;
            background-color: #fff;
        }
        input::placeholder, textarea::placeholder {
            color: #aaa;
            font-weight: 300;
        }
        textarea {
            resize: vertical;
            min-height: 70px;
        }
        .button-group, .imc-box form button {
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }
        .imc-box form button, .btn, .btn-primary, .btn-danger {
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
        .imc-box form button:hover, .btn:hover, .btn-primary:hover, .btn-danger:hover {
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
        .imc-preview {
            display: none;
            margin-bottom: 18px;
            background: #f8f9fa;
            border-radius: 10px;
            padding: 18px 12px;
            box-shadow: 0 2px 8px rgba(102,126,234,0.07);
        }
        .imc-value {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .imc-category {
            font-weight: 500;
            margin-bottom: 4px;
        }
        .imc-interpretation {
            font-size: 0.98rem;
            color: #555;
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
            border-left: 4px solid #667eea;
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
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        @media (max-width: 900px) {
            .imc-container { flex-direction: column; gap: 18px; }
            .imc-form-col, .imc-history-col { max-width: 100%; }
            .imc-form-col, .imc-history-col { order: unset; }
            .imc-box { padding: 22px 8px 18px 8px; }
        }
        @media (max-width: 600px) {
            .main-nav a { font-size: 0.98rem; padding: 12px 0 10px 0; }
            .imc-box { padding: 12px 2vw 10px 2vw; }
        }
    </style>
    <script>
        // Script pour calculer l'IMC en temps réel
        document.addEventListener('DOMContentLoaded', function() {
            const poidsInput = document.getElementById('poids');
            const tailleInput = document.getElementById('taille');
            const imcPreview = document.getElementById('imc-preview');
            const imcValue = document.getElementById('imc-value');
            const imcCategory = document.getElementById('imc-category');
            const imcInterpretation = document.getElementById('imc-interpretation');
            
            function calculateIMC() {
                const poids = parseFloat(poidsInput.value);
                const taille = parseFloat(tailleInput.value);
                
                if (poids > 0 && taille > 0) {
                    const imc = poids / ((taille / 100) * (taille / 100));
                    imcValue.textContent = imc.toFixed(1);
                    
                    // Déterminer la catégorie et l'interprétation
                    let category, color, interpretation;
                    if (imc < 18.5) {
                        category = "Insuffisance pondérale";
                        color = "#3498db";
                        interpretation = "Votre poids est inférieur à la normale. Un suivi médical peut être nécessaire pour s'assurer que vous recevez tous les nutriments essentiels.";
                    } else if (imc < 25) {
                        category = "Corpulence normale";
                        color = "#2ecc71";
                        interpretation = "Votre poids est dans la fourchette normale pour votre taille. Continuez à maintenir un mode de vie sain.";
                    } else if (imc < 30) {
                        category = "Surpoids";
                        color = "#f39c12";
                        interpretation = "Votre poids est légèrement supérieur à la normale. Envisagez d'adopter une alimentation équilibrée et de faire de l'exercice régulièrement.";
                    } else if (imc < 35) {
                        category = "Obésité modérée";
                        color = "#e74c3c";
                        interpretation = "Votre IMC indique une obésité modérée. Il est recommandé de consulter un professionnel de santé pour des conseils personnalisés.";
                    } else if (imc < 40) {
                        category = "Obésité sévère";
                        color = "#c0392b";
                        interpretation = "Votre IMC indique une obésité sévère. Un suivi médical est fortement recommandé pour réduire les risques de complications de santé.";
                    } else {
                        category = "Obésité morbide";
                        color = "#8e44ad";
                        interpretation = "Votre IMC indique une obésité morbide. Une consultation médicale est nécessaire pour établir un plan de gestion adapté à votre situation.";
                    }
                    
                    imcCategory.textContent = category;
                    imcCategory.style.backgroundColor = color;
                    imcInterpretation.textContent = interpretation;
                    imcPreview.style.display = 'block';
                } else {
                    imcPreview.style.display = 'none';
                }
            }
            
            poidsInput.addEventListener('input', calculateIMC);
            tailleInput.addEventListener('input', calculateIMC);
        });
    </script>
</head>
<body>
    <nav class="main-nav">
        <ul>
            <li><a href="Index.php">Accueil</a></li>
            <li><a href="IMC.php" class="active">Calcul IMC</a></li>
            <li><a href="Menstruation.php">Calcul Menstruations</a></li>
            <li><a href="Calories.php">Besoins Caloriques</a></li>
            <li><a href="Poids-Ideal.php">Poids Idéal</a></li>
            <li><a href="Taille-Hanches.php">Rapport Taille-Hanches</a></li>
            <li><a href="Masse-Grasse.php">Masse Grasse</a></li>
            <li><a href="FCMax.php">Fréquence Cardiaque Max</a></li>
            <li><a href="Hydratation.php">Hydratation</a></li>
        </ul>
    </nav>
    <div class="imc-container">
        <div class="imc-box imc-form-col">
            <h2>Calculer mon IMC</h2>
            <form method="POST">
                <div class="input-group">
                    <label for="poids">Poids (kg)</label>
                    <input type="number" id="poids" name="poids" placeholder="Entrez votre poids en kg" step="0.1" min="20" max="300" required>
                </div>
                <div class="input-group">
                    <label for="taille">Taille (cm)</label>
                    <input type="number" id="taille" name="taille" placeholder="Entrez votre taille en cm" step="1" min="100" max="250" required>
                </div>
                <div id="imc-preview" class="imc-preview">
                    <div class="imc-value">IMC: <span id="imc-value">0.0</span></div>
                    <div id="imc-category" class="imc-category">Catégorie</div>
                    <div id="imc-interpretation" class="imc-interpretation"></div>
                </div>
                <div class="input-group">
                    <label for="commentaire">Commentaire (optionnel)</label>
                    <textarea id="commentaire" name="commentaire" placeholder="Ajoutez un commentaire sur votre mesure..."></textarea>
                </div>
                <div class="button-group">
                    <button type="submit">Enregistrer mon IMC</button>
                </div>
            </form>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
        </div>
        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="imc-box imc-history-col">
            <h3 style="text-align:center;margin-bottom:18px;">Historique IMC</h3>
            <ul class="list-group">
            <?php
            $userId = $_SESSION['user_id'];
            $stmt = $pdo->prepare("
                SELECT i.*, u.username 
                FROM imc_results i
                JOIN users u ON i.user_id = u.id
                WHERE i.user_id = ?
                ORDER BY i.date_created DESC 
                LIMIT 5
            ");
            $stmt->execute([$userId]);
            $hasResult = false;
            while ($row = $stmt->fetch()) {
                $hasResult = true;
                echo "<li class='list-group-item' style='margin-bottom:10px;padding:15px;background:#f8f9fa;border-left:4px solid #667eea;border-radius:8px;box-shadow:0 2px 5px rgba(0,0,0,0.05);'>";
                echo "<strong>IMC:</strong> " . number_format($row['imc'], 2) . "<br>";
                echo "<strong>Interprétation:</strong> {$row['interpretation']}<br>";
                echo "<strong>Commentaire:</strong> " . htmlspecialchars($row['commentaire']) . "<br>";
                echo "<strong>Date:</strong> " . date('d/m/Y', strtotime($row['date_created'])) . "<br>";
                echo "<div style='margin-top:8px;'><a href='Modifier-IMC.php?id={$row['id']}' class='btn btn-primary btn-sm'>Modifier</a> <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\'Supprimer ce résultat ?\');'>Supprimer</a></div>";
                echo "</li>";
            }
            if (!$hasResult) {
                echo "<li style='text-align:center;color:#888;'>Aucun résultat IMC enregistré.</li>";
            }
            ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>