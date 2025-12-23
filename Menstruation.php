<?php
session_start();
require_once 'DB.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Récupérer le sexe de l'utilisateur
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT sex FROM profiles WHERE user_id = ?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date_debut = $_POST['date_debut'];
    $duree = intval($_POST['duree']);
    $cycle = intval($_POST['cycle']);
    $notes = $_POST['notes'];

    $stmt = $pdo->prepare("INSERT INTO menstruations (user_id, date_debut, duree, cycle, notes) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$user_id, $date_debut, $duree, $cycle, $notes])) {
        $_SESSION['success'] = "Cycle menstruel enregistré avec succès.";
        // header("Location: Historique-Menstruation.php");
        // exit();
    } else {
        $_SESSION['error'] = "Erreur lors de l'enregistrement du cycle menstruel.";
    }
}

function calculerProchaineMenstruation($date_debut, $cycle) {
    if (!$date_debut || !$cycle) return null;
    $date = new DateTime($date_debut);
    $date->modify("+{$cycle} days");
    return $date->format('Y-m-d');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Calculer mes Menstruations</title>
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
        .menstruation-container {
            display: flex;
            flex-wrap: wrap;
            gap: 32px;
            justify-content: center;
            align-items: flex-start;
            margin: 0 auto;
            max-width: 1000px;
            padding: 30px 10px 40px 10px;
        }
        .menstruation-form-col, .menstruation-history-col {
            flex: 1 1 340px;
            min-width: 300px;
            max-width: 420px;
        }
        .menstruation-form-col { order: 1; }
        .menstruation-history-col { order: 2; }
        .menstruation-box {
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
        .menstruation-box:hover {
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
        .button-group, .menstruation-box form button {
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }
        .menstruation-box form button, .btn, .btn-primary, .btn-danger {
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
        .menstruation-box form button:hover, .btn:hover, .btn-primary:hover, .btn-danger:hover {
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
            .menstruation-container { flex-direction: column; gap: 18px; }
            .menstruation-form-col, .menstruation-history-col { max-width: 100%; }
            .menstruation-form-col, .menstruation-history-col { order: unset; }
            .menstruation-box { padding: 22px 8px 18px 8px; }
        }
        @media (max-width: 600px) {
            .main-nav a { font-size: 0.98rem; padding: 12px 0 10px 0; }
            .menstruation-box { padding: 12px 2vw 10px 2vw; }
        }
    </style>
    <script>
        // Calcul de la prochaine menstruation en JS (optionnel, pour l'affichage immédiat)
        document.addEventListener('DOMContentLoaded', function() {
            const dateDebutInput = document.getElementById('date_debut');
            const cycleInput = document.getElementById('cycle');
            const prochaineDiv = document.getElementById('prochaine-menstruation');

            function updateProchaine() {
                const dateDebut = dateDebutInput.value;
                const cycle = parseInt(cycleInput.value);
                if (dateDebut && cycle > 0) {
                    const date = new Date(dateDebut);
                    date.setDate(date.getDate() + cycle);
                    const yyyy = date.getFullYear();
                    const mm = String(date.getMonth() + 1).padStart(2, '0');
                    const dd = String(date.getDate()).padStart(2, '0');
                    prochaineDiv.textContent = 'Prochaine menstruation estimée : ' + yyyy + '-' + mm + '-' + dd;
                } else {
                    prochaineDiv.textContent = '';
                }
            }
            dateDebutInput.addEventListener('input', updateProchaine);
            cycleInput.addEventListener('input', updateProchaine);
        });
    </script>
</head>
<body>
    <nav class="main-nav">
        <ul>
            <li><a href="Index.php">Accueil</a></li>
            <li><a href="IMC.php">Calcul IMC</a></li>
            <li><a href="Menstruation.php" class="active">Calcul Menstruations</a></li>
            <li><a href="Calories.php">Besoins Caloriques</a></li>
            <li><a href="Poids-Ideal.php">Poids Idéal</a></li>
            <li><a href="Taille-Hanches.php">Rapport Taille-Hanches</a></li>
            <li><a href="Masse-Grasse.php">Masse Grasse</a></li>
            <li><a href="FCMax.php">Fréquence Cardiaque Max</a></li>
            <li><a href="Hydratation.php">Hydratation</a></li>
        </ul>
    </nav>
    <div class="menstruation-container">
        <div class="menstruation-box menstruation-form-col">
            <h2>Calculer mes Menstruations</h2>
            <form method="POST">
                <div class="input-group">
                    <label for="date_debut">Date de début des règles</label>
                    <input type="date" id="date_debut" name="date_debut" required>
                    <small style="color:#666;display:block;margin-top:3px;">Choisissez le premier jour de vos dernières règles.</small>
                </div>
                <div class="input-group">
                    <label for="duree">Durée des règles (en jours)</label>
                    <input type="number" id="duree" name="duree" min="1" max="15" required>
                    <small style="color:#666;display:block;margin-top:3px;">Indiquez le nombre total de jours de vos dernières règles (généralement entre 3 et 7 jours).</small>
                </div>
                <div class="input-group">
                    <label for="cycle">Durée du cycle (en jours)</label>
                    <input type="number" id="cycle" name="cycle" min="20" max="40" required>
                    <small style="color:#666;display:block;margin-top:3px;">Nombre de jours entre le premier jour de deux règles consécutives (souvent 28 jours, mais peut varier).</small>
                </div>
                <div class="input-group">
                    <label for="notes">Notes (optionnel)</label>
                    <textarea id="notes" name="notes" placeholder="Ajoutez une note..."></textarea>
                    <small style="color:#666;display:block;margin-top:3px;">Vous pouvez ajouter des précisions (symptômes, remarques, etc.).</small>
                </div>
                <div class="button-group">
                    <button type="submit">Enregistrer</button>
                </div>
            </form>
            <div id="prochaine-menstruation" class="prochaine-menstruation"></div>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="error-message"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            <?php if (isset($_SESSION['success'])): ?>
                <div class="success-message"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            <a href="Index.php" class="back-link">Retour à l'accueil</a>
        </div>
        <?php if (isset($_SESSION['user_id'])): ?>
        <div class="menstruation-box menstruation-history-col">
            <h3 style="text-align:center;margin-bottom:18px;">Prochaines Dates Importantes</h3>
            <ul class="list-group">
                <li class="list-group-item" id="ovulation-estimee"><strong>Prochaine ovulation estimée :</strong> <span id="ovulation-date-js">-</span></li>
                <li class="list-group-item" id="menstruation-estimee"><strong>Prochaine menstruation estimée :</strong> <span id="menstruation-date-js">-</span></li>
            </ul>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                const dateDebutInput = document.getElementById('date_debut');
                const cycleInput = document.getElementById('cycle');
                const ovulationSpan = document.getElementById('ovulation-date-js');
                const menstruationSpan = document.getElementById('menstruation-date-js');
                function updateDates() {
                    const dateDebut = dateDebutInput.value;
                    const cycle = parseInt(cycleInput.value);
                    if (dateDebut && cycle > 0) {
                        // Prochaine menstruation
                        const dateMenstruation = new Date(dateDebut);
                        dateMenstruation.setDate(dateMenstruation.getDate() + cycle);
                        const yyyyM = dateMenstruation.getFullYear();
                        const mmM = String(dateMenstruation.getMonth() + 1).padStart(2, '0');
                        const ddM = String(dateMenstruation.getDate()).padStart(2, '0');
                        menstruationSpan.textContent = ddM + '/' + mmM + '/' + yyyyM;
                        // Ovulation (date_debut + (cycle - 14))
                        const dateOvulation = new Date(dateDebut);
                        dateOvulation.setDate(dateOvulation.getDate() + (cycle - 14));
                        const yyyyO = dateOvulation.getFullYear();
                        const mmO = String(dateOvulation.getMonth() + 1).padStart(2, '0');
                        const ddO = String(dateOvulation.getDate()).padStart(2, '0');
                        ovulationSpan.textContent = ddO + '/' + mmO + '/' + yyyyO;
                    } else {
                        menstruationSpan.textContent = '-';
                        ovulationSpan.textContent = '-';
                    }
                }
                dateDebutInput.addEventListener('input', updateDates);
                cycleInput.addEventListener('input', updateDates);
                updateDates();
            });
            </script>
            <h3 style="text-align:center;margin:28px 0 18px 0;">Historique des cycles</h3>
            <ul class="list-group">
            <?php
            $userId = $_SESSION['user_id'];
            $stmt = $pdo->prepare("SELECT date_debut, duree, cycle, notes FROM menstruations WHERE user_id = ? ORDER BY date_debut DESC LIMIT 10");
            $stmt->execute([$userId]);
            $menstruations = $stmt->fetchAll();
            if ($menstruations && count($menstruations) > 0) {
                foreach ($menstruations as $menstruation) {
                    $dateDebut = $menstruation['date_debut'];
                    $cycle = intval($menstruation['cycle']);
                    // Calcul de la date d'ovulation estimée : date_debut + (cycle - 14) jours
                    $dateOvulation = '';
                    if ($dateDebut && $cycle > 0) {
                        $dateOvu = new DateTime($dateDebut);
                        $dateOvu->modify('+' . ($cycle - 14) . ' days');
                        $dateOvulation = $dateOvu->format('d/m/Y');
                    }
                    echo "<li class='list-group-item'>";
                    echo "<strong>Date de début :</strong> " . htmlspecialchars(date('d/m/Y', strtotime($dateDebut))) . "<br>";
                    echo "<strong>Cycle :</strong> " . htmlspecialchars($cycle) . " jours<br>";
                    echo "<strong>Ovulation estimée :</strong> " . htmlspecialchars($dateOvulation) . "<br>";
                    if (!empty($menstruation['duree'])) {
                        echo "<strong>Durée des règles :</strong> " . htmlspecialchars($menstruation['duree']) . " jours<br>";
                    }
                    if (!empty($menstruation['notes'])) {
                        echo "<strong>Notes :</strong> " . htmlspecialchars($menstruation['notes']) . "<br>";
                    }
                    echo "</li>";
                }
            } else {
                echo "<li style='text-align:center;color:#888;'>Aucun historique disponible.</li>";
            }
            ?>
            </ul>
        </div>
        <?php endif; ?>
    </div>
</body>
</html> 